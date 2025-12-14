<?php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }

    // Untuk admin atau manager: lihat semua tugas (admin semua, manager yang dibuat oleh manager)
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $tasks = Task::with(['creator','assignee'])->latest()->paginate(15);
        } elseif ($user->role === 'manager') {
            $tasks = Task::where('assigned_by', $user->id)->with(['creator','assignee'])->latest()->paginate(15);
        } else {
            abort(403);
        }
        return view('tasks.index', compact('tasks'));
    }

    // Form create (admin & manager)
    public function create()
    {
        $this->authorizeCreate();
        $users = User::where('role','user')->get(); // assign only to users
        return view('tasks.create', compact('users'));
    }

    // Simpan tugas
    public function store(Request $request)
    {
        $this->authorizeCreate();
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'due_date' => 'nullable|date',
        ]);
        $data['assigned_by'] = Auth::id();
        Task::create($data);
        return redirect()->route('tasks.index')->with('success','Tugas dibuat');
    }

    // View tugas untuk user biasa (my tasks)
    public function myTasks()
    {
        $user = Auth::user();
        $tasks = Task::where('assigned_to', $user->id)->with('creator')->paginate(10);
        return view('tasks.my_tasks', compact('tasks'));
    }

    // Update status (oleh assignee saja)
    public function updateStatus(Request $request, $id)
    {
        $task = Task::where('assigned_to', Auth::id())->findOrFail($id);
        $request->validate(['status' => 'required|in:pending,in_progress,done']);
        $task->update(['status' => $request->status]);
        return back()->with('success','Status diperbarui');
    }

    protected function authorizeCreate()
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin','manager'])) {
            abort(403);
        }
    }
}
