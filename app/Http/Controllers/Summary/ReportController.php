<?php

namespace App\Http\Controllers\Summary;

use App\Http\Controllers\Controller;
use App\Models\Patien\PatientInfos;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //

    public function patientReports(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();
        $weekStart = $date->copy()->startOfWeek();
        $weekEnd = $date->copy()->endOfWeek();
        $monthStart = $date->copy()->startOfMonth();
        $monthEnd = $date->copy()->endOfMonth();

        $users = User::with(['patients'])->get();

        // Calculate total patients of all users for overall percentage
        $totalpatientsAllUsers = $users->sum(function ($user) {
            return $user->patients->count();
        });

        $report = $users->map(function ($user) use ($date, $weekStart, $weekEnd, $monthStart, $monthEnd, $totalpatientsAllUsers) {

            $formatpatients = function ($patients) {
                return $patients->map(function ($task) {
                    $task->saved_date = $task->created_at->format('l, M d, Y');
                    return $task;
                });
            };

            // Monthly patients for this user
            $monthlypatients = $user->patients->filter(function ($task) use ($monthStart, $monthEnd) {
                return $task->created_at->between($monthStart, $monthEnd);
            });
            $monthlyTotal = $monthlypatients->count();
            $monthly = $formatpatients($monthlypatients);

            // Daily patients
            $dailypatients = $user->patients->filter(function ($task) use ($date) {
                return $task->created_at->isSameDay($date);
            });
            $dailyTotal = $dailypatients->count();
            $dailyPercentage = $monthlyTotal > 0 ? round(($dailyTotal / $monthlyTotal) * 100, 2) : 0;
            $daily = $formatpatients($dailypatients);

            // Weekly patients
            $weeklypatients = $user->patients->filter(function ($task) use ($weekStart, $weekEnd) {
                return $task->created_at->between($weekStart, $weekEnd);
            });
            $weeklyTotal = $weeklypatients->count();
            $weeklyPercentage = $monthlyTotal > 0 ? round(($weeklyTotal / $monthlyTotal) * 100, 2) : 0;
            $weekly = $formatpatients($weeklypatients);

            // Overall total patients for this user
            $overallTotal = $user->patients->count();

            // Overall percentage relative to all users
            $overallPercentage = $totalpatientsAllUsers > 0 ? round(($overallTotal / $totalpatientsAllUsers) * 100, 2) . '%' : '0%';

            return [
                'user' => $user,
                'overall_total_patients' => $overallTotal,
                'overall_percentage' => $overallPercentage,
                'daily' => [
                    'total' => $dailyTotal,
                    'percentage_of_month' => $dailyPercentage . '%',
                    'patients' => $daily
                ],
                'weekly' => [
                    'start' => $weekStart->toDateString(),
                    'end' => $weekEnd->toDateString(),
                    'total' => $weeklyTotal,
                    'percentage_of_month' => $weeklyPercentage . '%',
                    'patients' => $weekly
                ],
                'monthly' => [
                    'start' => $monthStart->toDateString(),
                    'end' => $monthEnd->toDateString(),
                    'total' => $monthlyTotal,
                    'patients' => $monthly
                ]
            ];
        });

        return response()->json([
            'date_used' => $date->toDateString(),
            'total_patients_all_users' => $totalpatientsAllUsers,
            'report' => $report
        ]);
    }
}
