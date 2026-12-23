<!DOCTYPE html>
<html>
  <head>
    <title>{{ $title }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ asset('css/myStyles.css') }}" type="text/css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body>
    <nav class="site-nav">
      <div class="nav-container drop-shadow-lg">
        <div class="site-links">
          <a href="/" class="nav-links {{ $title === 'Index' ? 'active' : '' }}">Darts app</a>        
          @auth
          <!--only show account relavant content to non-guest users -->
           <a href="/game" class="nav-links {{ $title === 'Start A Match' ? 'active' : '' }}">Start a Match</a>
            <a href="/profile" class="nav-links {{ $title === 'Profile' ? 'active' : '' }}">Profile</a>
          <img class="nav-avatar" src="{{ asset('Avatars/avatar-' . Auth::user()->avatar . '.svg') }}" alt="" width="40" height="40">
          @endauth

          @guest
            <a href="/login" class="nav-links">Login</a>
            <a href="/register" class="nav-links">Register</a>
          @endguest
        </div>
      </div>
    </nav>

    {{ $slot }}

    @auth
      <div class="site-footer">
        Logged in as {{ Auth::user()->username }}
        <form method="POST" action="/logout">
          @csrf
          <button class="responsive-button" type="submit">Logout</button>
        </form>
      </div>
    @endauth
  </body>
</html>