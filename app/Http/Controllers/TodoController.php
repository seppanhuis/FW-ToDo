<?php

namespace App\Http\Controllers;

use App\Models\todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todo = todo::all();

        return view('todo.index', [
            'todo' => $todo
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Todo,In Progress,Done',
        ]);

        todo::create($validated);

        return redirect()
            ->route('todo.index')
            ->with('success', 'Todo succesvol aangemaakt!');
    }

    public function edit(todo $todo)
    {
        return view('todo.edit', compact('todo'));
    }

    public function update(Request $request, todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Todo,In Progress,Done',
        ]);

        $todo->update($validated);

        return redirect()
            ->route('todo.index')
            ->with('success', 'Todo bijgewerkt!');
    }

    public function destroy(todo $todo)
    {
        $todo->delete();

        return redirect()
            ->route('todo.index')
            ->with('success', 'Todo verwijderd!');
    }

    // snelle status switch
    public function updateStatus(todo $todo)
    {
        $nextStatus = match ($todo->status) {
            'Todo' => 'In Progress',
            'In Progress' => 'Done',
            default => 'Todo',
        };

        $todo->update(['status' => $nextStatus]);

        return back();
    }

}
