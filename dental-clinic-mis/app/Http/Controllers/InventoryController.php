<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\InventoryUsage;
use App\Models\Treatment;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PDF;
use Excel;
use App\Exports\InventoryExport;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Inventory::with(['transactions' => function($q) {
                $q->latest()->limit(5);
            }]);

            // Advanced search and filtering
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('item_name', 'like', '%' . $search . '%')
                      ->orWhere('barcode', 'like', '%' . $search . '%')
                      ->orWhere('category', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%')
                      ->orWhere('supplier_name', 'like', '%' . $search . '%');
                });
            }

            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }

            if ($request->filled('supplier')) {
                $query->where('supplier_name', $request->supplier);
            }

            if ($request->filled('status')) {
                switch ($request->status) {
                    case 'low_stock':
                        $query->lowStock();
                        break;
                    case 'expired':
                        $query->expired();
                        break;
                    case 'expiring_soon':
                        $query->expiringSoon();
                        break;
                    case 'out_of_stock':
                        $query->where('quantity', 0);
                        break;
                }
            }

            // Sort options
            $sortBy = $request->get('sort_by', 'created_at');
            $sortDirection = $request->get('sort_direction', 'desc');

            $query->orderBy($sortBy, $sortDirection);

            $items = $query->paginate(15)->withQueryString();

            // Dashboard stats
            $stats = [
                'total_items' => Inventory::active()->count(),
                'low_stock_items' => Inventory::active()->lowStock()->count(),
                'expired_items' => Inventory::active()->expired()->count(),
                'expiring_soon' => Inventory::active()->expiringSoon()->count(),
                'total_value' => Inventory::active()->sum(\DB::raw('quantity * unit_price')),
                'out_of_stock' => Inventory::active()->where('quantity', 0)->count(),
            ];

            // Get unique categories and suppliers for filters
            $categories = Inventory::distinct('category')->pluck('category')->filter()->sort();
            $suppliers = Inventory::distinct('supplier_name')->pluck('supplier_name')->filter()->sort();
        } catch (\Exception $e) {
            // If inventories table doesn't exist, return empty data
            $items = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $stats = [
                'total_items' => 0,
                'low_stock_items' => 0,
                'expired_items' => 0,
                'expiring_soon' => 0,
                'total_value' => 0,
                'out_of_stock' => 0,
            ];
            $categories = collect();
            $suppliers = collect();
        }

        return view('inventory.index', compact('items', 'stats', 'categories', 'suppliers'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'subcategory' => 'nullable|string|max:100',
            'barcode' => 'nullable|string|unique:inventories,barcode',
            'quantity' => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_contact' => 'nullable|string|max:255',
            'supplier_email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date|after_or_equal:today',
            'manufacture_date' => 'nullable|date',
            'batch_number' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'minimum_stock' => 'nullable|integer|min:0',
            'maximum_stock' => 'nullable|integer|min:0',
            'unit_of_measure' => 'required|string|max:50',
            'requires_prescription' => 'boolean',
            'storage_conditions' => 'nullable|string',
            'shelf_life_days' => 'nullable|integer|min:1',
        ]);

        $inventory = Inventory::create($validated);

        // Generate barcode and QR code if not provided
        if (!$inventory->barcode) {
            $inventory->update(['barcode' => $inventory->generateBarcode()]);
        }
        if (!$inventory->qr_code) {
            $inventory->update(['qr_code' => $inventory->generateQrCode()]);
        }

        // Log initial stock transaction
        if ($validated['quantity'] > 0) {
            $inventory->logTransaction('incoming', $validated['quantity'], 0, $validated['quantity'], 'Initial stock entry');
        }

        // Audit log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Inventory',
            'model_id' => $inventory->id,
            'new_values' => $inventory->toJson(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('inventory.index')
                          ->with('success', 'Inventory item added successfully!');
    }

    public function show(Inventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'subcategory' => 'nullable|string|max:100',
            'barcode' => 'nullable|string|unique:inventories,barcode,' . $inventory->id,
            'quantity' => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_contact' => 'nullable|string|max:255',
            'supplier_email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            'manufacture_date' => 'nullable|date',
            'batch_number' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'minimum_stock' => 'nullable|integer|min:0',
            'maximum_stock' => 'nullable|integer|min:0',
            'unit_of_measure' => 'required|string|max:50',
            'requires_prescription' => 'boolean',
            'storage_conditions' => 'nullable|string',
            'shelf_life_days' => 'nullable|integer|min:1',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.index')
                         ->with('success', 'جنسی توکی اپډیټ شو!');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return back()->with('success', 'جنسی توکی ډیلیټ شو!');
    }

    // Stock adjustment with transaction logging
    public function adjustStock(Request $request, Inventory $inventory)
    {
        $request->validate([
            'adjustment' => 'required|integer',
            'reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $oldValues = $inventory->toJson();

        try {
            $inventory->adjustQuantity($request->adjustment, $request->reason);

            // Audit log
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'stock_adjusted',
                'model_type' => 'Inventory',
                'model_id' => $inventory->id,
                'old_values' => $oldValues,
                'new_values' => $inventory->toJson(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return back()->with('success', 'Stock adjusted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Record usage linked to treatments
    public function recordUsage(Request $request, Inventory $inventory)
    {
        $request->validate([
            'quantity_used' => 'required|integer|min:1|max:' . $inventory->quantity,
            'treatment_id' => 'nullable|exists:treatments,id',
            'patient_id' => 'nullable|exists:patients,id',
            'notes' => 'nullable|string',
            'usage_date' => 'required|date',
        ]);

        try {
            $treatment = $request->treatment_id ? Treatment::find($request->treatment_id) : null;
            $patient = $request->patient_id ? \App\Models\Patient::find($request->patient_id) : null;

            $inventory->recordUsage(
                $request->quantity_used,
                $treatment,
                $patient,
                $request->notes
            );

            return back()->with('success', 'Usage recorded successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Generate barcode
    public function generateBarcode(Inventory $inventory)
    {
        $barcode = $inventory->generateBarcode();
        $inventory->update(['barcode' => $barcode]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'barcode_generated',
            'model_type' => 'Inventory',
            'model_id' => $inventory->id,
            'new_values' => json_encode(['barcode' => $barcode]),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'Barcode generated successfully!');
    }

    // Generate QR code
    public function generateQrCode(Inventory $inventory)
    {
        $qrCode = $inventory->generateQrCode();
        $inventory->update(['qr_code' => $qrCode]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'qr_code_generated',
            'model_type' => 'Inventory',
            'model_id' => $inventory->id,
            'new_values' => json_encode(['qr_code' => $qrCode]),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'QR Code generated successfully!');
    }

    // Get alerts for low stock and expiry
    public function alerts()
    {
        $lowStockItems = Inventory::active()->lowStock()->get();
        $expiredItems = Inventory::active()->expired()->get();
        $expiringSoonItems = Inventory::active()->expiringSoon()->get();

        return view('inventory.alerts', compact('lowStockItems', 'expiredItems', 'expiringSoonItems'));
    }

    // Reports
    public function reports(Request $request)
    {
        $reportType = $request->get('type', 'summary');

        switch ($reportType) {
            case 'low_stock':
                $data = Inventory::active()->lowStock()->with('transactions')->get();
                break;
            case 'expired':
                $data = Inventory::active()->expired()->with('transactions')->get();
                break;
            case 'usage':
                $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
                $endDate = $request->get('end_date', now()->format('Y-m-d'));
                $data = InventoryUsage::with(['inventory', 'treatment', 'patient', 'user'])
                    ->whereBetween('usage_date', [$startDate, $endDate])
                    ->get();
                break;
            case 'transactions':
                $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
                $endDate = $request->get('end_date', now()->format('Y-m-d'));
                $data = InventoryTransaction::with(['inventory', 'user'])
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->get();
                break;
            default:
                $data = [
                    'total_items' => Inventory::active()->count(),
                    'total_value' => Inventory::active()->sum(\DB::raw('quantity * unit_price')),
                    'low_stock_count' => Inventory::active()->lowStock()->count(),
                    'expired_count' => Inventory::active()->expired()->count(),
                    'category_breakdown' => Inventory::active()
                        ->selectRaw('category, COUNT(*) as count, SUM(quantity * unit_price) as value')
                        ->groupBy('category')
                        ->get(),
                    'supplier_breakdown' => Inventory::active()
                        ->selectRaw('supplier_name, COUNT(*) as count, SUM(quantity * unit_price) as value')
                        ->whereNotNull('supplier_name')
                        ->groupBy('supplier_name')
                        ->get(),
                ];
        }

        if ($request->has('export')) {
            return $this->exportReport($reportType, $data, $request);
        }

        return view('inventory.reports', compact('data', 'reportType'));
    }

    // Export reports
    private function exportReport($type, $data, Request $request)
    {
        $filename = 'inventory_report_' . $type . '_' . now()->format('Y-m-d');

        if ($request->get('format') === 'pdf') {
            $pdf = PDF::loadView('inventory.exports.pdf', compact('data', 'type'));
            return $pdf->download($filename . '.pdf');
        } else {
            return Excel::download(new InventoryExport($data, $type), $filename . '.xlsx');
        }
    }

    // Bulk operations
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*' => 'exists:inventories,id',
            'action' => 'required|in:update_category,update_supplier,adjust_stock,deactivate',
            'category' => 'required_if:action,update_category',
            'supplier_name' => 'required_if:action,update_supplier',
            'adjustment' => 'required_if:action,adjust_stock|integer',
            'reason' => 'required_if:action,adjust_stock',
        ]);

        $items = Inventory::whereIn('id', $request->items)->get();
        $updated = 0;

        foreach ($items as $item) {
            $oldValues = $item->toJson();

            switch ($request->action) {
                case 'update_category':
                    $item->update(['category' => $request->category]);
                    break;
                case 'update_supplier':
                    $item->update(['supplier_name' => $request->supplier_name]);
                    break;
                case 'adjust_stock':
                    try {
                        $item->adjustQuantity($request->adjustment, $request->reason);
                    } catch (\Exception $e) {
                        continue 2; // Skip this item if adjustment fails
                    }
                    break;
                case 'deactivate':
                    $item->update(['is_active' => false]);
                    break;
            }

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'bulk_' . $request->action,
                'model_type' => 'Inventory',
                'model_id' => $item->id,
                'old_values' => $oldValues,
                'new_values' => $item->toJson(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $updated++;
        }

        return back()->with('success', "Bulk operation completed. {$updated} items updated.");
    }

    // API endpoint for barcode scanning
    public function scanBarcode(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
        ]);

        $item = Inventory::where('barcode', $request->barcode)
                        ->orWhere('qr_code', $request->barcode)
                        ->first();

        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        return response()->json([
            'id' => $item->id,
            'name' => $item->item_name,
            'quantity' => $item->quantity,
            'unit_price' => $item->unit_price,
            'category' => $item->category,
            'location' => $item->location,
            'is_low_stock' => $item->is_low_stock,
            'is_expired' => $item->is_expired,
        ]);
    }

    // Dashboard widget data
    public function dashboardData()
    {
        return response()->json([
            'total_items' => Inventory::active()->count(),
            'low_stock_alerts' => Inventory::active()->lowStock()->count(),
            'expired_items' => Inventory::active()->expired()->count(),
            'expiring_soon' => Inventory::active()->expiringSoon()->count(),
            'total_value' => Inventory::active()->sum(\DB::raw('quantity * unit_price')),
            'recent_transactions' => InventoryTransaction::with('inventory')
                ->latest()
                ->limit(5)
                ->get()
                ->map(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'item_name' => $transaction->inventory->item_name,
                        'type' => $transaction->type,
                        'quantity' => $transaction->quantity,
                        'created_at' => $transaction->created_at->diffForHumans(),
                    ];
                }),
        ]);
    }
}