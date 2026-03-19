<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class CheckInOutExport implements FromCollection, WithHeadings
{
    protected $duration;
    protected $officeTime;

    public function __construct($duration = 'same_month', $officeTime = '09:00:00')
    {
        $this->duration = $duration;
        $this->officeTime = $officeTime;
    }

    public function collection()
    {
        $query = Attendance::with('user');
        $query = $this->applyDateFilter($query, $this->duration);
        $data = $query->get();

        return $data->map(function($a){
            if ($a->checkin_time) {
                $timing_status = $a->checkin_time < $this->officeTime ? 'Before Time' :
                                 ($a->checkin_time == $this->officeTime ? 'On Time' : 'After Time');
            } else {
                $timing_status = 'Not Checked In';
            }

            return [
                'Employee Name' => $a->user->name,
                'Email' => $a->user->email,
                'Date' => Carbon::parse($a->date)->format('d/m/Y'),
                'Check-in' => $a->checkin_time ?? '-',
                'Check-out' => $a->checkout_time ?? '-',
                'Timing Status' => $timing_status,
            ];
        });
    }

    public function headings(): array
    {
        return ['Employee Name','Email','Date','Check-in','Check-out','Timing Status'];
    }

    private function applyDateFilter($query, $duration)
    {
        $now = Carbon::now();

        switch ($duration) {
            case 'same_month':
                $query->whereMonth('date', $now->month)->whereYear('date', $now->year);
                break;
            case 'previous_month':
                $query->whereMonth('date', $now->subMonth()->month)->whereYear('date', $now->year);
                break;
            case 'last_2_months':
                $query->where('date', '>=', Carbon::now()->subMonths(2)->startOfMonth());
                break;
            case 'last_3_months':
                $query->where('date', '>=', Carbon::now()->subMonths(3)->startOfMonth());
                break;
            case 'all':
            default:
                // no filter
                break;
        }

        return $query;
    }
}
