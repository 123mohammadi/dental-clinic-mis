<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Collection;

class ReportsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $data;
    protected $type;

    public function __construct($data, $type)
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function collection(): Collection
    {
        switch ($this->type) {
            case 'patients':
                return collect($this->data['patients'] ?? []);
            case 'appointments':
                return collect($this->data['appointments'] ?? []);
            case 'treatments':
                return collect($this->data['treatments'] ?? []);
            case 'billing':
                return collect($this->data['billings'] ?? []);
            case 'inventory':
                return collect($this->data['transactions'] ?? []);
            case 'analytics':
                // For analytics, we'll export multiple sheets
                return collect([]);
            default:
                return collect([$this->data]);
        }
    }

    public function headings(): array
    {
        switch ($this->type) {
            case 'patients':
                return [
                    'Patient ID',
                    'Name',
                    'Phone',
                    'Email',
                    'Date of Birth',
                    'Gender',
                    'Address',
                    'Status',
                    'Total Treatments',
                    'Total Appointments',
                    'Created Date',
                    'Last Updated'
                ];

            case 'appointments':
                return [
                    'Appointment ID',
                    'Date',
                    'Start Time',
                    'End Time',
                    'Patient Name',
                    'Patient Phone',
                    'Doctor Name',
                    'Appointment Type',
                    'Treatment Type',
                    'Status',
                    'Notes',
                    'Created At'
                ];

            case 'treatments':
                return [
                    'Treatment ID',
                    'Patient Name',
                    'Doctor Name',
                    'Treatment Type',
                    'Description',
                    'Cost',
                    'Appointment Date',
                    'Status',
                    'Notes',
                    'Created At',
                    'Updated At'
                ];

            case 'billing':
                return [
                    'Invoice ID',
                    'Patient Name',
                    'Invoice Date',
                    'Due Date',
                    'Subtotal',
                    'Discount',
                    'Tax',
                    'Total',
                    'Status',
                    'Payment Method',
                    'Notes',
                    'Created At'
                ];

            case 'inventory':
                return [
                    'Transaction ID',
                    'Item Name',
                    'Transaction Type',
                    'Quantity',
                    'Old Stock',
                    'New Stock',
                    'Reason',
                    'User',
                    'Date'
                ];

            default:
                return ['Report Type', 'Generated At', 'Data'];
        }
    }

    public function map($item): array
    {
        switch ($this->type) {
            case 'patients':
                return [
                    $item->id,
                    $item->name,
                    $item->phone,
                    $item->email,
                    $item->date_of_birth?->format('Y-m-d'),
                    ucfirst($item->gender ?? 'N/A'),
                    $item->address,
                    ucfirst($item->status),
                    $item->treatments->count(),
                    $item->appointments->count(),
                    $item->created_at->format('Y-m-d H:i:s'),
                    $item->updated_at->format('Y-m-d H:i:s')
                ];

            case 'appointments':
                return [
                    $item->id,
                    $item->appointment_date,
                    $item->start_time,
                    $item->end_time,
                    $item->patient->name,
                    $item->patient->phone,
                    $item->doctor->name,
                    ucfirst(str_replace('_', ' ', $item->appointment_type)),
                    $item->treatmentType?->name ?? 'N/A',
                    ucfirst($item->status),
                    $item->notes,
                    $item->created_at->format('Y-m-d H:i:s')
                ];

            case 'treatments':
                return [
                    $item->id,
                    $item->patient->name,
                    $item->doctor->name,
                    $item->treatmentType->name,
                    $item->notes,
                    number_format($item->cost, 2),
                    $item->appointment?->appointment_date ?? 'N/A',
                    'Completed', // Assuming all treatments in report are completed
                    $item->notes,
                    $item->created_at->format('Y-m-d H:i:s'),
                    $item->updated_at->format('Y-m-d H:i:s')
                ];

            case 'billing':
                return [
                    $item->id,
                    $item->patient->name,
                    $item->invoice_date,
                    $item->due_date,
                    number_format($item->subtotal, 2),
                    number_format($item->discount ?? 0, 2),
                    number_format($item->tax ?? 0, 2),
                    number_format($item->total, 2),
                    ucfirst($item->status),
                    $item->payment_method ?? 'N/A',
                    $item->notes,
                    $item->created_at->format('Y-m-d H:i:s')
                ];

            case 'inventory':
                return [
                    $item->id,
                    $item->inventory->item_name,
                    ucfirst($item->type),
                    $item->quantity,
                    $item->old_stock,
                    $item->new_stock,
                    $item->reason ?? 'N/A',
                    $item->user?->name ?? 'System',
                    $item->created_at->format('Y-m-d H:i:s')
                ];

            default:
                return [$this->type, now()->format('Y-m-d H:i:s'), json_encode($this->data)];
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

        // Add borders to all cells
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . $sheet->getHighestRow())->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        return [];
    }

    // For analytics reports, we might want multiple sheets
    public function sheets(): array
    {
        if ($this->type === 'analytics') {
            return [
                'Treatment Trends' => new AnalyticsSheet($this->data['treatmentTrends'] ?? [], 'treatment_trends'),
                'Revenue Trends' => new AnalyticsSheet($this->data['revenueTrends'] ?? [], 'revenue_trends'),
                'Doctor Performance' => new AnalyticsSheet($this->data['doctorPerformance'] ?? [], 'doctor_performance'),
                'Patient Demographics' => new AnalyticsSheet($this->data['patientDemographics'] ?? [], 'demographics'),
            ];
        }

        return [$this];
    }
}

// Helper class for analytics sheets
class AnalyticsSheet implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $data;
    protected $sheetType;

    public function __construct($data, $sheetType)
    {
        $this->data = $data;
        $this->sheetType = $sheetType;
    }

    public function collection(): Collection
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        switch ($this->sheetType) {
            case 'treatment_trends':
                return ['Date', 'Treatment Count'];
            case 'revenue_trends':
                return ['Date', 'Revenue'];
            case 'doctor_performance':
                return ['Doctor Name', 'Treatments Count', 'Revenue Generated'];
            case 'demographics':
                return ['Category', 'Value', 'Count'];
            default:
                return ['Data'];
        }
    }
}
