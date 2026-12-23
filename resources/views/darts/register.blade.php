<x-layout title="Register">
<section class="my-tile-no-rot">
    <h1 class="tile-title">Register</h1>
    <p class="tile-subtitle">Create an account to play others, track your stats and improve your skills.</p>

    <form method="post" action="/register">
        @csrf
        {{-- error handling  --}}
        @foreach ($errors->all() as $error)
            <div class="my-error-badge"> {{ $error }}</div>
        @endforeach

        <input class="my-input my-responsive-input" type="text" name="username" placeholder="Username">
        <input class="my-input my-responsive-input" type="password" name="password" placeholder="Password">
        <input class="my-input my-responsive-input" type="email" name="email" placeholder="Email">
        <input class="my-input my-responsive-input" type="text" name="darts-name" placeholder="Darts name">
        <button class="my-badge-b my-responsive-input" type="submit">Register</button>
    </form>
    <p class="subtle m-3">Already have an account login in here </p>
    <a class="my-badge-b" href="/login">Login</a>
</section>
</x-layout>