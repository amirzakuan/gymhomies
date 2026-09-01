@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 450px; margin: 3rem auto;">
  <h1 style="text-align: center; font-size: 2rem;">Gym<span style="color: var(--primary);">Homies</span></h1>
  <p style="text-align: center; color: var(--text-muted); margin-bottom: 1.5rem;">Create an account to track your workouts</p>

  @if ($errors->any())
    <div style="background: rgba(255, 51, 51, 0.2); border: 1px solid var(--danger); color: #ff9999; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
      <ul style="margin-left: 1.2rem;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('register') }}" method="POST">
    @csrf

    <label for="name">Full Name</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe" required autofocus>

    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="johndoe" required>

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="At least 6 characters" required>

    <label for="password_confirmation">Confirm Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" required>

    <button type="submit" class="btn" style="width: 100%; margin-top: 0.5rem;">Create Account</button>
  </form>

  <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
    Already have an account? <a href="{{ route('login') }}" style="color: var(--primary); text-decoration: none;">Log In</a>
  </p>
</div>
@endsection
