<?php

namespace App\Http\Controllers\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Models\Menu;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index(Request $request)
    {
        $stats = $this->dashboardService->getStats();
        $totalUsers = $stats['total_users'];
        $totalRoles = $stats['total_roles'];
        $totalMenus = Menu::all()->count();
        $totalLogs = $stats['total_logs'];
        $recentLogs = $stats['recent_logs'];

        return view('pages.dashboard.index', compact('totalUsers', 'totalRoles', 'totalMenus', 'totalLogs', 'recentLogs'));
    }
}
