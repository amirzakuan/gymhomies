<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>GymHomies - AI Exercise Analyzer</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;700&family=Big+Shoulders+Stencil+Display:wght@700;900&family=Permanent+Marker&family=Space+Mono:wght@400;700&display=swap">
  @vite('resources/css/gymhomies.css')
  @yield('scripts')
</head>
<body>

  <div class="decor" aria-hidden="true">
    <svg width="760" height="560" viewBox="0 0 760 560" style="right:-200px;top:380px;transform:rotate(-8deg);opacity:.6"><defs><filter id="n" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="7" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter></defs><text x="20" y="470" fill="none" stroke="#FF1F3D" stroke-width="6" filter="url(#n)" style="font:900 560px 'Big Shoulders Stencil Display',sans-serif">GH</text></svg>
    <svg width="420" height="320" viewBox="0 0 420 320" style="left:-90px;bottom:40px;transform:rotate(5deg);opacity:.45"><text x="10" y="270" fill="none" stroke="#FF1F3D" stroke-width="5" filter="url(#n)" style="font:900 320px 'Big Shoulders Stencil Display',sans-serif">GH</text></svg>
  </div>

  @auth
  <nav class="nav">
    <a class="logo" href="{{ route('dashboard') }}" aria-label="GymHomies home">
      <img src="{{ asset('gymhomies-logo.png') }}" alt="GymHomies">
    </a>
    <ul class="nav-links">
      <li><a class="{{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
      <li><a class="{{ request()->routeIs('exercise', 'exercise.camera') ? 'on' : '' }}" href="{{ route('exercise') }}">Workout Engine</a></li>
      @if (Auth::user()->isAdmin())
        <li><a class="{{ request()->routeIs('admin.users', 'admin.users.*', 'admin.admins.*') ? 'on' : '' }}" href="{{ route('admin.users') }}">Admin Users</a></li>
        <li><a class="{{ request()->routeIs('admin.exercises', 'admin.exercises.*') ? 'on' : '' }}" href="{{ route('admin.exercises') }}">Exercises</a></li>
      @endif
      <li class="profile-nav">
        @if (Auth::user()->profile_picture)
          <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile"
            >
        @else
          <div class="avatar-placeholder" aria-hidden="true"></div>
        @endif
        <a class="{{ request()->routeIs('profile') ? 'on' : '' }}" href="{{ route('profile') }}">{{ Auth::user()->name }}</a>
      </li>
      <li>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit">Sign out</button>
        </form>
      </li>
    </ul>
  </nav>
  @endauth

  <main class="wrap">
    @yield('content')
  </main>

</body>
</html>
