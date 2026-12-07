@extends('layouts.shop')

@section('title', 'Party board')

@section('content')
    <div class="mb-8">
        <p class="font-hand text-xl text-muted">things you're dreaming about</p>
        <h1 class="font-display text-5xl font-extrabold tracking-tight">My party board <span class="text-p1">♥</span></h1>
    </div>

    @if ($products->isEmpty())
        <div class="confetti-bg grid place-items-center rounded-[32px] border-2 border-ink bg-surface px-6 py-24 text-center shadow-pop">
            <span class="float text-7xl">💌</span>
            <p class="mt-4 font-display text-3xl font-extrabold">Nothing saved yet</p>
            <p class="mt-1 text-muted">Tap the ♡ on any product to start planning your party.</p>
            <a href="{{ route('shop.index') }}" class="btn-pop mt-6 rounded-full border-2 border-ink bg-p1 px-7 py-3 font-display font-bold text-onp1 shadow-pop">Browse products →</a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                @include('shop._card', ['product' => $product, 'delay' => $loop->index * 50])
            @endforeach
        </div>
    @endif
@endsection
