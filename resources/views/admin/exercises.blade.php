@extends('app')

@section('content')
  <header class="page-heading">
    <h1>Exercise Catalog</h1>
    <a href="{{ route('admin.users') }}" class="btn">Back to Users</a>
  </header>

    @if (session('success'))
      <div class="success-message" role="status">
        {{ session('success') }}
      </div>
    @endif

    <section class="card">
      <h2>Add New Exercise</h2>
      <form action="{{ route('admin.exercises.store') }}" method="POST">
        @csrf

        <div class="field-grid">
          <label class="f" for="name">Exercise Name
            <input type="text" id="name" name="name" placeholder="e.g., Dumbbell Curl" required>
          </label>
          <label class="f" for="category">Category
            <input type="text" id="category" name="category" placeholder="e.g., Arms" required>
          </label>
          <label class="f full" for="description">Description <small>Optional</small>
            <textarea id="description" name="description" rows="4" placeholder="Brief instructions or notes for this exercise"></textarea>
          </label>
        </div>
        <div class="actions"><button type="submit" class="btn pri">Add Exercise</button></div>
      </form>
    </section>

    <section class="card">
      <h2>Exercise Library</h2>
      @if ($exercises->isEmpty())
        <div class="soft empty-state"><p>Nothing here yet. Add the first exercise to the catalog.</p></div>
      @else
        <div class="workout-list">
          @foreach ($exercises as $exercise)
            <article class="exercise-row">
                <div>
                  <h3>{{ $exercise->name }}</h3>
                  <span class="tag">{{ $exercise->category }}</span>
                  @if ($exercise->description)
                    <p class="muted">{{ $exercise->description }}</p>
                  @endif
                </div>
                <div class="actions">
                  <a href="{{ route('admin.exercises.edit', $exercise) }}" class="btn">Edit</a>
                  <form action="{{ route('admin.exercises.delete', $exercise) }}" method="POST" onsubmit="return confirm('Delete this exercise?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn dng">Delete</button>
                  </form>
                </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>
@endsection
