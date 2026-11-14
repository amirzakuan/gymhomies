@extends('app')

@section('content')
  <header class="page-heading">
    <h1>Admin Users</h1>
    <div class="actions">
      <a href="{{ route('admin.admins.create') }}" class="btn pri">Create Admin</a>
      <a href="{{ route('admin.exercises') }}" class="btn">Manage Exercises</a>
    </div>
  </header>

    @if (session('success'))
      <div class="success-message" role="status">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="alert-error" role="alert">
        {{ session('error') }}
      </div>
    @endif

    <section class="card">
      <div class="table-scroll">
      <table class="users">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($users as $user)
            <tr>
              <td>{{ $user->name }}</td>
              <td>{{ $user->email }}</td>
              <td><span class="tag {{ $user->isAdmin() ? 'a' : '' }}">{{ $user->isAdmin() ? 'Admin' : 'Member' }}</span></td>
              <td class="table-actions">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn">Edit</a>
                @if (Auth::id() !== $user->id)
                  <form action="{{ route('admin.users.delete', $user) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn dng">Delete</button>
                  </form>
                @else
                  <span class="muted self-delete-note">You can't delete yourself</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      </div>
    </section>
@endsection
