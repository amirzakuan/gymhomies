@extends('app')

@section('content')
  <section class="card narrow-form">
      <h1>Create New Admin</h1>

      @if ($errors->any())
        <div class="alert-error err" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.admins.store') }}" method="POST">
        @csrf

        <div class="field-grid">
          <label class="f full" for="name">Full Name
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="{{ $errors->has('name') ? 'field-error' : '' }}" required>
          </label>
          <label class="f full" for="email">Email
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'field-error' : '' }}" required>
          </label>
          <label class="f" for="password">Password
            <input type="password" id="password" name="password" class="{{ $errors->has('password') ? 'field-error' : '' }}" required>
          </label>
          <label class="f" for="password_confirmation">Confirm Password
            <input type="password" id="password_confirmation" name="password_confirmation" class="{{ $errors->has('password') ? 'field-error' : '' }}" required>
          </label>
        </div>

        <div class="actions">
          <button type="submit" class="btn pri">Create Admin</button>
          <a href="{{ route('admin.users') }}" class="btn">Cancel</a>
        </div>
      </form>
  </section>
@endsection
