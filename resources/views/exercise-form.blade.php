@extends('app')

@section('content')
<section class="card narrow-form">
  <div class="page-heading">
    <h1>Log Workout</h1>
    <span class="note">Show up. Put in work.</span>
  </div>

  @if ($errors->any())
    <div class="alert-error err" role="alert">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('workout.save') }}" method="POST">
    @csrf

    <div class="field-grid">
      <label class="f full" for="exercise_name">Exercise Name
        <input type="text" id="exercise_name" name="exercise_name" placeholder="e.g., Dumbbell Curl" value="{{ old('exercise_name') }}" class="{{ $errors->has('exercise_name') ? 'field-error' : '' }}" required>
      </label>
      <label class="f" for="sets">Sets
        <input type="number" id="sets" name="sets" min="1" value="{{ old('sets', 3) }}" class="{{ $errors->has('sets') ? 'field-error' : '' }}" required>
      </label>
      <label class="f" for="reps">Reps
        <input type="number" id="reps" name="reps" min="1" value="{{ old('reps', 10) }}" class="{{ $errors->has('reps') ? 'field-error' : '' }}" required>
      </label>
      <label class="f" for="weight">Weight (lbs) <small>Optional</small>
        <input type="number" id="weight" name="weight" step="0.5" min="0" value="{{ old('weight') }}" placeholder="Leave empty if not applicable" class="{{ $errors->has('weight') ? 'field-error' : '' }}">
      </label>
      <label class="f full" for="notes">Notes <small>Optional</small>
        <textarea id="notes" name="notes" placeholder="Any additional notes about this workout..." rows="4" class="{{ $errors->has('notes') ? 'field-error' : '' }}">{{ old('notes') }}</textarea>
      </label>
    </div>

    <div class="actions">
      <button type="submit" class="btn pri">Save Workout</button>
      <a href="{{ route('dashboard') }}" class="btn">Cancel</a>
    </div>
  </form>

  <section class="soft camera-entry">
    <h2>Train with the camera</h2>
    <p class="muted">Get live rep counting and movement feedback. Camera video is not uploaded or stored.</p>
    <a href="{{ route('exercise.camera') }}" class="btn">Open Camera Detector</a>
  </section>
</section>
@endsection
