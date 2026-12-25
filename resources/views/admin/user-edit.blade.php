@extends('app')

@section('content')
  <section class="card narrow-form">
      <h1>Edit User</h1>

      @if ($errors->any())
        <div class="alert-error err" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field-grid">
          @if ($user->profile_picture)
          <div class="profile-photo f full">
            <img src="{{ route('profile.picture', $user) }}" alt="Current profile picture">
          </div>
          @endif
          <label class="f" for="name">Name
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="{{ $errors->has('name') ? 'field-error' : '' }}" required>
          </label>
          <label class="f" for="email">Email
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="{{ $errors->has('email') ? 'field-error' : '' }}" required>
          </label>
          <label class="f" for="age">Age
            <input type="number" id="age" name="age" min="13" max="120" value="{{ old('age', $user->age) }}" class="{{ $errors->has('age') ? 'field-error' : '' }}">
          </label>
          <label class="f" for="fitness_goal">Fitness Goal
            <input type="text" id="fitness_goal" name="fitness_goal" value="{{ old('fitness_goal', $user->fitness_goal) }}" class="{{ $errors->has('fitness_goal') ? 'field-error' : '' }}">
          </label>
          <label class="f full" for="profile_picture">Profile Picture
            <input type="file" id="profile_picture" name="profile_picture" accept="image/*" class="{{ $errors->has('profile_picture') ? 'field-error' : '' }}">
          </label>
          <label class="f full checkbox-field" for="is_admin">
            <input type="checkbox" id="is_admin" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
            <span>Admin access</span>
          </label>
        </div>

        <div class="actions">
          <button type="submit" class="btn pri">Save User</button>
          <a href="{{ route('admin.users') }}" class="btn">Cancel</a>
        </div>
      </form>
  </section>
@endsection
