{{-- Floating notifications + confetti burst --}}
@php
    $toasts = [];
    if (session('success')) $toasts[] = ['ok', session('success')];
    if (session('error'))   $toasts[] = ['err', session('error')];
    if ($errors->any() && ! request()->routeIs('products.create', 'products.edit')) $toasts[] = ['err', $errors->first()];
@endphp

@if ($toasts)
    <div class="fixed bottom-5 left-5 right-5 z-50 flex flex-col gap-3 sm:left-auto sm:w-96">
        @foreach ($toasts as [$type, $message])
            <div class="toast pop-in flex items-start gap-3 rounded-2xl border-2 border-ink bg-surface p-4 shadow-pop">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border-2 border-ink text-sm font-bold
                    {{ $type === 'ok' ? 'bg-p3 text-onp3' : 'bg-p1 text-onp1' }}">{{ $type === 'ok' ? '✓' : '!' }}</span>
                <p class="flex-1 pt-1 text-sm font-semibold">{{ $message }}</p>
                <button onclick="this.parentElement.remove()" class="pt-1 text-muted hover:text-ink" aria-label="Dismiss">✕</button>
            </div>
        @endforeach
    </div>
    <script>
        setTimeout(() => document.querySelectorAll('.toast').forEach(t => {
            t.style.transition = 'opacity .4s, transform .4s';
            t.style.opacity = 0; t.style.transform = 'translateY(12px)';
            setTimeout(() => t.remove(), 400);
        }), 4500);
    </script>
@endif

@if (session('confetti'))
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
    <script>
        window.addEventListener('load', () => {
            if (!window.confetti || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const s = getComputedStyle(document.documentElement);
            const colors = ['--p1', '--p2', '--p3'].map(v => 'rgb(' + s.getPropertyValue(v).trim().split(' ').join(',') + ')');
            confetti({ particleCount: 120, spread: 80, origin: { y: 0.7 }, colors });
        });
    </script>
@endif
