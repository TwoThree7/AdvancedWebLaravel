<x-layout title="Profile">
<style>
    .profile-layout, .stat-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
    .profile-layout { max-width: 1120px; margin: 0 auto; }
    .profile-layout .my-tile-no-rot { width: 100%; max-width: none; margin: 0; }
    .profile-layout [hidden] { display: none !important; }
    #stats-tile { grid-column: 1 / -1; }
    .ring-tile { display: flex; flex-direction: column; align-items: center; justify-content: center; }
    #ring-chart { position: relative; width: 220px; height: 220px; }
    .ring-center-label { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none; }
    .ring-center-title { font-size: 11px; font-weight: 700; color: #8e8e93; }
    .ring-center-value { font-size: 36px; font-weight: 700; color: #1c1c1e; }
    @media (max-width: 820px) { .profile-layout, .stat-grid { grid-template-columns: 1fr; } }
</style>

<div class="profile-layout">
    <section class="my-tile-no-rot" id="profile-tile">
        <img class="avatar-current" src="{{ asset('Avatars/avatar-'.(int) $player->avatar.'.svg') }}" alt="Profile photo" width="96" height="96">
        <h1 class="tile-title">Welcome, {{ $player->username }}</h1>
        <p class="tile-subtitle">Player ID: {{ $player->id }}, win rate: {{ $winRate }}%</p>

        @if (session('message'))
            <p class="tile-subtitle">{{ session('message') }}</p>
        @endif
        @foreach ($errors->all() as $error)
            <p class="tile-subtitle">{{ $error }}</p>
        @endforeach

        <form method="post" action="/profile">
            @csrf
            @method('PATCH')
            <fieldset class="avatar-picker" id="avatar-picker" hidden>
                <legend class="my-label">Choose an avatar</legend>
                @for ($i = 1; $i <= 20; $i++)
                    <label>
                        <input class="edit-field" type="radio" name="avatar" value="{{ $i }}" @checked((int) $player->avatar === $i) disabled>
                        <img src="{{ asset("Avatars/avatar-$i.svg") }}" alt="Avatar {{ $i }}" width="48" height="48">
                    </label>
                @endfor
            </fieldset>

            <label class="my-label" for="username">Username</label>
            <input class="my-input edit-field" type="text" id="username" name="username" value="{{ $player->username }}" required disabled>

            <label class="my-label" for="email">Email</label>
            <input class="my-input edit-field" type="email" id="email" name="email" value="{{ $player->email }}" required disabled>

            <button class="my-badge-b" type="submit" id="save-btn" hidden>Save changes</button>
        </form>

        <button class="my-badge-b secondary" type="button" id="edit-btn">Edit profile</button>

        <form method="post" action="/profile" onsubmit="return confirm('Delete your account and its matches? This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button class="my-badge-b danger" type="submit">Delete account</button>
        </form>
    </section>

    <div class="stat-grid">
        <section class="my-tile-no-rot ring-tile">
            <div id="ring-chart">
                <svg id="rings-svg" viewBox="0 0 220 220" width="220" height="220"></svg>
                <div class="ring-center-label">
                    <span class="ring-center-title">AVG</span>
                    <span id="ring-center-value" class="ring-center-value"></span>
                </div>
            </div>
            <div id="stat-ring-key">
                <div class="stat-key-item"><span class="red-dot"></span><span>Avg</span></div>
                <div class="stat-key-item"><span class="green-dot"></span><span>Wins</span></div>
                <div class="stat-key-item"><span class="blue-dot"></span><span>Darts thrown</span></div>
            </div>
        </section>

        <section class="my-tile-no-rot">
            <span>Scoring profile</span>
            @foreach (['subTon' => ['Under 100', 'red'], 'tons' => ['100 to 179', 'green'], 'oneEighties' => ['180s', 'blue']] as $key => [$label, $colour])
                <div class="stat-bar-row">
                    <div class="stat-key-item flex justify-between">
                        <span>{{ $label }}</span>
                        <span>{{ $data['scoring'][$key]['player'] }}</span>
                    </div>
                    <div class="stat-bar-track {{ $colour }}-bar-tr">
                        <div class="stat-bar-fill {{ $colour }}-bar" data-bar="{{ $key }}"></div>
                    </div>
                </div>
            @endforeach
            <div>Total darts thrown: {{ $data['darts'] }}</div>
        </section>

        <section class="my-tile-no-rot" id="stats-tile">
            <div class="tile-title-sm">Recent matches</div>
            <table class="my-rounded-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Opponent</th>
                        <th>Format</th>
                        <th>Score</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody id="matches-body"></tbody>
            </table>
            <div class="pagination-bar">
            <button class="padg-btn" type="button" id="prev-page">Previous</button>
            <button class="padg-btn" type="button" id="next-page">Next</button>
            </div>
        </section>
    </div>
</div>

<script type="application/json" id="profile-data">@json($data)</script>
<script src="{{ asset('js/statRenderer.js') }}"></script>
</x-layout>
