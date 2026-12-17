{{-- resources/views/components/landing/kap-retro-game.blade.php --}}
{{-- Playable Retro Handheld Mini-Game ("KAP · SNAKE") launched when clicking the 3D Desk Console --}}
<style>
    body.kap-game-open { cursor: auto !important; }
    body.kap-game-open .cursor,
    body.kap-game-open .cursor-ring { opacity: 0 !important; pointer-events: none !important; }

    .kap-gb-backdrop {
        position: fixed;
        inset: 0;
        z-index: 100020;
        background: rgba(14, 16, 30, 0.72);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.24s ease;
    }
    .kap-gb-backdrop.open {
        opacity: 1;
        pointer-events: all;
    }

    .kap-gb-shell {
        position: relative;
        width: 332px;
        max-width: 100%;
        background: linear-gradient(155deg, #FAF5EA 0%, #EFE7D6 62%, #E3D9C4 100%);
        border-radius: 22px 22px 46px 22px;
        padding: 20px 22px 24px;
        box-shadow:
            0 28px 70px rgba(8, 10, 24, 0.55),
            inset 0 2px 2px rgba(255, 255, 255, 0.9),
            inset 0 -5px 10px rgba(120, 102, 74, 0.22);
        border: 1.5px solid rgba(255, 255, 255, 0.75);
        transform: translateY(20px) scale(0.93);
        transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        user-select: none;
        font-family: 'DM Sans', sans-serif;
    }
    .kap-gb-backdrop.open .kap-gb-shell {
        transform: translateY(0) scale(1);
    }

    .kap-gb-close {
        position: absolute;
        top: -12px;
        right: -12px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 2px solid #FFFFFF;
        background: #1C1829;
        color: #FFFFFF;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.28);
        transition: transform 0.16s ease, background 0.16s ease;
    }
    .kap-gb-close:hover { background: #2E67C8; transform: scale(1.08); }

    /* Dark LCD Bezel */
    .kap-gb-bezel {
        background: #1D1E26;
        border-radius: 12px 12px 26px 12px;
        padding: 14px 16px 12px;
        box-shadow: inset 0 3px 8px rgba(0, 0, 0, 0.55);
        position: relative;
    }
    .kap-gb-bezel-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.1px;
        color: rgba(255, 255, 255, 0.55);
        text-transform: uppercase;
    }
    .kap-gb-led-wrap {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .kap-gb-led {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #FF4D5E;
        box-shadow: 0 0 8px #FF4D5E;
    }

    /* Authentic 4-Shade Green Dot-Matrix LCD Screen */
    .kap-gb-lcd-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 6 / 5;
        background: #9BBC0F;
        border-radius: 5px;
        overflow: hidden;
        box-shadow: inset 0 3px 10px rgba(15, 56, 15, 0.38);
        border: 2px solid #0F141A;
    }
    .kap-gb-lcd-wrap::after {
        content: '';
        position: absolute;
        inset: 0;
        pointer-events: none;
        background-image:
            linear-gradient(rgba(15, 56, 15, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(15, 56, 15, 0.06) 1px, transparent 1px);
        background-size: 4px 4px;
    }
    #kapSnakeCanvas {
        width: 100%;
        height: 100%;
        display: block;
        image-rendering: pixelated;
    }

    /* Controls Deck */
    .kap-gb-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 22px;
        padding: 0 4px;
    }

    /* Tactile D-Pad */
    .kap-gb-dpad {
        position: relative;
        width: 96px;
        height: 96px;
        flex-shrink: 0;
    }
    .kap-gb-dpad button {
        position: absolute;
        background: #23242C;
        border: none;
        color: rgba(255, 255, 255, 0.35);
        font-size: 11px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 3px 0 #111218;
        transition: transform 0.07s ease, background 0.07s ease;
        -webkit-tap-highlight-color: transparent;
    }
    .kap-gb-dpad button:active,
    .kap-gb-dpad button.pressed {
        background: #14151B;
        transform: translateY(2px);
        box-shadow: 0 1px 0 #0B0C10;
    }
    .kap-d-up    { top: 0;    left: 31px; width: 34px; height: 34px; border-radius: 6px 6px 0 0; }
    .kap-d-down  { bottom: 0; left: 31px; width: 34px; height: 34px; border-radius: 0 0 6px 6px; }
    .kap-d-left  { top: 31px; left: 0;    width: 34px; height: 34px; border-radius: 6px 0 0 6px; }
    .kap-d-right { top: 31px; right: 0;   width: 34px; height: 34px; border-radius: 0 6px 6px 0; }
    .kap-d-center {
        position: absolute;
        top: 31px;
        left: 31px;
        width: 34px;
        height: 34px;
        background: #23242C;
        pointer-events: none;
    }
    .kap-d-center::after {
        content: '';
        position: absolute;
        top: 8px; left: 8px;
        width: 18px; height: 18px;
        border-radius: 50%;
        background: radial-gradient(circle, #17181E 30%, #2C2D38 100%);
    }

    /* Tilted B (Yellow) & A (Red) Buttons matching 3D Console */
    .kap-gb-ab {
        display: flex;
        align-items: center;
        gap: 14px;
        background: rgba(160, 146, 120, 0.22);
        padding: 10px 14px;
        border-radius: 999px;
        transform: rotate(-20deg);
        box-shadow: inset 0 2px 5px rgba(80, 68, 48, 0.16);
    }
    .kap-gb-btn-round {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: none;
        font-family: 'Syne', sans-serif;
        font-size: 13px;
        font-weight: 800;
        color: rgba(255, 255, 255, 0.92);
        cursor: pointer;
        box-shadow: 0 4px 0 rgba(0, 0, 0, 0.28), inset 0 2px 3px rgba(255, 255, 255, 0.35);
        transition: transform 0.07s ease, box-shadow 0.07s ease;
        -webkit-tap-highlight-color: transparent;
    }
    .kap-gb-btn-round:active {
        transform: translateY(3px);
        box-shadow: 0 1px 0 rgba(0, 0, 0, 0.28);
    }
    .kap-gb-btn-b { background: linear-gradient(145deg, #F8CA3B, #E0A81E); color: #3D2B04; }
    .kap-gb-btn-a { background: linear-gradient(145deg, #F25749, #D63729); }

    /* Select / Start pills + Signature Purple KAP STUDIO Badge */
    .kap-gb-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 22px;
        gap: 10px;
    }
    .kap-gb-pills {
        display: flex;
        gap: 10px;
    }
    .kap-gb-pill-btn {
        border: none;
        background: #C7BFA9;
        color: #4A4438;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 0.8px;
        padding: 5px 10px;
        border-radius: 999px;
        cursor: pointer;
        box-shadow: inset 0 1px 2px rgba(255,255,255,0.6), 0 2px 0 rgba(90,82,66,0.28);
        text-transform: uppercase;
    }
    .kap-gb-pill-btn:active { transform: translateY(1px); }
    .kap-gb-brand {
        background: #7E62E8;
        color: #FFFFFF;
        font-family: 'Syne', sans-serif;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.7px;
        padding: 5px 12px;
        border-radius: 999px;
    }
    .kap-gb-hint {
        margin-top: 12px;
        text-align: center;
        font-size: 10.5px;
        color: #7D7462;
    }
</style>

<div class="kap-gb-backdrop" id="kapRetroBackdrop" role="dialog" aria-modal="true" aria-label="KAP Play Retro Mini Game">
    <div class="kap-gb-shell" onclick="event.stopPropagation()">
        <button type="button" class="kap-gb-close" id="kapGbCloseBtn" aria-label="Close game">✕</button>

        <div class="kap-gb-bezel">
            <div class="kap-gb-bezel-top">
                <span class="kap-gb-led-wrap"><span class="kap-gb-led"></span> POWER</span>
                <span>KAP · PLAY DOT MATRIX</span>
            </div>
            <div class="kap-gb-lcd-wrap">
                <canvas id="kapSnakeCanvas" width="240" height="200"></canvas>
            </div>
        </div>

        <div class="kap-gb-controls">
            <div class="kap-gb-dpad" aria-label="Directional Pad">
                <button type="button" class="kap-d-up"    data-dir="up"    aria-label="Up">▲</button>
                <button type="button" class="kap-d-down"  data-dir="down"  aria-label="Down">▼</button>
                <button type="button" class="kap-d-left"  data-dir="left"  aria-label="Left">◀</button>
                <button type="button" class="kap-d-right" data-dir="right" aria-label="Right">▶</button>
                <div class="kap-d-center"></div>
            </div>

            <div class="kap-gb-ab">
                <button type="button" class="kap-gb-btn-round kap-gb-btn-b" id="kapGbBtnB" title="Pause / Resume">B</button>
                <button type="button" class="kap-gb-btn-round kap-gb-btn-a" id="kapGbBtnA" title="Start / Restart">A</button>
            </div>
        </div>

        <div class="kap-gb-meta">
            <div class="kap-gb-pills">
                <button type="button" class="kap-gb-pill-btn" id="kapGbMuteBtn">SFX ON</button>
                <button type="button" class="kap-gb-pill-btn" id="kapGbStartBtn">START</button>
            </div>
            <span class="kap-gb-brand">KAP STUDIO</span>
        </div>
        <div class="kap-gb-hint">Arrow Keys / WASD or D-Pad · A / Space to Start · ESC to Close</div>
    </div>
</div>

<script>
(function () {
    const backdrop = document.getElementById('kapRetroBackdrop');
    const canvas   = document.getElementById('kapSnakeCanvas');
    if (!backdrop || !canvas) return;
    const ctx = canvas.getContext('2d');

    const COLS = 16, ROWS = 12, CELL = 15, TOP_HUD = 20;
    const COL_BG   = '#9BBC0F';
    const COL_MID  = '#8BAC0F';
    const COL_DARK = '#306230';
    const COL_INK  = '#0F380F';

    let snake = [], dir = { x: 1, y: 0 }, nextDir = { x: 1, y: 0 };
    let food = { x: 10, y: 6 };
    let score = 0, hiScore = 0;
    let state = 'title'; // 'title' | 'playing' | 'paused' | 'over'
    let loopTimer = null, sfxOn = true, audioCtx = null;

    try { hiScore = parseInt(localStorage.getItem('kap_snake_hi') || '0', 10) || 0; } catch (e) {}

    function beep(freq, dur = 0.06, type = 'square', vol = 0.05) {
        if (!sfxOn) return;
        try {
            if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = type;
            osc.frequency.setValueAtTime(freq, audioCtx.currentTime);
            gain.gain.setValueAtTime(vol, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + dur);
            osc.connect(gain); gain.connect(audioCtx.destination);
            osc.start(); osc.stop(audioCtx.currentTime + dur);
        } catch (e) {}
    }

    function spawnFood() {
        let tries = 0;
        do {
            food = { x: Math.floor(Math.random() * COLS), y: Math.floor(Math.random() * ROWS) };
            tries++;
        } while (tries < 200 && snake.some(s => s.x === food.x && s.y === food.y));
    }

    function startGame() {
        snake = [{ x: 6, y: 6 }, { x: 5, y: 6 }, { x: 4, y: 6 }];
        dir = { x: 1, y: 0 };
        nextDir = { x: 1, y: 0 };
        score = 0;
        state = 'playing';
        spawnFood();
        beep(523, 0.06); setTimeout(() => beep(659, 0.08), 65);
        scheduleTick();
        draw();
    }

    function scheduleTick() {
        clearTimeout(loopTimer);
        if (state !== 'playing') return;
        const speed = Math.max(78, 150 - Math.floor(score / 30) * 8);
        loopTimer = setTimeout(tick, speed);
    }

    function tick() {
        if (state !== 'playing') return;
        dir = nextDir;
        const head = { x: snake[0].x + dir.x, y: snake[0].y + dir.y };

        // Wall or self collision
        if (head.x < 0 || head.x >= COLS || head.y < 0 || head.y >= ROWS || snake.some(s => s.x === head.x && s.y === head.y)) {
            state = 'over';
            beep(280, 0.09); setTimeout(() => beep(180, 0.16), 90);
            draw();
            return;
        }

        snake.unshift(head);
        if (head.x === food.x && head.y === food.y) {
            score += 10;
            if (score > hiScore) {
                hiScore = score;
                try { localStorage.setItem('kap_snake_hi', String(hiScore)); } catch (e) {}
            }
            beep(880, 0.06);
            spawnFood();
        } else {
            snake.pop();
        }
        draw();
        scheduleTick();
    }

    function draw() {
        // LCD background
        ctx.fillStyle = COL_BG;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Top HUD bar
        ctx.fillStyle = COL_INK;
        ctx.fillRect(0, TOP_HUD - 2, canvas.width, 2);
        ctx.font = 'bold 11px ui-monospace, monospace';
        ctx.textBaseline = 'middle';
        ctx.textAlign = 'left';
        ctx.fillText('SCR:' + String(score).padStart(3, '0'), 6, 10);
        ctx.textAlign = 'right';
        ctx.fillText('HI:' + String(hiScore).padStart(3, '0'), canvas.width - 6, 10);

        if (state === 'title') {
            ctx.fillStyle = COL_INK;
            ctx.textAlign = 'center';
            ctx.font = 'bold 22px ui-monospace, monospace';
            ctx.fillText('KAP SNAKE', 120, 82);
            ctx.fillStyle = COL_DARK;
            ctx.font = 'bold 11px ui-monospace, monospace';
            ctx.fillText('RETRO STUDIO EDITION', 120, 104);
            ctx.fillStyle = COL_INK;
            ctx.fillRect(52, 126, 136, 24);
            ctx.fillStyle = COL_BG;
            ctx.font = 'bold 11px ui-monospace, monospace';
            ctx.fillText('PRESS A / SPACE', 120, 138);
            return;
        }

        // Subtle pixel grid
        ctx.fillStyle = COL_MID;
        for (let y = 0; y < ROWS; y++) {
            for (let x = 0; x < COLS; x++) {
                if ((x + y) % 2 === 0) {
                    ctx.fillRect(x * CELL + 6, TOP_HUD + y * CELL + 6, 2, 2);
                }
            }
        }

        // Draw Food (pixel diamond/apple)
        const fx = food.x * CELL, fy = TOP_HUD + food.y * CELL;
        ctx.fillStyle = COL_INK;
        ctx.fillRect(fx + 5, fy + 2, 5, 11);
        ctx.fillRect(fx + 2, fy + 5, 11, 5);
        ctx.fillStyle = COL_BG;
        ctx.fillRect(fx + 6, fy + 6, 3, 3);

        // Draw Snake
        snake.forEach((seg, idx) => {
            const sx = seg.x * CELL, sy = TOP_HUD + seg.y * CELL;
            ctx.fillStyle = idx === 0 ? COL_INK : COL_DARK;
            ctx.fillRect(sx + 1, sy + 1, CELL - 2, CELL - 2);
            if (idx === 0) {
                // Cute pixel eyes on snake head
                ctx.fillStyle = COL_BG;
                ctx.fillRect(sx + 4, sy + 4, 2, 2);
                ctx.fillRect(sx + 9, sy + 4, 2, 2);
            }
        });

        if (state === 'paused' || state === 'over') {
            ctx.fillStyle = 'rgba(155, 188, 15, 0.88)';
            ctx.fillRect(30, 68, 180, 74);
            ctx.strokeStyle = COL_INK; ctx.lineWidth = 2;
            ctx.strokeRect(30, 68, 180, 74);
            ctx.fillStyle = COL_INK;
            ctx.textAlign = 'center';
            ctx.font = 'bold 16px ui-monospace, monospace';
            ctx.fillText(state === 'paused' ? 'PAUSED' : 'GAME OVER', 120, 94);
            ctx.font = 'bold 10px ui-monospace, monospace';
            ctx.fillText(state === 'paused' ? 'PRESS B TO RESUME' : 'PRESS A TO RETRY', 120, 120);
        }
    }

    function setDirection(d) {
        if (state === 'title' || state === 'over') { startGame(); return; }
        if (state !== 'playing') return;
        const map = { up: { x: 0, y: -1 }, down: { x: 0, y: 1 }, left: { x: -1, y: 0 }, right: { x: 1, y: 0 } };
        const cand = map[d];
        if (!cand) return;
        if (cand.x !== -dir.x || cand.y !== -dir.y) {
            nextDir = cand;
            beep(360, 0.025, 'square', 0.02);
        }
    }

    function togglePause() {
        if (state === 'playing') { state = 'paused'; clearTimeout(loopTimer); beep(420, 0.05); draw(); }
        else if (state === 'paused') { state = 'playing'; beep(560, 0.05); scheduleTick(); draw(); }
    }

    window.openKapRetroGame = function () {
        backdrop.classList.add('open');
        document.body.classList.add('kap-game-open');
        if (window.lenis) window.lenis.stop();
        if (state !== 'playing') draw();
        beep(660, 0.05);
    };

    function closeKapRetroGame() {
        backdrop.classList.remove('open');
        document.body.classList.remove('kap-game-open');
        if (state === 'playing') { state = 'paused'; clearTimeout(loopTimer); }
        if (window.lenis) window.lenis.start();
    }

    backdrop.addEventListener('click', closeKapRetroGame);
    document.getElementById('kapGbCloseBtn')?.addEventListener('click', closeKapRetroGame);
    document.getElementById('kapGbBtnA')?.addEventListener('click', () => {
        if (state === 'title' || state === 'over') startGame();
        else if (state === 'paused') togglePause();
    });
    document.getElementById('kapGbBtnB')?.addEventListener('click', togglePause);
    document.getElementById('kapGbStartBtn')?.addEventListener('click', () => {
        if (state === 'title' || state === 'over') startGame();
        else togglePause();
    });
    document.getElementById('kapGbMuteBtn')?.addEventListener('click', function () {
        sfxOn = !sfxOn;
        this.textContent = sfxOn ? 'SFX ON' : 'SFX OFF';
    });

    backdrop.querySelectorAll('.kap-gb-dpad button').forEach(btn => {
        const go = (e) => { e.preventDefault(); setDirection(btn.getAttribute('data-dir')); };
        btn.addEventListener('mousedown', go);
        btn.addEventListener('touchstart', go, { passive: false });
    });

    window.addEventListener('keydown', (e) => {
        if (!backdrop.classList.contains('open')) return;
        const k = e.key.toLowerCase();
        if (k === 'escape') { e.preventDefault(); closeKapRetroGame(); return; }
        if (['arrowup', 'arrowdown', 'arrowleft', 'arrowright', ' '].includes(k)) e.preventDefault();
        if (k === 'arrowup'    || k === 'w') setDirection('up');
        else if (k === 'arrowdown'  || k === 's') setDirection('down');
        else if (k === 'arrowleft'  || k === 'a') setDirection('left');
        else if (k === 'arrowright' || k === 'd') setDirection('right');
        else if (k === ' ' || k === 'enter') {
            if (state === 'title' || state === 'over') startGame();
            else togglePause();
        } else if (k === 'p') togglePause();
    });
})();
</script>
