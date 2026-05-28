<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getStats()
    {
        return [
            'total_users' => User::count(),
            'total_roles' => Role::count(),
            'active_users' => User::whereDate('created_at', today())->count(),
            'total_logs' => ActivityLog::count(),
            'recent_logs' => ActivityLog::with('user')->latest()->take(10)->get(),
            'user_registrations' => User::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
        ];
    }
}
