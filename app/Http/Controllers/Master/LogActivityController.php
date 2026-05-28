<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\LogActivityService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogActivityController extends Controller
{
    protected LogActivityService $logActivityService;

    public function __construct(LogActivityService $logActivityService)
    {
        $this->logActivityService = $logActivityService;
    }

    public function index(Request $request): View
    {
        $users = User::select('id', 'name')->orderBy('name')->get();
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $userId = $request->input('user_id');
        $activity = $request->input('activity');
        $limit = $request->input('limit', 10);

        $logs = $this->logActivityService->paginateView($dateFrom, $dateTo, $userId, $activity, $limit);
        return view('pages.master.log-activity.index', compact('users', 'logs'));
    }

    public function list(Request $request): mixed
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $userId = $request->input('user_id');
        $activity = $request->input('activity');
        $limit = $request->input('limit', 10);

        $logs = $this->logActivityService->paginateView($dateFrom, $dateTo, $userId, $activity, $limit);
        return view('pages.master.log-activity.list', compact('logs'));
    }
}
