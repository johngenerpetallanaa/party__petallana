<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
    <title>@yield('title', 'Shop') · Hooray! Party Supply</title>
</head>
<body class="flex min-h-screen flex-col font-sans antialiased">
@php
    $cartCount = array_sum(session('cart', []));
    $wishCount = count(session('wishlist', []));
@endphp

    {{-- Announcement strip --}}
    <div class="overflow-hidden border-b-2 border-ink bg-p1 text-onp1">
        <div class="marquee py-2 font-display text-sm font-bold uppercase tracking-wide">
            @for ($i = 0; $i < 2; $i++)
                <span class="px-5">🎈 Free delivery on orders ₱2,000+</span>
                <span class="px-5">🎉 New party drops every week</span>
                <span class="px-5">🎂 Birthday bundles on sale</span>
                <span class="px-5">✨ Same-day pickup in store</span>
                <span class="px-5">🎊 Bulk orders welcome</span>
            @endfor
        </div>
    </div>

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b-2 border-ink bg-canvas/90 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('shop.index') }}" class="wiggle mr-auto flex items-center gap-2">
                <span class="grid h-11 w-11 -rotate-6 place-items-center rounded-2xl border-2 border-ink bg-p3 text-2xl shadow-pop-sm">🎉</span>
                <span class="leading-none">
                    <span class="block font-display text-2xl font-extrabold tracking-tight">Hooray!</span>
                    <span class="block font-hand text-sm text-muted">party supply co.</span>
                </span>
            </a>

            <form action="{{ route('shop.index') }}" class="hidden lg:block">
                <label class="flex items-center gap-2 rounded-full border-2 border-ink bg-surface px-4 py-2 focus-within:shadow-pop-sm">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input name="search" value="{{ request('search') }}" placeholder="Balloons, banners…" class="w-44 bg-transparent text-sm font-medium outline-none placeholder:text-muted">
                </label>
            </form>

            <div class="hidden md:block">@include('partials.vibe-switcher')</div>

            <a href="{{ route('wishlist.index') }}" title="Party board" class="relative grid h-11 w-11 place-items-center rounded-full border-2 border-ink bg-surface hover:bg-p3/50">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/></svg>
                @if ($wishCount)
                    <span class="absolute -right-1.5 -top-1.5 grid h-5 min-w-5 place-items-center rounded-full border-2 border-ink bg-p2 px-1 text-[10px] font-bold text-onp3">{{ $wishCount }}</span>
                @endif
            </a>

            <a href="{{ route('cart.index') }}" title="Cart" class="btn-pop relative flex h-11 items-center gap-2 rounded-full border-2 border-ink bg-p1 px-4 font-bold text-onp1 shadow-pop-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.4 11h10.8L21 7H6.2"/><circle cx="9" cy="19.5" r="1.3"/><circle cx="17" cy="19.5" r="1.3"/></svg>
                <span class="text-sm">{{ $cartCount }}</span>
            </a>

            <a href="{{ route('dashboard') }}" class="hidden rounded-full px-3 py-2 text-sm font-bold text-muted hover:text-ink sm:block">Admin</a>
        </nav>
        <div class="flex justify-center border-t-2 border-ink/10 py-2 md:hidden">@include('partials.vibe-switcher')</div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-20 border-t-2 border-ink bg-ink text-canvas">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <p class="font-display text-4xl font-extrabold">Hooray!</p>
                <p class="mt-2 max-w-sm opacity-70">Balloons, banners, tableware and every little extra you need to turn any day into a celebration.</p>
                <p class="mt-4 font-hand text-2xl text-p1">let's make it a party 🎈</p>
            </div>
            <div class="space-y-2 text-sm">
                <p class="font-display text-lg font-bold">Shop</p>
                <a class="block opacity-70 hover:opacity-100" href="{{ route('shop.index') }}">All products</a>
                <a class="block opacity-70 hover:opacity-100" href="{{ route('shop.index', ['on_sale' => 1]) }}">On sale</a>
                <a class="block opacity-70 hover:opacity-100" href="{{ route('wishlist.index') }}">Party board</a>
                <a class="block opacity-70 hover:opacity-100" href="{{ route('cart.index') }}">Cart</a>
            </div>
            <div class="space-y-2 text-sm">
                <p class="font-display text-lg font-bold">Studio</p>
                <a class="block opacity-70 hover:opacity-100" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="block opacity-70 hover:opacity-100" href="{{ route('products.index') }}">Manage products</a>
                <a class="block opacity-70 hover:opacity-100" href="{{ route('products.create') }}">Add product</a>
                <p class="pt-2 opacity-50">© {{ date('Y') }} Hooray! Party Supply</p>
            </div>
        </div>
    </footer>

    @include('partials.toast')
    @stack('scripts')
</body>
</html>
