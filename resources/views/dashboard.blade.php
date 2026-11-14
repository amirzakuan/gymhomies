@extends('app')

@section('content')
  <header class="page-heading">
    <div>
      <span class="note">Stronger every session</span>
      <h1>Dashboard</h1>
    </div>
    <div class="actions dashboard-actions">
      <a href="{{ route('exercise') }}" class="btn pri">Log New Workout</a>
      @if (Auth::user()->isAdmin())
        <a href="{{ route('admin.users') }}" class="btn">Admin Panel</a>
      @endif
    </div>
  </header>

  @if (session('success'))
    <div class="success-message" role="status">{{ session('success') }}</div>
  @endif

  @if (Auth::user()->isAdmin())
    <section>
      <h2>App Overview</h2>
      <div class="stats">
        <div class="stat"><div class="num">{{ $stats['total_users'] }}</div><div class="lbl">Total Users</div></div>
        <div class="stat"><div class="num">{{ $stats['total_admins'] }}</div><div class="lbl">Admins</div></div>
        <div class="stat"><div class="num">{{ $stats['total_workouts'] }}</div><div class="lbl">Workouts Logged</div></div>
        <div class="stat"><div class="num">{{ $stats['total_exercises'] }}</div><div class="lbl">Exercises</div></div>
      </div>
    </section>
  @endif

  <section class="stats member-stats" aria-label="Your workout progress">
    <div class="stat">
      <div class="num">{{ $weeklySessionCount }}</div>
      <div class="lbl">Sessions This Week</div>
    </div>
    <div class="stat">
      <div class="num">{{ $streak }}</div>
      <div class="lbl">Day Streak</div>
    </div>
  </section>

  <section>
    <div class="row weekly-heading">
      <div>
        <h2>Weekly Activity</h2>
        <p class="muted">{{ $weekStart->format('M d') }} – {{ $weekStart->copy()->addDays(6)->format('M d, Y') }}</p>
      </div>
      <span class="stamp">{{ $weeklySessionCount }} total</span>
    </div>

    <div class="week-grid">
      @foreach ($weeklyExerciseCounts as $day => $count)
        @php($dayDate = $weekStart->copy()->addDays($loop->index))
        @php($dateKey = $dayDate->toDateString())
        <button
          type="button"
          class="day-tile"
          data-workout-day="{{ $dateKey }}"
          aria-controls="workout-details-{{ $dateKey }}"
          aria-pressed="false"
          aria-label="{{ $dayDate->format('l, F j') }}: {{ $count }} {{ Str::plural('workout', $count) }}. Show workouts."
        >
          <span class="day-tally" aria-hidden="true">
            @if ($count > 0)
              {{ str_repeat('|', min($count, 5)) }}@if ($count > 5) ×{{ $count }}@endif
            @else
              ·
            @endif
          </span>
          <span class="day-label">{{ $day }}</span>
        </button>
      @endforeach
    </div>

    <div id="workout-day-details" class="soft details-panel" aria-live="polite">
      <p id="workout-day-prompt" class="muted">Select a day to see its completed workouts.</p>
      @foreach ($weeklyExerciseCounts as $day => $count)
        @php($dayDate = $weekStart->copy()->addDays($loop->index))
        @php($dateKey = $dayDate->toDateString())
        <div id="workout-details-{{ $dateKey }}" data-workout-details="{{ $dateKey }}" hidden>
          <h3>{{ $dayDate->format('l, F j') }}</h3>
          @forelse ($weeklySessionsByDate->get($dateKey, collect()) as $session)
            <div class="workout-row">
              <strong>{{ $session->exercise_name }}</strong>
              <span class="muted">
                — {{ $session->sets }} {{ Str::plural('set', $session->sets) }},
                {{ $session->reps }} {{ Str::plural('rep', $session->reps) }}
                @if ($session->weight)
                  · {{ $session->weight }} lbs
                @endif
              </span>
            </div>
          @empty
            <p class="muted">No workouts recorded on this day.</p>
          @endforelse
        </div>
      @endforeach
    </div>
  </section>

  <section>
    <div class="row">
      <h2>Workout History</h2>
    </div>
    @if ($workoutSessions->isEmpty())
      <div class="soft empty-state">
        <h2>First rep starts here.</h2>
        <p class="muted">No workouts logged yet. Record your first session to start building your history.</p>
        <a href="{{ route('exercise') }}" class="btn pri">Log Your First Workout</a>
      </div>
    @else
      <div class="workout-list">
        @foreach ($workoutSessions as $session)
          <article class="workout-row">
            <div class="row">
              <div>
                <h3>{{ $session->exercise_name }}</h3>
                <p class="muted">{{ $session->created_at->format('M d, Y @ g:i A') }}</p>
              </div>
              @if (str_contains($session->exercise_name, 'AI Detected'))
                <span class="tag">Camera-tracked</span>
              @endif
            </div>
            <div class="workout-meta">
              <span><span class="lbl">Sets</span> {{ $session->sets }}</span>
              <span><span class="lbl">Reps</span> {{ $session->reps }}</span>
              @if ($session->weight)
                <span><span class="lbl">Weight</span> {{ $session->weight }} lbs</span>
              @endif
            </div>
            @if ($session->notes)
              <p class="muted workout-notes"><strong>Notes:</strong> {{ $session->notes }}</p>
            @endif
          </article>
        @endforeach
      </div>
    @endif
  </section>

  <script>
    const workoutDayButtons = document.querySelectorAll('[data-workout-day]');
    const workoutDayPrompt = document.getElementById('workout-day-prompt');

    workoutDayButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const selectedDate = button.dataset.workoutDay;
        workoutDayPrompt.hidden = true;

        workoutDayButtons.forEach((dayButton) => {
          dayButton.setAttribute('aria-pressed', dayButton === button);
        });

        document.querySelectorAll('[data-workout-details]').forEach((details) => {
          details.hidden = details.dataset.workoutDetails !== selectedDate;
        });
      });
    });
  </script>
@endsection
