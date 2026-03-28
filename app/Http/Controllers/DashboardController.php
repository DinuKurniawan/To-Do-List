<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->string('search'));
        $status = $request->string('status')->toString();
        $priority = $request->string('priority')->toString();
        $categoryId = $request->integer('category_id');

        $query = $user->tasks()->with('category');

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($status !== '') {
            if (in_array($status, ['pending', 'completed'], true)) {
                $query->where('status', $status);
            }
        }

        if ($priority !== '') {
            if (in_array($priority, ['low', 'medium', 'high'], true)) {
                $query->where('priority', $priority);
            }
        }

        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        $sort = $request->string('sort', 'custom')->toString();
        if ($sort === 'due_asc') {
            $query->orderByRaw('due_date IS NULL')->orderBy('due_date');
        } elseif ($sort === 'priority_desc') {
            $query->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END");
        } else {
            $query->orderBy('sort_order')->orderByDesc('created_at');
        }

        $tasks = $query->paginate(10)->withQueryString();
        $categories = $user->categories()->orderBy('name')->get();
        $trashedTasks = $user->tasks()->onlyTrashed()->orderByDesc('deleted_at')->limit(10)->get();

        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->tasks()->where('status', 'completed')->count();
        $pendingTasks = max($totalTasks - $completedTasks, 0);
        $progress = $totalTasks > 0 ? (int) round(($completedTasks / $totalTasks) * 100) : 0;

        return view('dashboard', [
            'tasks' => $tasks,
            'categories' => $categories,
            'trashedTasks' => $trashedTasks,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'pendingTasks' => $pendingTasks,
            'progress' => $progress,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'priority' => $priority,
                'category_id' => $categoryId > 0 ? (string) $categoryId : '',
                'sort' => $sort,
            ],
        ]);
    }
}
