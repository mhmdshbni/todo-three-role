@foreach($tasks as $task)
  <div>
    <h3>{{ $task->title }} ({{ $task->status }})</h3>
    <p>{{ $task->description }}</p>
    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
      @csrf
      <select name="status">
        <option value="pending" {{ $task->status=='pending'?'selected':'' }}>Pending</option>
        <option value="in_progress" {{ $task->status=='in_progress'?'selected':'' }}>In Progress</option>
        <option value="done" {{ $task->status=='done'?'selected':'' }}>Done</option>
      </select>
      <button type="submit">Update</button>
    </form>
  </div>
@endforeach
