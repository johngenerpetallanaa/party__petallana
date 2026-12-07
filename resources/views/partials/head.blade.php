<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=DM+Sans:opsz,wght@9..40,400..700&family=Gochi+Hand&display=swap" rel="stylesheet">

{{-- Apply the saved "vibe" before the page paints, so there is no color flash --}}
<script>
    const VIBES = ['fiesta', 'gala', 'sweet', 'midnight'];
    try {
        const saved = localStorage.getItem('hooray-vibe');
        if (VIBES.includes(saved)) document.documentElement.dataset.vibe = saved;
    } catch (e) {}

    function setVibe(vibe) {
        document.documentElement.dataset.vibe = vibe;
        try { localStorage.setItem('hooray-vibe', vibe); } catch (e) {}
        document.querySelectorAll('[data-vibe-btn]').forEach(b =>
            b.setAttribute('aria-pressed', b.dataset.vibeBtn === vibe));
    }
</script>

<script src="https://cdn.tailwindcss.com"></script>
<script>
    // Every color is a CSS variable, so switching vibe = swapping variables.
    const c = (name) => `rgb(var(--${name}) / <alpha-value>)`;
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    canvas: c('canvas'),   // page background
                    surface: c('surface'), // cards
                    ink: c('ink'),         // text + outlines
                    muted: c('muted'),     // secondary text
                    p1: c('p1'),           // main pop color
                    p2: c('p2'),           // second pop color
                    p3: c('p3'),           // third pop color
                    onp1: c('onp1'),       // text on p1
                    onp3: c('onp3'),       // dark text on p2 / p3
                    good: c('good'),
                },
                fontFamily: {
                    display: ['"Bricolage Grotesque"', 'system-ui', 'sans-serif'],
                    sans:    ['"DM Sans"', 'system-ui', 'sans-serif'],
                    hand:    ['"Gochi Hand"', 'cursive'],
                },
                boxShadow: {
                    pop:    '4px 4px 0 0 rgb(var(--shadow))',
                    'pop-sm': '2px 2px 0 0 rgb(var(--shadow))',
                    'pop-lg': '7px 7px 0 0 rgb(var(--shadow))',
                },
            },
        },
    };
</script>

<style>
    /* ============ THE FOUR VIBES ============ */
    /* Fiesta: yellow, red, orange (default) */
    :root, [data-vibe="fiesta"] {
        --canvas: 255 248 231; --surface: 255 255 255; --ink: 26 18 8;   --muted: 112 96 80;
        --p1: 239 51 64;       --p2: 255 140 26;       --p3: 255 205 41;  --onp1: 255 255 255;
        --good: 22 150 90;     --shadow: 26 18 8;   --onp3: 26 18 8;
    }
    /* Gala: gold and white */
    [data-vibe="gala"] {
        --canvas: 252 250 243; --surface: 255 255 255; --ink: 43 36 22;   --muted: 128 116 92;
        --p1: 158 120 28;      --p2: 214 186 110;      --p3: 241 228 189; --onp1: 255 255 255;
        --good: 74 130 84;     --shadow: 158 120 28; --onp3: 43 36 22;
    }
    /* Sweet: soft pink and mint pastels */
    [data-vibe="sweet"] {
        --canvas: 255 244 248; --surface: 255 255 255; --ink: 74 44 62;   --muted: 140 110 128;
        --p1: 240 120 166;     --p2: 106 204 176;      --p3: 255 222 150; --onp1: 255 255 255;
        --good: 46 150 120;    --shadow: 74 44 62;  --onp3: 74 44 62;
    }
    /* Midnight: purple and black */
    [data-vibe="midnight"] {
        --canvas: 16 10 26;    --surface: 30 20 46;    --ink: 242 233 255; --muted: 170 154 196;
        --p1: 168 85 247;      --p2: 236 72 153;       --p3: 250 204 21;   --onp1: 255 255 255;
        --good: 74 222 128;    --shadow: 0 0 0;     --onp3: 16 10 26;
    }

    body { background: rgb(var(--canvas)); color: rgb(var(--ink)); transition: background .35s, color .35s; }

    /* confetti dots pattern for colorful panels */
    .confetti-bg {
        background-image:
            radial-gradient(rgb(var(--p1) / .55) 2.5px, transparent 3px),
            radial-gradient(rgb(var(--p2) / .55) 2.5px, transparent 3px),
            radial-gradient(rgb(var(--p3) / .8) 2.5px, transparent 3px);
        background-size: 46px 46px, 62px 62px, 38px 38px;
        background-position: 0 0, 20px 30px, 12px 8px;
    }

    /* wavy divider */
    .wave { height: 18px; background: radial-gradient(circle at 10px -6px, transparent 13px, rgb(var(--ink)) 13.5px, rgb(var(--ink)) 15px, transparent 15.5px) repeat-x; background-size: 20px 18px; }

    /* scrolling strip */
    .marquee { display: flex; width: max-content; animation: marquee 30s linear infinite; }
    .marquee:hover { animation-play-state: paused; }
    @keyframes marquee { to { transform: translateX(-50%); } }

    /* playful motion */
    .wiggle:hover { animation: wiggle .5s ease-in-out; }
    @keyframes wiggle { 25% { transform: rotate(-3deg); } 75% { transform: rotate(3deg); } }
    .float { animation: float 4s ease-in-out infinite; }
    @keyframes float { 50% { transform: translateY(-10px) rotate(4deg); } }
    .pop-in { opacity: 0; transform: scale(.94) translateY(10px); animation: popin .5s cubic-bezier(.3,1.5,.5,1) forwards; }
    @keyframes popin { to { opacity: 1; transform: none; } }

    /* "press" effect for chunky buttons */
    .btn-pop { transition: transform .12s, box-shadow .12s; }
    .btn-pop:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0 0 rgb(var(--shadow)); }
    .btn-pop:active { transform: translate(2px, 2px); box-shadow: 0 0 0 0 rgb(var(--shadow)); }

    [aria-pressed="true"] { outline: 3px solid rgb(var(--ink)); outline-offset: 2px; }

    @media (prefers-reduced-motion: reduce) {
        .marquee, .float, .pop-in, .wiggle:hover { animation: none; opacity: 1; transform: none; }
    }
</style>
