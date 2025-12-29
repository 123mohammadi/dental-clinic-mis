<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class AttendanceExport implements FromView, WithTitle
{
    protected $attendances;
    protected $stats;
    protected $type;

    public function __construct($attendances, $stats, $type)
    {
        $this->attendances = $attendances;
        $this->stats = $stats;
        $this->type = $type;
    }

    public function view(): View
    {
        return view('exports.attendance', [
            'attendances' => $this->attendances,
            'stats' => $this->stats,
            'type' => $this->type,
        ]);
    }

    public function title(): string
    {
        return ucfirst($this->type) . ' Attendance Report';
    }
}