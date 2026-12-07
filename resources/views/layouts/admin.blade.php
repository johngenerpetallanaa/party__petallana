<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
    <title>@yield('title', 'Studio') · Hooray! Studio</title>
</head>
<body class="font-sans antialiased">
@php
    $links = [
        ['dashboard',        'Dashboard',   '📊', 'dashboard'],
        ['products.index',   'Products',    '🎁', ['products.index', 'products.edit']],
        ['products.create',  'Add product', '➕', 'products.create'],
        ['categories.index', 'Categories',  '🏷️', 'categories.*'],
    ];
@endphp

<div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
    {{-- Sidebar --}}
    <aside class="confetti-bg flex flex-col border-b-2 border-ink bg-surface lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:border-r-2">
        <a href="{{ route('shop.index') }}" class="hidden items-center gap-2 px-6 pb-6 pt-7 lg:flex">
            <span class="grid h-11 w-11 -rotate-6 place-items-center rounded-2xl border-2 border-ink bg-p3 text-2xl shadow-pop-sm">🎉</span>
            <span class="leading-none">
                <span class="block font-display text-2xl font-extrabold text-ink">Hooray!</span>
                <span class="block font-hand text-sm text-muted">studio</span>
            </span>
        </a>

        <nav class="flex flex-1 gap-2 overflow-x-auto px-3 py-3 lg:flex-col lg:px-4 lg:py-0">
            @foreach ($links as [$route, $label, $emoji, $pattern])
                @php $active = request()->routeIs(...(array) $pattern); @endphp
                <a href="{{ route($route) }}"
                   class="flex shrink-0 items-center gap-3 rounded-2xl border-2 px-4 py-2.5 font-display font-bold transition
                          {{ $active ? 'border-ink bg-p3 text-onp3 shadow-pop-sm' : 'border-transparent text-ink hover:border-ink hover:bg-canvas' }}">
                    <span>{{ $emoji }}</span> {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="hidden space-y-3 border-t-2 border-ink p-4 lg:block">
            @include('partials.vibe-switcher')
            <a href="{{ route('shop.index') }}" class="btn-pop block rounded-full border-2 border-ink bg-surface py-2 text-center text-sm font-bold text-ink shadow-pop-sm">View store ↗</a>
        </div>
    </aside>

    <main class="w-full max-w-6xl px-4 py-8 sm:px-8">
        @yield('content')
    </main>
</div>

@include('partials.toast')
@stack('scripts')
</body>
</html>
