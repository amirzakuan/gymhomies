@extends('app')

@section('content')
  <div class="card" style="max-width:480px;margin:2rem auto;">
    <h2 style="margin-bottom:1rem;">Create account</h2>

    @if($errors->any())
      <div style="color:var(--danger);margin-bottom:1rem;">
        {{ $errors->first() }}
      </div>
    @endif

    @if(session('status'))
      <div style="color:var(--primary);margin-bottom:1rem;">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ url('/register') }}">
      @csrf
      <label for="name">Name</label>
      <input id="name" name="name" type="text" value="{{ old('name') }}" required />

      <label for="email">Email</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" required />

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required />

      <label for="password_confirmation">Confirm Password</label>
      <input id="password_confirmation" name="password_confirmation" type="password" required />

      <button class="btn" type="submit">Register</button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem; border-top: 1px solid #333; padding-top: 1rem;">
      <p style="color: var(--text-muted); font-size: 0.95rem;">
        Already have an account?
        <a href="{{ route('login') }}" style="color: var(--primary); font-weight: bold; text-decoration: none; margin-left: 0.25rem;">Sign In</a>
      </p>
    </div>
  </div>
@endsection
