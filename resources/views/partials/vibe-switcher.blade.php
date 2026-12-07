{{-- Four color "vibes" for different kinds of parties --}}
@php
    $vibes = [
        'fiesta'   => ['Fiesta',   'linear-gradient(135deg,#ef3340 0 33%,#ff8c1a 33% 66%,#ffcd29 66%)'],
        'gala'     => ['Gala',     'linear-gradient(135deg,#9e781c 0 50%,#ffffff 50%)'],
        'sweet'    => ['Sweet',    'linear-gradient(135deg,#f078a6 0 50%,#6accb0 50%)'],
        'midnight' => ['Midnight', 'linear-gradient(135deg,#a855f7 0 50%,#100a1a 50%)'],
    ];
@endphp
<div class="flex items-center gap-1.5 rounded-full border-2 border-ink bg-surface px-2 py-1.5" role="group" aria-label="Party vibe">
    <span class="hidden xl:inline pl-1 pr-0.5 font-hand text-lg leading-none">vibe:</span>
    @foreach ($vibes as $key => [$label, $swatch])
        <button type="button" data-vibe-btn="{{ $key }}" onclick="setVibe('{{ $key }}')" title="{{ $label }}"
                class="h-6 w-6 rounded-full border-2 border-ink transition hover:scale-110" style="background: {{ $swatch }}">
            <span class="sr-only">{{ $label }}</span>
        </button>
    @endforeach
</div>
<script>
    (function () {
        const current = document.documentElement.dataset.vibe || 'fiesta';
        document.querySelectorAll('[data-vibe-btn]').forEach(b =>
            b.setAttribute('aria-pressed', b.dataset.vibeBtn === current));
    })();
</script>
