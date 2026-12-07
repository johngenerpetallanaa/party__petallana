@extends('layouts.admin')

@section('title', 'Add product')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('products.index') }}" class="text-sm font-bold text-muted hover:text-ink">← Products</a>
            <h1 class="font-display text-5xl font-extrabold tracking-tight">Add New Product</h1>
        </div>

        {{-- Upload counter toward the 100-product goal --}}
        <div class="w-full rounded-2xl border-2 border-ink bg-surface p-3 shadow-pop-sm sm:w-72">
            <div class="mb-1.5 flex justify-between text-sm font-bold">
                <span>🎯 Uploaded so far</span><span>{{ $uploaded }} / 100</span>
            </div>
            <div class="h-3 overflow-hidden rounded-full border-2 border-ink bg-canvas">
                <div class="h-full bg-p1" style="width: {{ min(100, $uploaded) }}%"></div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

        @include('products._form', ['template' => $template])

        <div class="sticky bottom-0 z-10 mt-6 flex flex-wrap items-center gap-3 border-t-2 border-ink bg-canvas/95 py-4 backdrop-blur">
            <button type="submit" name="add_another" value="1"
                    class="btn-pop rounded-full border-2 border-ink bg-p1 px-6 py-3 font-display font-bold text-onp1 shadow-pop">
                Save & add another
            </button>
            <button type="submit" class="btn-pop rounded-full border-2 border-ink bg-surface px-6 py-3 font-display font-bold shadow-pop">
                Save & view
            </button>
            <a href="{{ route('products.index') }}" class="ml-auto font-bold text-muted hover:text-ink">Cancel</a>
        </div>
    </form>
@endsection
