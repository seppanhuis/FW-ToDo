<?php

namespace App\Http\Controllers;

use App\Models\Subtask;
use App\Models\todo;
use Illuminate\Http\Request;

class SubtaskController extends Controller
{
    public function store(Request $request, todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $todo->subtasks()->create($validated);

        return back()->with('success', 'Subtask toegevoegd!');
    }

    public function toggle(Subtask $subtask)
    {
        if ($subtask->todo->user_id !== auth()->id()) {
            abort(403);
        }

        $subtask->update(['completed' => !$subtask->completed]);

        return back();
    }

    public function destroy(Subtask $subtask)
    {
        if ($subtask->todo->user_id !== auth()->id()) {
            abort(403);
        }

        $subtask->delete();

        return back()->with('success', 'Subtask verwijderd!');
    }
}
