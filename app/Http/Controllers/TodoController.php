<?php

namespace App\Http\Controllers;

use App\Models\todo;
use App\Models\Category;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = todo::with('category')
            ->where('user_id', auth()->id());

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $todo = $query->get();
        $categories = Category::all();

        return view('todo.index', [
            'todo' => $todo,
            'categories' => $categories,
            'selectedCategory' => $request->category
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('todo.create', compact('categories'));
    }

    /**
     * Display the specified resource.
     */
    public function show(todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $todo->load(['category', 'subtasks']);

        return view('todo.show', compact('todo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:Todo,In Progress,Done',
        ]);

        auth()->user()->todos()->create($validated);

        return redirect()
            ->route('todo.index')
            ->with('success', 'Todo succesvol aangemaakt!');
    }

    public function edit(todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('todo.edit', compact('todo', 'categories'));
    }

    public function update(Request $request, todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:Todo,In Progress,Done',
        ]);

        $todo->update($validated);

        return redirect()
            ->route('todo.index')
            ->with('success', 'Todo bijgewerkt!');
    }

    public function destroy(todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $todo->delete();

        return redirect()
            ->route('todo.index')
            ->with('success', 'Todo verwijderd!');
    }

    // snelle status switch
    public function updateStatus(todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $nextStatus = match ($todo->status) {
            'Todo' => 'In Progress',
            'In Progress' => 'Done',
            default => 'Todo',
        };

        $todo->update(['status' => $nextStatus]);

        return back();
    }

    public function trash()
    {
        $todo = todo::with('category')
            ->onlyTrashed()
            ->where('user_id', auth()->id())
            ->get();

        return view('todo.trash', compact('todo'));
    }

    public function restore($id)
    {
        $todo = todo::onlyTrashed()->findOrFail($id);

        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $todo->restore();

        return redirect()
            ->route('todo.trash')
            ->with('success', 'Todo hersteld!');
    }

    public function forceDelete($id)
    {
        $todo = todo::onlyTrashed()->findOrFail($id);

        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $todo->forceDelete();

        return redirect()
            ->route('todo.trash')
            ->with('success', 'Todo permanent verwijderd!');
    }

}
