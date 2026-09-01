@extends('app')

@section('content')
  <div style="max-width: 1100px; margin: 2rem auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap;">
      <h1>Admin: Users</h1>
      <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="{{ route('admin.admins.create') }}" class="btn">Create Admin</a>
        <a href="{{ route('admin.exercises') }}" class="btn btn-secondary">Manage Exercises</a>
      </div>
    </div>

    @if (session('success'))
      <div style="background: rgba(0, 255, 102, 0.2); border: 1px solid var(--primary); color: var(--primary); padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div style="background: rgba(255, 51, 51, 0.2); border: 1px solid var(--danger); color: #ff9999; padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
        {{ session('error') }}
      </div>
    @endif

    <div class="card">
      <table style="width: 100%; border-collapse: collapse; color: var(--text-light);">
        <thead>
          <tr style="border-bottom: 1px solid #333; text-align: left;">
            <th style="padding: 0.75rem;">Name</th>
            <th style="padding: 0.75rem;">Email</th>
            <th style="padding: 0.75rem;">Role</th>
            <th style="padding: 0.75rem;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($users as $user)
            <tr style="border-bottom: 1px solid #2a2a2a;">
              <td style="padding: 0.75rem;">{{ $user->name }}</td>
              <td style="padding: 0.75rem;">{{ $user->email }}</td>
              <td style="padding: 0.75rem;">{{ $user->isAdmin() ? 'Admin' : 'User' }}</td>
              <td style="padding: 0.75rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary" style="padding: 0.5rem 0.9rem;">Edit</a>
                @if (Auth::id() !== $user->id)
                  <form action="{{ route('admin.users.delete', $user) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 0.9rem;">Delete</button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
