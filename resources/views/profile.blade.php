@extends('app')

@section('content')
  <section class="card profile-card">
      <h1>User Profile</h1>

      @if (session('success'))
        <div class="success-message" role="status">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="alert-error err" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="profile-upload">
          <div class="profile-photo">
          @if (Auth::user()->profile_picture)
            <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile Picture"
              >
          @else
            <span>No Photo</span>
          @endif
          </div>

          <label class="f" for="profile_picture">Upload Profile Picture
            <input type="file" id="profile_picture" name="profile_picture" accept="image/*" class="{{ $errors->has('profile_picture') ? 'field-error' : '' }}">
            <small>JPG, PNG, GIF (Max 2MB)</small>
          </label>
        </div>

        <div class="field-grid">
          <label class="f" for="name">Name
            <input type="text" id="name" name="name" value="{{ Auth::user()->name }}" class="{{ $errors->has('name') ? 'field-error' : '' }}" required>
          </label>
          <label class="f" for="age">Age
            <input type="number" id="age" name="age" min="13" max="120" value="{{ Auth::user()->age }}" class="{{ $errors->has('age') ? 'field-error' : '' }}">
          </label>
          <label class="f full" for="fitness_goal">Fitness Goal
            <input type="text" id="fitness_goal" name="fitness_goal" placeholder="e.g., Build Muscle, Lose Weight" value="{{ Auth::user()->fitness_goal }}" class="{{ $errors->has('fitness_goal') ? 'field-error' : '' }}">
          </label>
          <div class="f">
            <span class="field-label">Email</span>
            <p class="readonly-field">{{ Auth::user()->email }}</p>
          </div>
          <div class="f">
            <span class="field-label">Member Since</span>
            <p class="readonly-field">{{ Auth::user()->created_at->format('M d, Y') }}</p>
          </div>
        </div>

        <div class="actions">
          <button type="submit" class="btn pri">Save Changes</button>
          <a href="{{ route('dashboard') }}" class="btn">Cancel</a>
        </div>
      </form>
  </section>
@endsection
