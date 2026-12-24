@extends('layout')

@section('title', 'Play')

@section('content')
    <section class="game" id="game"
             data-difficulties='@json($difficulties)'
             data-day="{{ \App\Models\Score::today() }}"
             data-app="{{ config('app.name') }}"
             data-score-url="{{ route('scores.store') }}"
             data-authed="{{ auth()->check() ? '1' : '0' }}">
        <a class="adv-banner" href="{{ route('adventure') }}">
            <span class="adv-banner-art" aria-hidden="true"></span>
            <span class="adv-banner-text">
                <span class="adv-banner-kicker">New · Adventure mode</span>
                <strong>Minesweeper with no edges.</strong>
                <span>Walk an endless land, find the shrines and step through gates to new places.</span>
            </span>
            <span class="adv-banner-cta">Set out <span aria-hidden="true">→</span></span>
        </a>

        <div class="difficulty" role="group" aria-label="Difficulty">
            @foreach ($difficulties as $key => $d)
                <button type="button" data-difficulty="{{ $key }}" title="{{ $d['cols'] }}×{{ $d['rows'] }}, {{ $d['mines'] }} mines">{{ $d['label'] }}</button>
            @endforeach
            <button type="button" data-difficulty="custom" title="Choose your own board size; not ranked">Custom</button>
        </div>

        <form id="custom-form" class="custom" hidden>
            <label>Width <input type="number" name="cols" min="5" max="40" required></label>
            <label>Height <input type="number" name="rows" min="5" max="30" required></label>
            <label>Mines <input type="number" name="mines" min="1" required></label>
            <button type="submit" class="btn small">Apply</button>
        </form>

        <div class="hud">
            <div class="readout" title="Mines left"><span class="label">Mines</span><span id="mines-left">0</span></div>
            <button type="button" id="new-game" class="btn">New game</button>
            <div class="readout" title="Time"><span class="label">Time</span><span id="timer">0.0</span></div>
        </div>

        <div class="toggles">
            <button type="button" id="flag-mode" class="toggle" aria-pressed="false" title="Tap cells to flag them instead of revealing (F)">
                <span aria-hidden="true">⚑</span> Flag mode
            </button>
            <button type="button" id="hint" class="toggle" title="Show a safe move, at a cost of 10 seconds (H)">
                <span aria-hidden="true">💡</span> Hint <small>+10s</small>
            </button>
            <button type="button" id="pause" class="toggle" aria-pressed="false" title="Stop the clock and hide the board (P)">
                <span aria-hidden="true">⏸</span> Pause</button>
            <button type="button" id="logic" class="toggle" aria-pressed="false" title="Boards that can always be solved without guessing; not ranked (G)">
                <span aria-hidden="true">🧠</span> No guessing
            </button>
            <button type="button" id="music" class="toggle" aria-pressed="false" title="Background music (M)">
                <span aria-hidden="true">♪</span> Music
            </button>
            <button type="button" id="sound" class="toggle" aria-pressed="false" title="Sound effects">
                <span aria-hidden="true">🔔</span> Sound
            </button>
        </div>

        <p id="tip" class="tip" role="status" aria-live="polite" hidden></p>

        <div class="board-wrap">
            <div id="board" class="board" role="grid" aria-label="Minefield"></div>
        </div>

        <div id="result" class="result" role="status" aria-live="polite" hidden>
            <p id="result-text"></p>
            <p id="result-detail" class="detail" hidden></p>
            <p id="result-replay" hidden><button type="button" id="replay" class="btn small">Replay this board</button></p>
            <p id="result-share" hidden><button type="button" id="share" class="btn small">Share result</button></p>
            <p id="result-guest" hidden>
                Want your name on the leaderboard?
                <a class="btn small" href="{{ route('register') }}">Register</a>
                or <a href="{{ route('login') }}">log in</a> and this time is saved for you.
            </p>
        </div>

        <p id="stats" class="stats"></p>

        <details class="badges">
            <summary>Badges <span id="badges-count"></span></summary>
            <ul id="badges-list"></ul>
        </details>

        <p class="help">
            Click to reveal. Right-click or long-press to flag, or switch on flag mode. Click a number with all its flags placed to clear around it.
            Keys: arrows move, Space reveals, F flags, H gives a hint (adds 10 seconds), P pauses, G switches no-guessing boards, N starts a new game, M toggles music, 1–5 change difficulty.
            @guest No account needed to play. @endguest
        </p>
    </section>

    <section class="pitch" aria-labelledby="pitch-title">
        <h2 id="pitch-title">More than a board of mines</h2>

        <a class="pitch-hero" href="{{ route('adventure') }}">
            <img src="{{ asset('images/og-adventure.png') }}" alt="An adventurer with a lantern on a map of numbered cells, chests and a glowing shrine" width="1200" height="630" loading="lazy">
            <div>
                <p class="pitch-kicker">Adventure mode</p>
                <h3>An endless map, one step at a time</h3>
                <ul>
                    <li><strong>Explore without edges.</strong> Every step uncovers more land: meadows, forests, marshes, frozen steppe and ash.</li>
                    <li><strong>Find the shrines.</strong> Each place hides a few. Visit them all and its gate opens to the next place, with more shrines and more mines.</li>
                    <li><strong>Keep your hearts.</strong> A mine costs one. Gather gold from chests, scout ahead or throw a bomb when the numbers run out.</li>
                </ul>
                <span class="btn">Start an adventure</span>
                @if ($journeys > 0)
                    <p class="pitch-proof">{{ number_format($journeys) }} {{ Str::plural('journey', $journeys) }} on the leaderboard so far.</p>
                @endif
            </div>
        </a>

        <div class="pitch-grid">
            <div><span aria-hidden="true">📅</span><h3>Daily board</h3><p>The same mines for everyone each day. One try, one ranking.</p></div>
            <div><span aria-hidden="true">🧠</span><h3>No guessing</h3><p>Boards you can always solve by logic, never by luck.</p></div>
            <div><span aria-hidden="true">🏆</span><h3>Leaderboards &amp; badges</h3><p>Race the clock, chase the farthest journey, unlock 11 badges.</p></div>
            <div><span aria-hidden="true">♪</span><h3>Music &amp; sound</h3><p>A calm soundtrack and crisp effects, all made in your browser.</p></div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/audio.js') }}?v={{ filemtime(public_path('js/audio.js')) }}" defer></script>
    <script src="{{ asset('js/game.js') }}?v={{ filemtime(public_path('js/game.js')) }}" defer></script>
@endpush
