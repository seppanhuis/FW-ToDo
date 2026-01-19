<?php

namespace App\Http\Controllers;

use App\Models\todo;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Status statistieken
        $statusCounts = [
            'todo' => $user->todos()->where('status', 'Todo')->count(),
            'in_progress' => $user->todos()->where('status', 'In Progress')->count(),
            'done' => $user->todos()->where('status', 'Done')->count(),
        ];

        // Categorie statistieken
        $categoryStats = Category::withCount(['todos' => function ($query) use ($user) {
            $query->where('user_id', $user->id);
        }])->get();

        // Totaal aantal todos
        $totalTodos = $user->todos()->count();

        return view('dashboard', compact('statusCounts', 'categoryStats', 'totalTodos'));
    }
}
