<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorAttendance;
use App\Exports\AttendanceExport;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class DoctorAttendanceReportController extends Controller
{
    public function index(Request $request)
    {
        $doctorId = $request->get('doctor_id');
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        $reportType = $request->get('type', 'monthly');

        $doctors = Doctor::active()->with('user')->get();

        return view('doctor-attendances.reports.index', compact('doctors', 'doctorId', 'month', 'year', 'reportType'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'doctor_id' => 'nullable|exists:doctors,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:' . (Carbon::now()->year + 1),
            'type' => 'required|in:daily,monthly,department,late_arrivals,absences,overtime',
        ]);

        $doctorId = $request->doctor_id;
        $month = $request->month;
        $year = $request->year;
        $type = $request->type;

        $query = DoctorAttendance::with('doctor.user')
            ->when($doctorId, function($q) use ($doctorId) {
                $q->where('doctor_id', $doctorId);
            });

        switch ($type) {
            case 'daily':
                $attendances = $query->whereDay('date', $request->get('day', Carbon::now()->day))
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->get();
                break;

            case 'monthly':
                $attendances = $query->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->orderBy('date')
                    ->get();
                break;

            case 'department':
                $attendances = $query->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->whereNotNull('department')
                    ->orderBy('department')
                    ->orderBy('date')
                    ->get()
                    ->groupBy('department');
                break;

            case 'late_arrivals':
                $attendances = $query->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->where('late_minutes', '>', 0)
                    ->orderBy('late_minutes', 'desc')
                    ->get();
                break;

            case 'absences':
                $attendances = $query->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->where('status', 'absent')
                    ->orderBy('date')
                    ->get();
                break;

            case 'overtime':
                $attendances = $query->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->where('overtime_hours', '>', 0)
                    ->orderBy('overtime_hours', 'desc')
                    ->get();
                break;
        }

        $stats = $this->calculateStats($attendances, $type);

        if ($request->has('export')) {
            return $this->exportReport($attendances, $stats, $type, $month, $year);
        }

        return view('doctor-attendances.reports.show', compact('attendances', 'stats', 'type', 'month', 'year', 'doctorId'));
    }

    public function dashboard(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        // Monthly overview
        $monthlyStats = $this->getMonthlyStats($month, $year);

        // Department-wise stats
        $departmentStats = $this->getDepartmentStats($month, $year);

        // Recent late arrivals
        $recentLate = DoctorAttendance::with('doctor.user')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('late_minutes', '>', 0)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        // Recent absences
        $recentAbsences = DoctorAttendance::with('doctor.user')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('status', 'absent')
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        return view('doctor-attendances.reports.dashboard', compact(
            'monthlyStats',
            'departmentStats',
            'recentLate',
            'recentAbsences',
            'month',
            'year'
        ));
    }

    private function calculateStats($attendances, $type)
    {
        if ($type === 'department') {
            $stats = [];
            foreach ($attendances as $department => $deptAttendances) {
                $stats[$department] = [
                    'total_doctors' => $deptAttendances->pluck('doctor_id')->unique()->count(),
                    'total_days' => $deptAttendances->count(),
                    'present_days' => $deptAttendances->where('status', 'present')->count(),
                    'absent_days' => $deptAttendances->where('status', 'absent')->count(),
                    'leave_days' => $deptAttendances->where('status', 'leave')->count(),
                    'half_days' => $deptAttendances->where('status', 'half_day')->count(),
                    'total_late_minutes' => $deptAttendances->sum('late_minutes'),
                    'total_overtime_hours' => $deptAttendances->sum('overtime_hours'),
                    'attendance_percentage' => $deptAttendances->count() > 0 ?
                        round(($deptAttendances->where('status', 'present')->count() / $deptAttendances->count()) * 100, 2) : 0,
                ];
            }
            return $stats;
        }

        return [
            'total_records' => $attendances->count(),
            'total_doctors' => $attendances->pluck('doctor_id')->unique()->count(),
            'present_days' => $attendances->where('status', 'present')->count(),
            'absent_days' => $attendances->where('status', 'absent')->count(),
            'leave_days' => $attendances->where('status', 'leave')->count(),
            'half_days' => $attendances->where('status', 'half_day')->count(),
            'total_late_minutes' => $attendances->sum('late_minutes'),
            'total_overtime_hours' => $attendances->sum('overtime_hours'),
            'average_late_minutes' => $attendances->where('late_minutes', '>', 0)->avg('late_minutes') ?? 0,
            'average_overtime_hours' => $attendances->where('overtime_hours', '>', 0)->avg('overtime_hours') ?? 0,
            'attendance_percentage' => $attendances->count() > 0 ?
                round(($attendances->where('status', 'present')->count() / $attendances->count()) * 100, 2) : 0,
        ];
    }

    private function getMonthlyStats($month, $year)
    {
        $attendances = DoctorAttendance::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        return $this->calculateStats($attendances, 'monthly');
    }

    private function getDepartmentStats($month, $year)
    {
        $attendances = DoctorAttendance::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->whereNotNull('department')
            ->get()
            ->groupBy('department');

        return $this->calculateStats($attendances, 'department');
    }

    private function exportReport($attendances, $stats, $type, $month, $year)
    {
        $filename = "attendance_report_{$type}_{$year}_{$month}.xlsx";

        return Excel::download(new AttendanceExport($attendances, $stats, $type), $filename);
    }
}