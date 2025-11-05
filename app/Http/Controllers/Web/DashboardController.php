<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $cacheKey = 'dashboard_stats_' . $user->id;

        $stats = Cache::remember($cacheKey, 300, function () use ($user) {
            return [
                'total_tasks' => Task::forUser($user->id)->count(),
                'pending_tasks' => Task::forUser($user->id)->pending()->count(),
                'in_progress_tasks' => Task::forUser($user->id)->inProgress()->count(),
                'completed_tasks' => Task::forUser($user->id)->completed()->count(),
                'overdue_tasks' => Task::forUser($user->id)->overdue()->count(),
                'high_priority_tasks' => Task::forUser($user->id)->highPriority()->count(),
                'total_teams' => Team::whereHas('users', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->count(),
                'tasks_completed_this_week' => Task::forUser($user->id)
                    ->completed()
                    ->where('completed_at', '>=', now()->startOfWeek())
                    ->count(),
                'average_completion_time' => $this->getAverageCompletionTime($user->id),
                'tasks_by_priority' => Task::forUser($user->id)
                    ->select('priority', DB::raw('count(*) as count'))
                    ->groupBy('priority')
                    ->pluck('count', 'priority'),
            ];
        });

        // Recent tasks
        $recentTasks = Task::forUser($user->id)
            ->with(['team', 'assignee', 'creator'])
            ->latest()
            ->limit(10)
            ->get();

        // Overdue tasks
        $overdueTasks = Task::forUser($user->id)
            ->overdue()
            ->with(['team', 'assignee'])
            ->get();

        return view('dashboard.index', compact('stats', 'recentTasks', 'overdueTasks'));
    }

    private function getAverageCompletionTime(int $userId): ?float
    {
        $avgTime = Task::forUser($userId)
            ->completed()
            ->whereNotNull('completed_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, completed_at)) as avg_hours')
            ->value('avg_hours');

        return $avgTime ? round($avgTime, 2) : null;
    }
}

