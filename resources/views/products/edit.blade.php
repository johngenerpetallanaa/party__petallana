@extends('layouts.admin')

@section('title', 'Edit ' . $product->name)

@section('content')
    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-sm font-bold text-muted hover:text-ink">← Products</a>
        <h1 class="font-display text-5xl font-extrabold tracking-tight">Edit Product</h1>
        <p class="mt-1 font-semibold text-muted">{{ $product->name }} · last updated {{ $product->updated_at->diffForHumans() }}</p>
    </div>

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('products._form', ['product' => $product])

        <div class="sticky bottom-0 z-10 mt-6 flex flex-wrap items-center gap-3 border-t-2 border-ink bg-canvas/95 py-4 backdrop-blur">
            <button type="submit" class="btn-pop rounded-full border-2 border-ink bg-p1 px-6 py-3 font-display font-bold text-onp1 shadow-pop">Save changes</button>
            <a href="{{ route('shop.show', $product) }}" class="btn-pop rounded-full border-2 border-ink bg-surface px-6 py-3 font-display font-bold shadow-pop">View in store</a>
            <a href="{{ route('products.index') }}" class="ml-auto font-bold text-muted hover:text-ink">Cancel</a>
        </div>
    </form>
@endsection
