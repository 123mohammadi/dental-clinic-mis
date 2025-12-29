<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dashboard()
    {
        $data = [
            'total_patients' => \App\Models\Patient::count(),
            'total_appointments' => \App\Models\Appointment::count(),
            'total_treatments' => \App\Models\Treatment::count(),
            'total_revenue' => \App\Models\Payment::sum('amount'),
            'monthly_revenue' => \App\Models\Payment::whereMonth('created_at', now()->month)->sum('amount'),
            'pending_appointments' => \App\Models\Appointment::where('status', 'scheduled')->count(),
            'low_stock_items' => \App\Models\Inventory::whereColumn('quantity', '<=', 'min_stock_level')->count(),
        ];

        return response()->json($data);
    }

    public function export(Request $request)
    {
        $type = $request->get('type', 'patients');
        $format = $request->get('format', 'json');

        switch ($type) {
            case 'patients':
                $data = \App\Models\Patient::all();
                break;
            case 'appointments':
                $data = \App\Models\Appointment::with(['patient', 'doctor'])->get();
                break;
            case 'treatments':
                $data = \App\Models\Treatment::with(['patient', 'doctor'])->get();
                break;
            case 'billing':
                $data = \App\Models\Billing::with(['patient'])->get();
                break;
            default:
                return response()->json(['error' => 'Invalid report type'], 400);
        }

        if ($format === 'csv') {
            // For simplicity, return JSON. In real app, use Maatwebsite\Excel
            return response()->json($data);
        }

        return response()->json($data);
    }
}