<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (! empty($data['category_id'])) {
            abort_unless($user->categories()->whereKey($data['category_id'])->exists(), 403);
        }

        $nextSort = (int) ($user->tasks()->withTrashed()->max('sort_order') ?? 0) + 1;
        $data['sort_order'] = $nextSort;

        $user->tasks()->create($data);

        return redirect()->route('dashboard')->with('status', 'task-created');
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $data = $request->validated();

        if (! empty($data['category_id'])) {
            abort_unless($request->user()->categories()->whereKey($data['category_id'])->exists(), 403);
        }

        $task->update($data);

        return redirect()->route('dashboard')->with('status', 'task-updated');
    }

    public function toggle(Task $task): RedirectResponse
    {
        abort_unless($task->user_id === request()->user()->id, 403);

        $task->update([
            'status' => $task->status === 'pending' ? 'completed' : 'pending',
        ]);

        return redirect()->route('dashboard')->with('status', 'task-toggled');
    }

    public function reorder(Task $task): RedirectResponse
    {
        $user = request()->user();
        abort_unless($task->user_id === $user->id, 403);

        $position = request()->integer('position');
        if ($position <= 0) {
            return redirect()->route('dashboard')->withErrors(['reorder' => 'Posisi urutan tidak valid.']);
        }

        $tasks = $user->tasks()->orderBy('sort_order')->orderBy('id')->get();
        $ordered = $tasks->reject(fn (Task $item) => $item->id === $task->id)->values();
        $insertIndex = min($position - 1, $ordered->count());
        $ordered->splice($insertIndex, 0, [$task]);

        foreach ($ordered as $index => $item) {
            $item->update(['sort_order' => $index + 1]);
        }

        return redirect()->route('dashboard')->with('status', 'task-reordered');
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_unless($task->user_id === request()->user()->id, 403);

        $task->delete();

        return redirect()->route('dashboard')->with('status', 'task-deleted');
    }

    public function restore(string $task): RedirectResponse
    {
        $trashedTask = request()->user()->tasks()->onlyTrashed()->whereKey($task)->firstOrFail();
        $trashedTask->restore();

        return redirect()->route('dashboard')->with('status', 'task-restored');
    }

    public function forceDelete(string $task): RedirectResponse
    {
        $trashedTask = request()->user()->tasks()->onlyTrashed()->whereKey($task)->firstOrFail();
        $trashedTask->forceDelete();

        return redirect()->route('dashboard')->with('status', 'task-force-deleted');
    }
}
