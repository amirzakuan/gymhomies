@extends('app')

@section('content')
<div class="card">
  <h2 style="margin-bottom: 1.5rem;">Log Workout</h2>

  @if ($errors->any())
    <div style="background: rgba(255, 51, 51, 0.2); border: 1px solid var(--danger); color: #ff9999; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
      <ul style="margin-left: 1.2rem; list-style-type: disc;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('workout.save') }}" method="POST">
    @csrf

    <label for="exercise_name">Exercise Name</label>
    <input type="text" id="exercise_name" name="exercise_name" placeholder="e.g., Dumbbell Curl" value="{{ old('exercise_name') }}" required>

    <label for="sets">Sets</label>
    <input type="number" id="sets" name="sets" min="1" value="{{ old('sets', 3) }}" required>

    <label for="reps">Reps</label>
    <input type="number" id="reps" name="reps" min="1" value="{{ old('reps', 10) }}" required>

    <label for="weight">Weight (lbs) - Optional</label>
    <input type="number" id="weight" name="weight" step="0.5" min="0" value="{{ old('weight') }}" placeholder="Leave empty if not applicable">

    <label for="notes">Notes - Optional</label>
    <textarea id="notes" name="notes" placeholder="Any additional notes about this workout..." rows="4">{{ old('notes') }}</textarea>

    <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
      <button type="submit" class="btn" style="flex: 1;">Save Workout</button>
      <a href="{{ route('dashboard') }}" class="btn" style="flex: 1; text-align: center; text-decoration: none;">Cancel</a>
    </div>
  </form>

  <hr style="border: none; border-top: 1px solid #333; margin: 2rem 0;">
  <p style="text-align: center; color: var(--text-muted); margin-bottom: 1rem;">Or use our AI-powered camera detector:</p>
  <a href="{{ route('exercise.camera') }}" class="btn btn-secondary" style="width: 100%; text-align: center; text-decoration: none;">Open Camera Detector</a>
</div>
@endsection
