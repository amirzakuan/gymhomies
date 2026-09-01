@extends('app')

@section('content')
  <div style="max-width: 600px; margin: 2rem auto;">
    <div class="card">
      <h2 style="margin-bottom: 1.5rem;">Create New Admin</h2>

      @if ($errors->any())
        <div style="background: rgba(255, 51, 51, 0.2); border: 1px solid var(--danger); color: #ff9999; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
          <ul style="margin-left: 1.2rem; list-style-type: disc;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.admins.store') }}" method="POST">
        @csrf

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
          <button type="submit" class="btn" style="flex: 1;">Create Admin</button>
          <a href="{{ route('admin.users') }}" class="btn btn-secondary" style="flex: 1; text-align: center; text-decoration: none;">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
