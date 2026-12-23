<x-layout title="Darts">
<link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">

<div id="game-page" class="mx-auto my-10 grid max-w-5xl items-start gap-6 md:grid-cols-2"
     data-token="{{ csrf_token() }}" data-user-id="{{ auth()->id() }}" data-user-name="{{ auth()->user()->username }}">
    <section class="rounded-3xl bg-white px-8 py-10 text-center shadow-lg">
        <h1 class="text-3xl font-semibold tracking-tight">Start a match</h1>
        <p class="mt-3 mb-6 text-neutral-500">Pick your opponent and a format.</p>

        <form id="setup-form">
            <label class="mb-1.5 ml-1 block text-left text-sm text-neutral-500" for="opponent">Opponent</label>
            <select id="opponent" class="mb-5 w-full rounded-full border border-neutral-300 px-4 py-3 my-responsive-input" required>
                @foreach ($players as $player)
                    <option value="{{ $player->id }}">{{ $player->username }}</option>
                @endforeach
            </select>

            <label class="mb-1.5 ml-1 block text-left text-sm text-neutral-500" for="leg-number">First to x legs</label>
            <input type="number" id="leg-number" min="1" max="21" value="3" required class="mb-5 w-full rounded-full border border-neutral-300 px-4 py-3 my-responsive-input">

            <label class="mb-1.5 ml-1 block text-left text-sm text-neutral-500" for="mode-select">Leg format</label>
            <select id="mode-select" class="mb-5 w-full rounded-full border border-neutral-300 px-4 py-3 my-responsive-input">
                <option value="501">501</option>
                <option value="301">301</option>
            </select>
            <button class="w-full cursor-pointer rounded-full bg-blue-600 px-6 py-3 text-white hover:bg-blue-500 my-responsive-input" type="submit">Generate</button>
        </form>
    </section>
    <section class="rounded-3xl bg-white px-8 py-10 text-center shadow-lg" id="player-card">
        <p id="no-fixtures" class="text-neutral-500">No fixtures yet.</p>
    </section>
</div>

<dialog id="game-modal" class="m-auto w-[min(440px,calc(100%-32px))] rounded-[2rem] border border-white/70 bg-white/85 p-5 text-center text-neutral-900 shadow-[0_30px_80px_rgba(0,0,0,0.25),inset_0_1px_1px_white] backdrop-blur-2xl backdrop-saturate-150 backdrop:bg-black/30 backdrop:backdrop-blur-md" aria-labelledby="game-modal-title">
    <div class="mb-5 grid grid-cols-[2.25rem_1fr_2.25rem] items-center">
        <button class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-neutral-500/10 text-lg text-neutral-500 transition hover:bg-neutral-500/20 active:scale-95" type="button" id="cancel-game" aria-label="Close"><i class="uil uil-times"></i></button>
        <h2 class="text-xl font-semibold tracking-tight" id="game-modal-title"></h2>
    </div>

    <div class="mb-3 grid grid-cols-2 gap-3">
        @foreach (['Home', 'Away'] as $i => $side)
            <div id="gm-player-{{ $i }}" class="min-w-0 rounded-3xl border border-neutral-200 bg-gradient-to-b from-white to-neutral-50 px-3 py-4 shadow-sm transition">
                <img class="gm-avatar mx-auto mb-2 h-16 w-16 rounded-full bg-white shadow-md ring-4 ring-white" src="{{ asset('Avatars/avatar-1.svg') }}" alt="" width="64" height="64">
                <p class="gm-name truncate font-semibold"></p>
                <p class="text-xs text-neutral-400">{{ $side }} player</p>
                <p class="gm-remaining my-1 text-6xl font-semibold tabular-nums tracking-tighter"></p>
                <p class="gm-legs mx-auto mb-3 w-fit rounded-full bg-neutral-500/10 px-3 py-0.5 text-xs font-medium"></p>
                <div class="flex justify-center gap-3 text-xs text-neutral-500">
                    <p>Avg <span class="gm-avg font-semibold text-neutral-800">0.00</span></p>
                    <p>Previous <span class="gm-prev font-semibold text-neutral-800">-</span></p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mb-3 h-28 overflow-y-auto rounded-3xl bg-neutral-500/[0.07] px-4 py-2 shadow-inner">
        <p id="visits-empty" class="py-9 text-sm text-neutral-400">No darts to record</p>
        <ul class="divide-y divide-neutral-200 text-sm" id="visits-list"></ul>
    </div>

    <form id="visit-form" class="mb-3 flex items-center gap-2">
        <input class="h-14 min-w-0 flex-1 rounded-full border border-transparent bg-neutral-500/10 px-4 text-center text-2xl font-semibold outline-none transition [appearance:textfield] placeholder:font-normal placeholder:text-neutral-400 focus:border-[var(--blue)] focus:bg-white [&::-webkit-inner-spin-button]:appearance-none" type="number" id="gm-visit" min="0" max="180" placeholder="Visit score" aria-label="Visit score" required>
        <button class="h-14 w-14 shrink-0 cursor-pointer rounded-full bg-[var(--blue)] text-2xl text-white shadow-[0_6px_16px_rgba(0,122,255,0.35),inset_0_1px_1px_rgba(255,255,255,0.5)] transition hover:brightness-105 active:scale-95" type="submit" aria-label="Enter score"><i class="uil uil-arrow-right"></i></button>
    </form>

    <p class="mb-2.5 hidden text-sm text-[var(--red)]" id="gm-error"></p>
    <button class="mb-2 hidden w-full cursor-pointer rounded-full bg-[var(--blue)] px-6 py-3 font-semibold text-white transition active:scale-[0.98]" type="button" id="save-game-result">Save result</button>
    <button class="w-full cursor-pointer rounded-full px-6 py-2.5 font-medium text-[var(--blue)] transition hover:bg-neutral-500/10 disabled:cursor-default disabled:text-neutral-400 disabled:hover:bg-transparent" type="button" id="undo-visit">Undo</button>
</dialog>

<script src="{{ asset('js/gameScript.js') }}"></script>
</x-layout>