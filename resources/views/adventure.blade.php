@extends('layout')

@section('title', 'Adventure')
@section('description', 'Adventure mode: minesweeper with no edges. Walk an endless land, read the numbers, find the shrines and step through gates to new places.')
@section('og_title', 'Adventure mode · '.config('app.name'))

@section('content')
    <section class="adventure" id="adventure"
             data-save-url="{{ route('adventure.scores.store') }}"
             data-guest="{{ auth()->guest() ? '1' : '' }}"
             data-login-url="{{ route('login') }}"
             data-leaderboard-url="{{ route('leaderboard', ['difficulty' => \App\Models\AdventureScore::TAB]) }}">
        <header class="place">
            <p class="place-level" id="adv-place-level">Place 1</p>
            <h1 id="adv-place" class="place-name">Somewhere</h1>
            <p id="adv-place-line" class="place-line"></p>
        </header>

        <div class="adv-hud">
            <div class="readout" title="Hearts: a mine costs one"><span class="label">Hearts</span><span id="adv-hearts" class="hearts">♥♥♥</span></div>
            <div class="readout" title="Gold from chests and shrines"><span class="label">Gold</span><span id="adv-gold">0</span></div>
            <div class="readout" title="Cells uncovered"><span class="label">Explored</span><span id="adv-explored">0</span></div>
            <div class="readout" title="Farthest distance from camp"><span class="label">Farthest</span><span id="adv-farthest">0</span></div>
            <div class="readout" title="Gold + explored + 5 × farthest"><span class="label">Score</span><span id="adv-score">0</span></div>
        </div>

        <p id="adv-compass" class="tip compass">
            <span id="adv-biome" class="biome">Quiet Meadows</span>
            <span aria-hidden="true">·</span>
            <span id="adv-arrow" class="arrow" aria-hidden="true">➤</span> <span id="adv-compass-text">Looking for shrines…</span>
        </p>

        <div class="toggles">
            <button type="button" id="adv-flag" class="toggle" aria-pressed="false" title="Clicks place flags instead of moving (F)">
                <span aria-hidden="true">⚑</span> Flag mode
            </button>
            <button type="button" id="adv-scout" class="toggle" title="Spend 40 gold to flag every mine within two cells (R)">
                <span aria-hidden="true">🔭</span> Scout <small>40g</small>
            </button>
            <button type="button" id="adv-bomb" class="toggle" aria-pressed="false" title="Throw a bomb up to 6 cells to safely set off mines in a 3×3 area, 30 gold (B)">
                <span aria-hidden="true">💣</span> Bomb <small>30g</small>
            </button>
            <button type="button" id="adv-center" class="toggle" title="Bring the view back to your adventurer (C)">
                <span aria-hidden="true">◎</span> Find me
            </button>
            <button type="button" id="music" class="toggle" aria-pressed="false" title="Background music (M)">
                <span aria-hidden="true">♪</span> Music
            </button>
            <button type="button" id="sound" class="toggle" aria-pressed="false" title="Sound effects">
                <span aria-hidden="true">🔔</span> Sound
            </button>
            <button type="button" id="adv-new" class="toggle" title="Start again in a new world (N)">
                <span aria-hidden="true">🗺</span> New world
            </button>
        </div>

        <div class="world-wrap">
            <canvas id="world" class="world" tabindex="0" role="application"
                    aria-label="Adventure map. Arrow keys or WASD walk, Q E Z X walk diagonally, Shift with a direction flags that cell."></canvas>
            <canvas id="adv-minimap" class="minimap" width="128" height="128" aria-hidden="true" title="Map: uncovered ground, shrines (gold), camp (green) and you (white)"></canvas>
            <div class="zoom-controls">
                <button type="button" id="adv-zoom-in" aria-label="Zoom in" title="Zoom in (+)">+</button>
                <button type="button" id="adv-zoom-out" aria-label="Zoom out" title="Zoom out (−)">−</button>
            </div>
            <p id="adv-toast" class="adv-toast" role="status" aria-live="polite" hidden></p>
            <div id="adv-intro" class="adv-intro" role="dialog" aria-labelledby="adv-intro-title" hidden>
                <h2 id="adv-intro-title">Welcome, adventurer</h2>
                <ul>
                    <li><strong>Tap a cell to walk there.</strong> Numbers tell you how many mines touch that cell.</li>
                    <li><strong>Long-press or right-click to flag</strong> a cell you think hides a mine. Each mine you step on costs a heart.</li>
                    <li><strong>Follow the compass to the shrines.</strong> Visit them all to open the gate to the next place.</li>
                    <li><strong>Drag to look around;</strong> pinch, scroll or use + and − to zoom.</li>
                </ul>
                <button type="button" id="adv-intro-ok" class="btn">Got it, let's go</button>
            </div>
            <div id="adv-over" class="adv-over" hidden>
                <h2>Journey over</h2>
                <p id="adv-over-text"></p>
                <p id="adv-over-saved" class="adv-saved"></p>
                <button type="button" id="adv-restart" class="btn">Set out into a new world</button>
            </div>
        </div>

        <p id="adv-status" class="stats" role="status" aria-live="polite"></p>

        <div class="help">
            <p>
                Every map is a place, and the land never ends. Walk onto a hidden cell to uncover it, and read the numbers to avoid mines: each one costs a heart.
                Each place has a few shrines (✦); visiting one restores a heart and pays well. Find them all and the place's gate (an arch) opens.
                Step through it to travel on to the next place, which has more shrines and more mines. Your hearts and gold come with you.
                Chests (◆) hold gold and hearts (♥) heal. The compass points to the nearest shrine, then to the gate.
                Mines grow denser the farther you roam, and thicker still in some lands, such as the Ashen Wastes.
                Short on nerve? Scout (40 gold) flags every mine within two cells of you, or throw a bomb (30 gold) up to six cells away to safely set off every mine in a 3×3 area and uncover the ground there.
            </p>
            <p>
                Click or tap to walk, even across the map along cells you have uncovered. Right-click or long-press to flag. Drag to look around; scroll, pinch or use the + and − buttons to zoom.
                Keys: arrows or WASD walk, Q E Z X diagonally, Shift with a direction flags, F flag mode, B bomb mode, R scout, C find me, + and − zoom, M music.
                Your journey is saved in this browser.
            </p>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/audio.js') }}?v={{ filemtime(public_path('js/audio.js')) }}" defer></script>
    <script src="{{ asset('js/adventure.js') }}?v={{ filemtime(public_path('js/adventure.js')) }}" defer></script>
@endpush
