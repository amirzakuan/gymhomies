@extends('app')

@section('content')
  <div class="card" style="max-width:480px;margin:2rem auto;">
    <h2 style="margin-bottom:1rem;">Sign in</h2>

    @if($errors->any())
      <div style="color:var(--danger);margin-bottom:1rem;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
      @csrf
      <label for="email">Email</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" required />

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required />

      <button class="btn" type="submit">Sign in</button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem; border-top: 1px solid #333; padding-top: 1rem;">
      <p style="color: var(--text-muted); font-size: 0.95rem;">
        Don't have an account yet?
        <a href="{{ route('register') }}" style="color: var(--primary); font-weight: bold; text-decoration: none; margin-left: 0.25rem;">Create an Account</a>
      </p>
    </div>
  </div>
@endsection
