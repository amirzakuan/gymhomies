@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 450px; margin: 3rem auto;">
  <h1 style="text-align: center; font-size: 2rem;">Gym<span style="color: var(--primary);">Homies</span></h1>
  <p style="text-align: center; color: var(--text-muted); margin-bottom: 1.5rem;">Sign in to access your workout tracker</p>

  @if ($errors->any())
    <div style="background: rgba(255, 51, 51, 0.2); border: 1px solid var(--danger); color: #ff9999; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
      <ul style="margin-left: 1.2rem; list-style-type: disc;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if (session('success'))
    <div style="background: rgba(0, 255, 102, 0.2); border: 1px solid var(--primary); color: var(--primary); padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;">
      {{ session('success') }}
    </div>
  @endif

  <form action="{{ url('/login') }}" method="POST">
    @csrf

    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Enter your username" required autofocus>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Enter your password" required>

    <button type="submit" class="btn" style="width: 100%; margin-top: 0.5rem;">Sign In</button>
  </form>

  <!-- REGISTER OPTION LINK -->
  <div style="text-align: center; margin-top: 1.5rem; border-top: 1px solid #333; padding-top: 1rem;">
    <p style="color: var(--text-muted); font-size: 0.95rem;">
      Don't have an account yet?
      <a href="{{ route('register') }}" style="color: var(--primary); font-weight: bold; text-decoration: none; margin-left: 0.25rem;">Create an Account</a>
    </p>
  </div>
</div>
@endsection
