@extends('app')

@section('content')
  <section class="card auth-card">
    <img class="logo-auth" src="{{ asset('gymhomies-logo.png') }}" alt="GymHomies">
    <h1>Sign in</h1>
    <p class="muted">Sign in to access your workout tracker.</p>

    @if($errors->any())
      <div class="alert-error err" role="alert">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
      @csrf
      <div class="field-grid">
        <label class="f full" for="email">Email
          <input id="email" name="email" type="email" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'field-error' : '' }}" required />
        </label>
        <label class="f full" for="password">Password
          <input id="password" name="password" type="password" class="{{ $errors->has('password') ? 'field-error' : '' }}" required />
        </label>
        <button class="btn pri full" type="submit">Sign in</button>
      </div>
    </form>

    <div class="auth-footer">
      <p class="muted">
        Don't have an account yet?
        <a href="{{ route('register') }}">Create an Account</a>
      </p>
    </div>
  </section>
@endsection
