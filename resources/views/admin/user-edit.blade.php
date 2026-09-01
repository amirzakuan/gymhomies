@extends('app')

@section('content')
  <div style="max-width: 700px; margin: 2rem auto;">
    <div class="card">
      <h2 style="margin-bottom: 1.5rem;">Edit User</h2>

      @if ($errors->any())
        <div style="background: rgba(255, 51, 51, 0.2); border: 1px solid var(--danger); color: #ff9999; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
          <ul style="margin-left: 1.2rem; list-style-type: disc;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label for="age">Age</label>
        <input type="number" id="age" name="age" min="13" max="120" value="{{ old('age', $user->age) }}">

        <label for="fitness_goal">Fitness Goal</label>
        <input type="text" id="fitness_goal" name="fitness_goal" value="{{ old('fitness_goal', $user->fitness_goal) }}">

        <label for="profile_picture">Profile Picture</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

        <label for="is_admin" style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.2rem;">
          <input type="checkbox" id="is_admin" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
          <span>Admin access</span>
        </label>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
          <button type="submit" class="btn" style="flex: 1;">Save User</button>
          <a href="{{ route('admin.users') }}" class="btn btn-secondary" style="flex: 1; text-align: center; text-decoration: none;">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
