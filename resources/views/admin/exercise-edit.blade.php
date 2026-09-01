@extends('app')

@section('content')
  <div style="max-width: 700px; margin: 2rem auto;">
    <div class="card">
      <h2 style="margin-bottom: 1.5rem;">Edit Exercise</h2>

      @if ($errors->any())
        <div style="background: rgba(255, 51, 51, 0.2); border: 1px solid var(--danger); color: #ff9999; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
          <ul style="margin-left: 1.2rem; list-style-type: disc;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.exercises.update', $exercise) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Exercise Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $exercise->name) }}" required>

        <label for="category">Category</label>
        <input type="text" id="category" name="category" value="{{ old('category', $exercise->category) }}" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $exercise->description) }}</textarea>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
          <button type="submit" class="btn" style="flex: 1;">Save Exercise</button>
          <a href="{{ route('admin.exercises') }}" class="btn btn-secondary" style="flex: 1; text-align: center; text-decoration: none;">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
