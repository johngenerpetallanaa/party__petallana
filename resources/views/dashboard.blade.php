@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $progress = min(100, round($stats['withImages'] / $goal * 100));
    $maxCat   = max(1, $categories->max('products_count'));
@endphp

    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-hand text-xl text-muted">{{ now()->format('l, F j') }}</p>
            <h1 class="font-display text-5xl font-extrabold tracking-tight">
                Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}! 👋
            </h1>
        </div>
        <a href="{{ route('products.create') }}" class="btn-pop rounded-full border-2 border-ink bg-p1 px-6 py-3 font-display font-bold text-onp1 shadow-pop">+ Add product</a>
    </div>

    {{-- 100-product goal --}}
    <section class="confetti-bg mb-6 rounded-[28px] border-2 border-ink bg-p3 p-6 text-onp3 shadow-pop">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-display font-bold">🎯 Exam goal: products with photos</p>
                <p class="font-display text-6xl font-extrabold">{{ $stats['withImages'] }}<span class="text-3xl opacity-60"> / {{ $goal }}</span></p>
            </div>
            <span class="rounded-full border-2 border-ink bg-surface px-4 py-1.5 font-display font-bold text-ink shadow-pop-sm">
                {{ $progress >= 100 ? '🏆 Goal reached!' : ($goal - $stats['withImages']) . ' more to go' }}
            </span>
        </div>
        <div class="mt-4 h-6 overflow-hidden rounded-full border-2 border-ink bg-surface">
            <div class="h-full rounded-full bg-p1 transition-all duration-700" style="width: {{ $progress }}%"></div>
        </div>
    </section>

    {{-- Stat tiles --}}
    <section class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-3">
        @foreach ([
            ['🎁', 'Products',        number_format($stats['products'])],
            ['🏷️', 'Categories',      $stats['categories']],
            ['📦', 'Units in stock',  number_format($stats['units'])],
            ['💰', 'Inventory value', '₱' . number_format($stats['inventoryValue'], 0)],
            ['🔥', 'On sale',         $stats['onSale']],
            ['🚫', 'Sold out',        $stats['outOfStock']],
        ] as [$icon, $label, $value])
            <div class="rounded-3xl border-2 border-ink bg-surface p-5 shadow-pop-sm">
                <p class="text-sm font-bold text-muted">{{ $icon }} {{ $label }}</p>
                <p class="mt-1 font-display text-3xl font-extrabold">{{ $value }}</p>
            </div>
        @endforeach
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Products per category --}}
        <section class="rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop-sm">
            <h2 class="mb-4 font-display text-2xl font-extrabold">By category</h2>
            <div class="space-y-3">
                @forelse ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->id]) }}" class="group block">
                        <div class="mb-1 flex justify-between text-sm font-semibold">
                            <span class="group-hover:underline">{{ $category->name }}</span>
                            <span>{{ $category->products_count }}</span>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full border-2 border-ink bg-canvas">
                            <div class="h-full {{ ['bg-p1', 'bg-p2', 'bg-p3'][$loop->index % 3] }}" style="width: {{ $category->products_count / $maxCat * 100 }}%"></div>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-muted">No categories yet: run <code>php artisan db:seed</code>.</p>
                @endforelse
            </div>
        </section>

        {{-- Occasion coverage --}}
        <section class="rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop-sm">
            <h2 class="mb-4 font-display text-2xl font-extrabold">By occasion</h2>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-5 lg:grid-cols-3 xl:grid-cols-5">
                @foreach ($occasions as $name => $occasion)
                    <div class="rounded-2xl border-2 border-ink/15 p-3 text-center {{ $occasion['count'] == 0 ? 'opacity-50' : '' }}">
                        <p class="text-2xl">{{ $occasion['emoji'] }}</p>
                        <p class="font-display text-xl font-extrabold">{{ $occasion['count'] }}</p>
                        <p class="truncate text-[11px] font-semibold text-muted">{{ $name }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Low stock --}}
        <section class="rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop-sm">
            <div class="mb-4 flex items-end justify-between">
                <h2 class="font-display text-2xl font-extrabold">Running low ⚠️</h2>
                <a href="{{ route('products.index', ['stock' => 'low']) }}" class="text-sm font-bold underline">see all</a>
            </div>
            <ul class="divide-y-2 divide-ink/10">
                @forelse ($lowStock as $product)
                    <li class="flex items-center gap-3 py-2.5">
                        <img src="{{ $product->imageUrl() }}" alt="" class="h-11 w-11 rounded-xl border-2 border-ink object-cover">
                        <a href="{{ route('products.edit', $product) }}" class="flex-1 truncate font-semibold hover:underline">{{ $product->name }}</a>
                        <span class="rounded-full border-2 border-ink px-2.5 py-0.5 text-xs font-bold {{ $product->stock == 0 ? 'bg-ink text-canvas' : 'bg-p3 text-onp3' }}">
                            {{ $product->stock == 0 ? 'sold out' : $product->stock . ' left' }}
                        </span>
                    </li>
                @empty
                    <li class="py-6 text-center font-semibold text-muted">Everything is well stocked 🎉</li>
                @endforelse
            </ul>
        </section>

        {{-- Recently added --}}
        <section class="rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop-sm">
            <div class="mb-4 flex items-end justify-between">
                <h2 class="font-display text-2xl font-extrabold">Just added ✨</h2>
                <a href="{{ route('products.index') }}" class="text-sm font-bold underline">all products</a>
            </div>
            <div class="grid grid-cols-3 gap-3">
                @forelse ($recent as $product)
                    <a href="{{ route('shop.show', $product) }}" class="group">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="aspect-square w-full rounded-2xl border-2 border-ink object-cover transition group-hover:-rotate-2">
                        <p class="mt-1 truncate text-xs font-bold">{{ $product->name }}</p>
                    </a>
                @empty
                    <p class="col-span-3 py-6 text-center font-semibold text-muted">No products yet. <a href="{{ route('products.create') }}" class="underline">Upload your first!</a></p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
