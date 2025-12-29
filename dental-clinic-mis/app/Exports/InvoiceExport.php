<?php

namespace App\Exports;

use App\Models\Billing;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class InvoiceExport implements FromView
{
    protected $billing;

    public function __construct(Billing $billing)
    {
        $this->billing = $billing->load(['patient', 'treatment', 'payments']);
    }

    public function view(): View
    {
        return view('billing.excel', ['billing' => $this->billing]);
    }
}