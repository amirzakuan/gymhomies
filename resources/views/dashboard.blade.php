@extends('app')

@section('content')
  <div style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
      <h1>Dashboard</h1>
      <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="{{ route('exercise') }}" class="btn">Log New Workout</a>
        @if (Auth::user()->isAdmin())
          <a href="{{ route('admin.users') }}" class="btn btn-secondary">Admin Panel</a>
        @endif
      </div>
    </div>

    @if (session('success'))
      <div style="background: rgba(0, 255, 102, 0.2); border: 1px solid var(--primary); color: var(--primary); padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem;">
        {{ session('success') }}
      </div>
    @endif

    @if (Auth::user()->isAdmin())
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div class="card" style="padding: 1.25rem; margin: 0;">
          <p style="color: var(--text-muted); font-size: 0.85rem;">Total Users</p>
          <h2 style="margin-top: 0.5rem; font-size: 2rem;">{{ $stats['total_users'] }}</h2>
        </div>
        <div class="card" style="padding: 1.25rem; margin: 0;">
          <p style="color: var(--text-muted); font-size: 0.85rem;">Admins</p>
          <h2 style="margin-top: 0.5rem; font-size: 2rem;">{{ $stats['total_admins'] }}</h2>
        </div>
        <div class="card" style="padding: 1.25rem; margin: 0;">
          <p style="color: var(--text-muted); font-size: 0.85rem;">Workouts Logged</p>
          <h2 style="margin-top: 0.5rem; font-size: 2rem;">{{ $stats['total_workouts'] }}</h2>
        </div>
        <div class="card" style="padding: 1.25rem; margin: 0;">
          <p style="color: var(--text-muted); font-size: 0.85rem;">Exercises</p>
          <h2 style="margin-top: 0.5rem; font-size: 2rem;">{{ $stats['total_exercises'] }}</h2>
        </div>
      </div>
    @endif

    @if ($workoutSessions->isEmpty())
      <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
        <p style="font-size: 1.1rem; margin-bottom: 1rem;">No workouts logged yet.</p>
        <a href="{{ route('exercise') }}" class="btn">Log Your First Workout</a>
      </div>
    @else
      <div style="display: grid; gap: 1.5rem;">
        @foreach ($workoutSessions as $session)
          <div class="card">
            <h3 style="margin-bottom: 0.5rem;">{{ $session->exercise_name }}</h3>
            <p style="color: var(--text-muted); margin-bottom: 1rem;">{{ $session->created_at->format('M d, Y @ g:i A') }}</p>

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1rem;">
              <div>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Sets</p>
                <p style="font-size: 1.2rem; font-weight: bold;">{{ $session->sets }}</p>
              </div>
              <div>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Reps</p>
                <p style="font-size: 1.2rem; font-weight: bold;">{{ $session->reps }}</p>
              </div>
              @if ($session->weight)
                <div>
                  <p style="color: var(--text-muted); font-size: 0.9rem;">Weight (lbs)</p>
                  <p style="font-size: 1.2rem; font-weight: bold;">{{ $session->weight }}</p>
                </div>
              @endif
            </div>

            @if ($session->notes)
              <p style="color: var(--text-muted); border-top: 1px solid #333; padding-top: 1rem;">
                <strong>Notes:</strong> {{ $session->notes }}
              </p>
            @endif
          </div>
        @endforeach
      </div>
    @endif
  </div>
@endsection
