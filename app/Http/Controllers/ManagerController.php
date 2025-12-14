<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Todo;

class ManagerController extends Controller
{
    public function dashboard()
    {
        return view('manager.dashboard', [
            'totalTodos' => Todo::count(),
            'completed' => Todo::where('status', 'completed')->count(),
            'pending' => Todo::where('status', 'pending')->count()
        ]);
    }

    public function todos()
    {
        return view('manager.todos.index', [
            'todos' => Todo::with('user')->get()
        ]);
    }

    public function users()
    {
        return view('manager.users.index', [
            'users' => User::where('role', 'user')->get()
        ]);
    }

    public function userTodos($id)
    {
        return view('manager.users.todos', [
            'todos' => Todo::where('user_id', $id)->get(),
            'user' => User::findOrFail($id)
        ]);
    }

    public function todoDetail($id)
    {
        return view('manager.todos.show', [
            'todo' => Todo::with('user')->findOrFail($id)
        ]);
    }
}
