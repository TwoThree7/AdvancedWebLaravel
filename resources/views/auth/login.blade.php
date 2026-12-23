<x-layout title="Login">
<section class="my-tile-no-rot">
    <h1 class="tile-title">Login</h1>
    <p class="tile-subtitle">
        Log in to an existing account
    </p>

    <form method="POST" action="/login">
        @csrf
            {{-- <p style="color: red; margin-bottom:20px">qwerty</p> --}}
            @error('username')
    <p style="color: red">{{ $message }}</p>
@enderror
        <input type="text" class="my-input my-responsive-input" name="username" placeholder="Username" id="username-input">
        <input type="password" class="my-input my-responsive-input" name="password" placeholder="Password" id="password-input">
        <button type="submit" class="my-badge-b my-responsive-input" id="login">login</button>
    </form>
    <p class="subtle m-3 ">Do not have an account register here</p>
    <a class="my-badge-b my-responsive-input" href="/register">Register</a>
</section>
</x-layout>