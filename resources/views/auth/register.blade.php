@extends('app')

@section('content')
  <section class="card auth-card">
    <img class="logo-auth" src="{{ asset('gymhomies-logo.png') }}" alt="GymHomies">
    <h1>Create account</h1>
    <p class="muted">Create an account to track your workouts.</p>

    @if($errors->any())
      <div class="alert-error err" role="alert">
        {{ $errors->first() }}
      </div>
    @endif

    @if(session('status'))
      <div class="success-message" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ url('/register') }}">
      @csrf
      <div class="field-grid">
        <label class="f full" for="name">Name
          <input id="name" name="name" type="text" value="{{ old('name') }}" class="{{ $errors->has('name') ? 'field-error' : '' }}" required />
        </label>
        <label class="f full" for="email">Email
          <input id="email" name="email" type="email" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'field-error' : '' }}" required />
        </label>
        <label class="f full" for="password">Password
          <input id="password" name="password" type="password" class="{{ $errors->has('password') ? 'field-error' : '' }}" required />
        </label>
        <label class="f full" for="password_confirmation">Confirm Password
          <input id="password_confirmation" name="password_confirmation" type="password" class="{{ $errors->has('password') ? 'field-error' : '' }}" required />
        </label>
        <button class="btn pri full" type="submit">Register</button>
      </div>
    </form>

    <div class="auth-footer">
      <p class="muted">
        Already have an account?
        <a href="{{ route('login') }}">Sign In</a>
      </p>
    </div>
  </section>
@endsection
