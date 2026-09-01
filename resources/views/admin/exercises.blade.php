@extends('app')

@section('content')
  <div style="max-width: 900px; margin: 2rem auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap;">
      <h1>Exercises</h1>
      <a href="{{ route('admin.users') }}" class="btn btn-secondary">Back to Users</a>
    </div>

    @if (session('success'))
      <div style="background: rgba(0, 255, 102, 0.2); border: 1px solid var(--primary); color: var(--primary); padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
        {{ session('success') }}
      </div>
    @endif

    <div class="card" style="margin-bottom: 2rem;">
      <h2 style="margin-bottom: 1rem;">Add New Exercise</h2>
      <form action="{{ route('admin.exercises.store') }}" method="POST">
        @csrf

        <label for="name">Exercise Name</label>
        <input type="text" id="name" name="name" placeholder="e.g., Dumbbell Curl" required>

        <label for="category">Category</label>
        <input type="text" id="category" name="category" placeholder="e.g., Arms" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" placeholder="Brief instructions or notes for this exercise"></textarea>

        <button type="submit" class="btn">Add Exercise</button>
      </form>
    </div>

    <div class="card">
      <h2 style="margin-bottom: 1rem;">Exercise Library</h2>
      @if ($exercises->isEmpty())
        <p style="color: var(--text-muted);">No exercises have been added yet.</p>
      @else
        <div style="display: grid; gap: 1rem;">
          @foreach ($exercises as $exercise)
            <div style="border: 1px solid #333; border-radius: 8px; padding: 1rem; background: rgba(255,255,255,0.02);">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                  <h3 style="margin-bottom: 0.35rem;">{{ $exercise->name }}</h3>
                  <p style="color: var(--primary); font-size: 0.9rem; margin-bottom: 0.5rem;">{{ $exercise->category }}</p>
                  @if ($exercise->description)
                    <p style="color: var(--text-muted);">{{ $exercise->description }}</p>
                  @endif
                </div>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                  <a href="{{ route('admin.exercises.edit', $exercise) }}" class="btn btn-secondary" style="padding: 0.5rem 0.75rem;">Edit</a>
                  <form action="{{ route('admin.exercises.delete', $exercise) }}" method="POST" onsubmit="return confirm('Delete this exercise?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 0.75rem;">Delete</button>
                  </form>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
@endsection
