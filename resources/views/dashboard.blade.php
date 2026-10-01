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

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
      <div class="card" style="padding: 1.25rem; margin: 0;">
        <p style="color: var(--text-muted); font-size: 0.85rem;">Exercises This Week</p>
        <h2 style="margin-top: 0.5rem; font-size: 2rem;">{{ $weeklySessionCount }}</h2>
        <p style="color: var(--text-muted); margin-top: 0.35rem;">Completed workout sessions</p>
      </div>
      <div class="card" style="padding: 1.25rem; margin: 0;">
        <p style="color: var(--text-muted); font-size: 0.85rem;">Current Streak</p>
        <h2 style="margin-top: 0.5rem; font-size: 2rem;">{{ $streak }} <span style="font-size: 1rem; font-weight: normal;">{{ Str::plural('day', $streak) }}</span></h2>
        <p style="color: var(--text-muted); margin-top: 0.35rem;">Consecutive days with a workout</p>
      </div>
    </div>

    <div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
      <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
          <h2 style="margin-bottom: 0.35rem;">Weekly Exercise Activity</h2>
          <p style="color: var(--text-muted);">{{ $weekStart->format('M d') }} - {{ $weekStart->copy()->addDays(6)->format('M d, Y') }}</p>
        </div>
        <span style="color: var(--primary); font-weight: bold;">{{ $weeklySessionCount }} total</span>
      </div>

      @php($maxWeeklyExercises = max(1, $weeklyExerciseCounts->max()))
      <div style="display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 0.75rem; align-items: end; min-height: 180px;">
        @foreach ($weeklyExerciseCounts as $day => $count)
          <div style="display: grid; grid-template-rows: 1.5rem 120px 1.5rem; gap: 0.5rem; align-items: end; text-align: center;">
            <strong style="font-size: 0.9rem;">{{ $count }}</strong>
            <div style="height: 120px; display: flex; align-items: end; justify-content: center; border-bottom: 1px solid #333;">
              <div title="{{ $count }} {{ Str::plural('exercise', $count) }} on {{ $day }}" style="width: min(2.5rem, 70%); height: {{ $count ? max(10, ($count / $maxWeeklyExercises) * 100) : 2 }}%; background: var(--primary); border-radius: 4px 4px 0 0;"></div>
            </div>
            <span style="color: var(--text-muted); font-size: 0.8rem;">{{ $day }}</span>
          </div>
        @endforeach
      </div>
    </div>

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
