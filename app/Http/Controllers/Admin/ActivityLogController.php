<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(): View
    {
        $activities = ActivityLog::query()
            ->with('user')
            ->latest('id')
            ->paginate(25);

        return view('admin.activityLogs.list.index', compact('activities'));
    }
}
