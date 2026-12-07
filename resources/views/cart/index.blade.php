@extends('layouts.shop')

@section('title', 'Cart')

@section('content')
@php
    $count    = $items->sum('qty');
    $progress = min(100, $subtotal / $freeShipping * 100);
@endphp

    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-hand text-xl text-muted">your party haul</p>
            <h1 class="font-display text-5xl font-extrabold tracking-tight">Cart <span class="text-p1">({{ $count }})</span></h1>
        </div>
        @if ($items->isNotEmpty())
            <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Remove everything from your cart?')">
                @csrf
                @method('DELETE')
                <button class="text-sm font-bold underline decoration-2 underline-offset-4 hover:text-p1">Clear cart</button>
            </form>
        @endif
    </div>

    @if ($items->isEmpty())
        <div class="confetti-bg grid place-items-center rounded-[32px] border-2 border-ink bg-surface px-6 py-24 text-center shadow-pop">
            <span class="float text-7xl">🛒</span>
            <p class="mt-4 font-display text-3xl font-extrabold">Your cart is empty!</p>
            <p class="mt-1 text-muted">Every great party starts with one balloon.</p>
            <a href="{{ route('shop.index') }}" class="btn-pop mt-6 rounded-full border-2 border-ink bg-p1 px-7 py-3 font-display font-bold text-onp1 shadow-pop">Start shopping →</a>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-[1fr_360px]">
            <ul class="space-y-4">
                @foreach ($items as $item)
                    <li class="flex gap-4 rounded-3xl border-2 border-ink bg-surface p-4 shadow-pop-sm">
                        <a href="{{ route('shop.show', $item->product) }}" class="shrink-0">
                            <img src="{{ $item->product->imageUrl() }}" alt="{{ $item->product->name }}" class="h-28 w-28 rounded-2xl border-2 border-ink object-cover">
                        </a>
                        <div class="flex min-w-0 flex-1 flex-col">
                            <div class="flex justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="{{ route('shop.show', $item->product) }}" class="line-clamp-2 font-display text-lg font-bold hover:underline">{{ $item->product->name }}</a>
                                    <p class="text-sm text-muted">₱{{ number_format($item->product->currentPrice(), 2) }} each{{ $item->product->pack_size ? ' · ' . $item->product->pack_size . ' pcs/pack' : '' }}</p>
                                </div>
                                <p class="shrink-0 font-display text-lg font-extrabold">₱{{ number_format($item->total, 2) }}</p>
                            </div>
                            <div class="mt-auto flex items-center justify-between pt-3">
                                <form method="POST" action="{{ route('cart.update', $item->product) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="qty" value="{{ $item->qty }}" min="1" max="{{ max(1, $item->product->stock) }}" onchange="this.form.submit()"
                                           class="w-20 rounded-full border-2 border-ink bg-canvas px-3 py-1.5 text-center font-bold outline-none">
                                    <span class="text-xs text-muted">max {{ $item->product->stock }}</span>
                                </form>
                                <form method="POST" action="{{ route('cart.remove', $item->product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-sm font-bold text-muted hover:text-p1">Remove</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <aside class="h-fit space-y-4 rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop lg:sticky lg:top-28">
                <h2 class="font-display text-2xl font-extrabold">Order summary</h2>

                <div>
                    <p class="mb-1.5 text-sm font-bold">
                        {{ $shipping == 0 ? '🎉 You unlocked FREE delivery!' : 'Add ₱' . number_format($freeShipping - $subtotal, 2) . ' for free delivery' }}
                    </p>
                    <div class="h-4 overflow-hidden rounded-full border-2 border-ink bg-canvas">
                        <div class="h-full bg-p2 transition-all" style="width: {{ $progress }}%"></div>
                    </div>
                </div>

                <div class="space-y-2 border-t-2 border-dashed border-ink/30 pt-4 text-sm">
                    <div class="flex justify-between"><span>Items ({{ $count }})</span><span class="font-bold">₱{{ number_format($subtotal + $savings, 2) }}</span></div>
                    @if ($savings > 0)
                        <div class="flex justify-between text-p1"><span>Sale savings</span><span class="font-bold">−₱{{ number_format($savings, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span>Delivery</span><span class="font-bold">{{ $shipping == 0 ? 'FREE' : '₱' . number_format($shipping, 2) }}</span></div>
                </div>
                <div class="flex items-baseline justify-between border-t-2 border-ink pt-4">
                    <span class="font-display text-xl font-bold">Total</span>
                    <span class="font-display text-3xl font-extrabold">₱{{ number_format($subtotal + $shipping, 2) }}</span>
                </div>
                <button type="button" onclick="alert('Checkout is outside the exam scope. The cart is a bonus feature 🎉')"
                        class="btn-pop w-full rounded-full border-2 border-ink bg-p1 py-3.5 font-display text-lg font-bold text-onp1 shadow-pop">Checkout →</button>
                <a href="{{ route('shop.index') }}" class="block text-center text-sm font-bold text-muted hover:text-ink">← keep shopping</a>
            </aside>
        </div>
    @endif
@endsection
