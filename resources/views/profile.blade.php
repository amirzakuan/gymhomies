@extends('app')

@section('content')
  <div style="max-width: 600px; margin: 2rem auto;">
    <div class="card">
      <h2 style="margin-bottom: 1.5rem;">User Profile</h2>

      @if (session('success'))
        <div style="background: rgba(0, 255, 102, 0.2); border: 1px solid var(--primary); color: var(--primary); padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem;">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div style="background: rgba(255, 51, 51, 0.2); border: 1px solid var(--danger); color: #ff9999; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
          <ul style="margin-left: 1.2rem; list-style-type: disc;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Profile Picture -->
        <div style="text-align: center; margin-bottom: 2rem;">
          @if (Auth::user()->profile_picture)
            <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile Picture"
              style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary); margin-bottom: 1rem;">
          @else
            <div style="width: 150px; height: 150px; border-radius: 50%; background: var(--input-bg); border: 3px solid var(--primary); margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center;">
              <span style="color: var(--text-muted);">No Photo</span>
            </div>
          @endif

          <label for="profile_picture" style="display: block; margin-top: 1rem;">Upload Profile Picture</label>
          <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
          <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.5rem;">JPG, PNG, GIF (Max 2MB)</p>
        </div>

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ Auth::user()->name }}" required>

        <label for="age">Age</label>
        <input type="number" id="age" name="age" min="13" max="120" value="{{ Auth::user()->age }}">

        <label for="fitness_goal">Fitness Goal</label>
        <input type="text" id="fitness_goal" name="fitness_goal" placeholder="e.g., Build Muscle, Lose Weight" value="{{ Auth::user()->fitness_goal }}">

        <label style="display: block; margin-bottom: 0.5rem; margin-top: 1.5rem;">Email</label>
        <p style="background: var(--input-bg); padding: 0.75rem; border-radius: 6px; border: 1px solid #444; color: var(--text-muted);">{{ Auth::user()->email }}</p>

        <label style="display: block; margin-bottom: 0.5rem; margin-top: 1.5rem;">Member Since</label>
        <p style="background: var(--input-bg); padding: 0.75rem; border-radius: 6px; border: 1px solid #444; color: var(--text-muted);">{{ Auth::user()->created_at->format('M d, Y') }}</p>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
          <button type="submit" class="btn" style="flex: 1;">Save Changes</button>
          <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="flex: 1; text-align: center; text-decoration: none;">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
