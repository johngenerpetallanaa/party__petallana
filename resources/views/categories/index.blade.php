@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="mb-6">
        <p class="font-hand text-xl text-muted">organize your aisles</p>
        <h1 class="font-display text-5xl font-extrabold tracking-tight">Categories</h1>
    </div>

    <form method="POST" action="{{ route('categories.store') }}" class="mb-6 flex gap-2">
        @csrf
        <input type="text" name="name" required placeholder="New category, e.g. Piñatas"
               class="flex-1 rounded-full border-2 border-ink bg-surface px-5 py-3 font-semibold outline-none focus:shadow-pop-sm">
        <button class="btn-pop rounded-full border-2 border-ink bg-p1 px-6 py-3 font-display font-bold text-onp1 shadow-pop-sm">+ Add</button>
    </form>

    <ul class="divide-y-2 divide-ink/10 rounded-3xl border-2 border-ink bg-surface shadow-pop">
        @forelse ($categories as $category)
            <li class="flex flex-wrap items-center gap-3 p-4">
                <form method="POST" action="{{ route('categories.update', $category) }}" class="flex flex-1 items-center gap-2">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $category->name }}"
                           class="min-w-0 flex-1 rounded-xl border-2 border-transparent bg-transparent px-3 py-2 font-display text-lg font-bold outline-none hover:border-ink/20 focus:border-ink focus:bg-canvas">
                    <button class="rounded-full border-2 border-ink px-3 py-1 text-xs font-bold hover:bg-p3 hover:text-onp3">Rename</button>
                </form>
                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="rounded-full bg-p3 px-3 py-1 text-xs font-bold text-onp3">
                    {{ $category->products_count }} {{ \Illuminate\Support\Str::plural('product', $category->products_count) }}
                </a>
                <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                    @csrf
                    @method('DELETE')
                    <button @disabled($category->products_count > 0)
                            title="{{ $category->products_count > 0 ? 'Move or delete its products first' : 'Delete' }}"
                            class="rounded-full border-2 border-ink px-3 py-1 text-xs font-bold text-p1 hover:bg-p1 hover:text-onp1 disabled:cursor-not-allowed disabled:opacity-30">Delete</button>
                </form>
            </li>
        @empty
            <li class="p-10 text-center font-semibold text-muted">No categories yet. Run <code>php artisan db:seed</code> or add one above.</li>
        @endforelse
    </ul>
@endsection
