<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view-activity-logs');
    }

    public function index(Request $request)
    {
        $query = Activity::with(['subject', 'causer'])
            ->latest();

        if ($request->has('subject_type')) {
            $query->where('subject_type', $request->subject_type);
        }

        if ($request->has('user_id')) {
            $query->where('causer_id', $request->user_id);
        }

        $activities = $query->paginate(50);

        return view('activity.index', compact('activities'));
    }
}

