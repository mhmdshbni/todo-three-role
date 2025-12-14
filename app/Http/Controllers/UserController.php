<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard()
    {
        $todos = Todo::where('user_id', Auth::id())->get();
        return view('user.dashboard', compact('todos'));
    }

    public function index()
    {
        $todos = Todo::where('user_id', Auth::id())->get();
        return view('user.todos.index', compact('todos'));
    }

    public function create()
    {
        return view('user.todos.create');
    }

    public function store(Request $request)
    {
        Todo::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect('/user/todos');
    }

    public function show($id)
    {
        $todo = Todo::where('user_id', Auth::id())->findOrFail($id);
        return view('user.todos.show', compact('todo'));
    }

    public function edit($id)
    {
        $todo = Todo::where('user_id', Auth::id())->findOrFail($id);
        return view('user.todos.edit', compact('todo'));
    }

    public function update(Request $request, $id)
    {
        $todo = Todo::where('user_id', Auth::id())->findOrFail($id);

        $todo->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('/user/todos');
    }

    public function destroy($id)
    {
        $todo = Todo::where('user_id', Auth::id())->findOrFail($id);
        $todo->delete();
        return back();
    }
}
