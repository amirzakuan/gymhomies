@extends('app')

@section('content')
  <section class="card narrow-form">
      <h1>Edit Exercise</h1>

      @if ($errors->any())
        <div class="alert-error err" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.exercises.update', $exercise) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field-grid">
          <label class="f full" for="name">Exercise Name
            <input type="text" id="name" name="name" value="{{ old('name', $exercise->name) }}" class="{{ $errors->has('name') ? 'field-error' : '' }}" required>
          </label>
          <label class="f full" for="category">Category
            <input type="text" id="category" name="category" value="{{ old('category', $exercise->category) }}" class="{{ $errors->has('category') ? 'field-error' : '' }}" required>
          </label>
          <label class="f full" for="description">Description <small>Optional</small>
            <textarea id="description" name="description" rows="4" class="{{ $errors->has('description') ? 'field-error' : '' }}">{{ old('description', $exercise->description) }}</textarea>
          </label>
        </div>

        <div class="actions">
          <button type="submit" class="btn pri">Save Exercise</button>
          <a href="{{ route('admin.exercises') }}" class="btn">Cancel</a>
        </div>
      </form>
  </section>
@endsection
