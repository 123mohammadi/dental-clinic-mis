<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class InventoryExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $data;
    protected $type;

    public function __construct($data, $type)
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function collection()
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        switch ($this->type) {
            case 'low_stock':
                return [
                    'Item Name',
                    'Category',
                    'Current Stock',
                    'Reorder Level',
                    'Unit Price',
                    'Supplier',
                    'Location',
                    'Last Updated'
                ];
            case 'expired':
                return [
                    'Item Name',
                    'Category',
                    'Expiry Date',
                    'Days Expired',
                    'Current Stock',
                    'Unit Price',
                    'Supplier',
                    'Location'
                ];
            case 'usage':
                return [
                    'Date',
                    'Item Name',
                    'Quantity Used',
                    'Treatment Type',
                    'Patient Name',
                    'Doctor',
                    'Notes'
                ];
            case 'transactions':
                return [
                    'Date',
                    'Item Name',
                    'Transaction Type',
                    'Quantity',
                    'Old Stock',
                    'New Stock',
                    'Reason',
                    'User'
                ];
            default:
                return [
                    'Item Name',
                    'Description',
                    'Category',
                    'Barcode',
                    'Quantity',
                    'Reorder Level',
                    'Unit Price',
                    'Stock Value',
                    'Supplier',
                    'Expiry Date',
                    'Location',
                    'Status'
                ];
        }
    }

    public function map($item): array
    {
        switch ($this->type) {
            case 'low_stock':
                return [
                    $item->item_name,
                    $item->category,
                    $item->quantity,
                    $item->reorder_level,
                    number_format($item->unit_price, 2),
                    $item->supplier_name ?? 'N/A',
                    $item->location ?? 'N/A',
                    $item->updated_at->format('Y-m-d H:i')
                ];
            case 'expired':
                return [
                    $item->item_name,
                    $item->category,
                    $item->expiry_date?->format('Y-m-d'),
                    $item->days_until_expiry ? abs($item->days_until_expiry) : 'N/A',
                    $item->quantity,
                    number_format($item->unit_price, 2),
                    $item->supplier_name ?? 'N/A',
                    $item->location ?? 'N/A'
                ];
            case 'usage':
                return [
                    $item->usage_date->format('Y-m-d'),
                    $item->inventory->item_name,
                    $item->quantity_used,
                    $item->treatment?->treatmentType->name ?? 'N/A',
                    $item->patient?->name ?? 'N/A',
                    $item->user->name,
                    $item->notes ?? 'N/A'
                ];
            case 'transactions':
                return [
                    $item->created_at->format('Y-m-d H:i'),
                    $item->inventory->item_name,
                    ucfirst($item->type),
                    $item->quantity,
                    $item->old_stock,
                    $item->new_stock,
                    $item->reason ?? 'N/A',
                    $item->user?->name ?? 'System'
                ];
            default:
                return [
                    $item->item_name,
                    $item->description ?? 'N/A',
                    $item->category,
                    $item->barcode ?? 'N/A',
                    $item->quantity,
                    $item->reorder_level,
                    number_format($item->unit_price, 2),
                    number_format($item->stock_value, 2),
                    $item->supplier_name ?? 'N/A',
                    $item->expiry_date?->format('Y-m-d'),
                    $item->location ?? 'N/A',
                    $this->getStatusText($item)
                ];
        }
    }

    public function styles(Worksheet $sheet)
    {
        // Style the header row
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5'],
            ],
        ]);

        // Auto-size columns
        foreach (range('A', $sheet->getHighestColumn()) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [];
    }

    private function getStatusText($item): string
    {
        if ($item->quantity <= 0) return 'Out of Stock';
        if ($item->is_low_stock) return 'Low Stock';
        if ($item->is_expired) return 'Expired';
        if ($item->is_expiring_soon) return 'Expiring Soon';
        return 'Normal';
    }
}
