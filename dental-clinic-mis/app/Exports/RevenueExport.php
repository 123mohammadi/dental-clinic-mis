<?php

namespace App\Exports;

use App\Models\Billing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RevenueExport implements FromCollection, WithHeadings
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Billing::whereBetween('invoice_date', [$this->startDate, $this->endDate])
                      ->where('status', 'paid')
                      ->with('patient')
                      ->get()
                      ->map(function ($billing) {
                          return [
                              'invoice_number' => $billing->invoice_number,
                              'patient' => $billing->patient->name,
                              'date' => $billing->invoice_date,
                              'amount' => $billing->total,
                          ];
                      });
    }

    public function headings(): array
    {
        return ['انوایس نمبر', 'مریض', 'نیټه', 'مقدار'];
    }
}