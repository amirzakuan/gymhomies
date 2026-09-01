<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>GymHomies - AI Exercise Analyzer</title>

  <style>
    :root {
      --primary: #ccff00;
      --bg-dark: #121212;
      --card-bg: #1e1e1e;
      --input-bg: #2a2a2a;
      --text-light: #ffffff;
      --text-muted: #aaaaaa;
      --danger: #ff3333;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
    body { background-color: var(--bg-dark); color: var(--text-light); min-height: 100vh; }

    nav { display: flex; justify-content: space-between; align-items: center; padding: 1rem 2rem; background-color: var(--card-bg); border-bottom: 1px solid #333; }
    .logo { font-size: 1.5rem; font-weight: bold; }
    .logo span { color: var(--primary); }
    .nav-links { display: flex; list-style: none; gap: 1.5rem; align-items: center; }
    .nav-links a, .nav-links button { color: var(--text-light); text-decoration: none; background: none; border: none; cursor: pointer; font-size: 1rem; }
    .nav-links a:hover { color: var(--primary); }

    .container { max-width: 850px; margin: 2rem auto; padding: 0 1rem; }
    .card { background-color: var(--card-bg); padding: 2rem; border-radius: 12px; border: 1px solid #2a2a2a; margin-bottom: 1.5rem; }

    .btn { background-color: var(--primary); color: #121212; padding: 0.75rem 1.5rem; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-secondary { background: #333; color: #fff; }
    .btn-danger { background: var(--danger); color: #fff; }

    input, select, textarea { width: 100%; padding: 0.75rem; margin-top: 0.5rem; margin-bottom: 1.2rem; background: var(--input-bg); border: 1px solid #444; color: #fff; border-radius: 6px; font-family: 'Segoe UI', sans-serif; }
    label { color: var(--text-muted); font-size: 0.9rem; }
  </style>
  @yield('scripts')
</head>
<body>

  @auth
  <nav>
    <div class="logo">Gym<span>Homies</span></div>
    <ul class="nav-links">
      <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
      <li><a href="{{ route('exercise') }}">Workout Engine</a></li>
      @if (Auth::user()->isAdmin())
        <li><a href="{{ route('admin.users') }}">Admin Users</a></li>
        <li><a href="{{ route('admin.exercises') }}">Manage Exercises</a></li>
      @endif
      <li style="display: flex; align-items: center; gap: 0.5rem;">
        @if (Auth::user()->profile_picture)
          <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile"
            style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary);">
        @else
          <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--input-bg); border: 2px solid var(--primary);"></div>
        @endif
        <a href="{{ route('profile') }}">{{ Auth::user()->name }}</a>
      </li>
      <li>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit">Logout</button>
        </form>
      </li>
    </ul>
  </nav>
  @endauth

  <div class="container">
    @yield('content')
  </div>

</body>
</html>
