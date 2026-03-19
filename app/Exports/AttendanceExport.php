<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class AttendanceExport implements FromCollection, WithHeadings
{
    protected $duration;

    public function __construct($duration = 'same_month')
    {
        $this->duration = $duration;
    }

    public function collection()
    {
        $query = Attendance::with('user');
        $query = $this->applyDateFilter($query, $this->duration);
        $attendances = $query->get();

        return $attendances->map(function($a){

            $checkinLocation = ($a->checkin_lat && $a->checkin_lng)
                ? 'https://maps.google.com/?q='.$a->checkin_lat.','.$a->checkin_lng
                : '-';

            $checkoutLocation = ($a->checkout_lat && $a->checkout_lng)
                ? 'https://maps.google.com/?q='.$a->checkout_lat.','.$a->checkout_lng
                : '-';

            return [
                'Employee Name' => $a->user ? $a->user->name : '-',
                'Email' => $a->user ? $a->user->email : '-',
                'Date' => $a->date ? Carbon::parse($a->date)->format('d/m/Y') : '-',
                'Status' => $a->status ? $a->status : '-',
                'Check-in' => $a->checkin_time ? $a->checkin_time : '-',
                'Check-out' => $a->checkout_time ? $a->checkout_time : '-',
                'Check-in Location' => $checkinLocation,
                'Check-out Location' => $checkoutLocation,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Employee Name',
            'Email',
            'Date',
            'Status',
            'Check-in',
            'Check-out',
            'Check-in Location',
            'Check-out Location'
        ];
    }

    private function applyDateFilter($query, $duration)
    {
        $now = Carbon::now();

        switch ($duration) {

            case 'same_month':
                $query->whereMonth('date', $now->month)
                      ->whereYear('date', $now->year);
                break;

            case 'previous_month':
                $prev = Carbon::now()->subMonth();
                $query->whereMonth('date', $prev->month)
                      ->whereYear('date', $prev->year);
                break;

            case 'last_2_months':
                $query->where('date','>=',Carbon::now()->subMonths(2)->startOfMonth());
                break;

            case 'last_3_months':
                $query->where('date','>=',Carbon::now()->subMonths(3)->startOfMonth());
                break;

            case 'all':
            default:
                break;
        }

        return $query;
    }
}