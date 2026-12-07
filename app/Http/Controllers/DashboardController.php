<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Attendance;
use App\Models\DailyReport;
use App\Models\TodoItem;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        $projects = Project::with(['attendances', 'dailyReports', 'todoItems'])->get();
        $myProject = Project::with(['attendances', 'dailyReports', 'todoItems'])->first();
        
        $latestReports = DailyReport::with('project')->latest('report_date')->take(5)->get();
        $todayAttendance = Attendance::latest('attendance_date')->first();
        $todos = TodoItem::all();

        return view('home', compact(
            'user',
            'role',
            'projects',
            'myProject',
            'latestReports',
            'todayAttendance',
            'todos'
        ));
    }
}