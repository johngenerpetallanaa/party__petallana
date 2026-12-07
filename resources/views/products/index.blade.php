@extends('layouts.admin')

@section('title', 'Products')

@section('content')
@php $field = 'rounded-full border-2 border-ink bg-surface px-4 py-2.5 text-sm font-semibold outline-none focus:shadow-pop-sm'; @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-hand text-xl text-muted">manage your shop</p>
            <h1 class="font-display text-5xl font-extrabold tracking-tight">Products <span class="text-p1">{{ $products->total() }}</span></h1>
        </div>
        <a href="{{ route('products.create') }}" class="btn-pop rounded-full border-2 border-ink bg-p1 px-6 py-3 font-display font-bold text-onp1 shadow-pop">+ Add product</a>
    </div>

    {{-- Search + filters --}}
    <form method="GET" class="mb-5 grid gap-2 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto_auto_auto]">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="🔎 Search name, color, description…" class="{{ $field }}">
        <select name="category" onchange="this.form.submit()" class="{{ $field }}">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="stock" onchange="this.form.submit()" class="{{ $field }}">
            <option value="">Any stock</option>
            <option value="low" @selected(request('stock') === 'low')>Low (1–5)</option>
            <option value="out" @selected(request('stock') === 'out')>Sold out</option>
        </select>
        <select name="sort" onchange="this.form.submit()" class="{{ $field }}">
            <option value="">Newest</option>
            <option value="name"      @selected(request('sort') === 'name')>Name A–Z</option>
            <option value="price_asc" @selected(request('sort') === 'price_asc')>Cheapest</option>
            <option value="stock"     @selected(request('sort') === 'stock')>Lowest stock</option>
        </select>
        <button class="btn-pop rounded-full border-2 border-ink bg-p3 px-5 py-2.5 text-sm font-bold text-onp3 shadow-pop-sm">Search</button>
    </form>

    {{-- Bulk delete bar (appears when you tick boxes) --}}
    <form id="bulk-form" method="POST" action="{{ route('products.bulk-destroy') }}"
          onsubmit="return confirm('Delete the selected products and their photos?')">
        @csrf
        @method('DELETE')
        <div id="bulk-bar" class="mb-3 hidden items-center justify-between rounded-2xl border-2 border-ink bg-p1 px-4 py-2.5 text-onp1 shadow-pop-sm">
            <span class="font-bold"><span id="bulk-count">0</span> selected</span>
            <button class="rounded-full border-2 border-ink bg-surface px-4 py-1.5 text-sm font-bold text-ink">🗑 Delete selected</button>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-x-auto rounded-3xl border-2 border-ink bg-surface shadow-pop">
        <table class="w-full min-w-[780px] text-left text-sm">
            <thead class="border-b-2 border-ink bg-p3 text-xs font-bold uppercase tracking-wider text-onp3">
                <tr>
                    <th class="p-4"><input type="checkbox" id="check-all" class="h-4 w-4 accent-[rgb(var(--p1))]" title="Select all on this page"></th>
                    <th class="p-4">Image</th>
                    <th class="p-4">Product</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Stock</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-ink/10">
                @forelse ($products as $product)
                    <tr class="transition hover:bg-p3/15">
                        <td class="p-4"><input type="checkbox" name="ids[]" value="{{ $product->id }}" form="bulk-form" class="row-check h-4 w-4 accent-[rgb(var(--p1))]"></td>
                        <td class="p-4">
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-14 w-14 rounded-xl border-2 border-ink object-cover">
                        </td>
                        <td class="p-4">
                            <a href="{{ route('shop.show', $product) }}" class="font-display font-bold hover:underline">{{ $product->name }}</a>
                            <p class="text-xs text-muted">
                                {{ collect([$product->color, $product->pack_size ? $product->pack_size . ' pcs/pack' : null])->filter()->join(' · ') ?: '—' }}
                            </p>
                            @if ($product->occasionList())
                                <p class="text-xs">@foreach ($product->occasionList() as $o){{ \App\Models\Product::OCCASIONS[$o] ?? '' }}@endforeach</p>
                            @endif
                        </td>
                        <td class="p-4 font-semibold">{{ $product->category->name }}</td>
                        <td class="p-4 font-bold">
                            ₱{{ number_format($product->currentPrice(), 2) }}
                            @if ($product->onSale())
                                <span class="block text-xs font-normal text-muted line-through">₱{{ number_format($product->price, 2) }}</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <span class="rounded-full border-2 border-ink px-2.5 py-0.5 text-xs font-bold
                                {{ ['out' => 'bg-ink text-canvas', 'low' => 'bg-p3 text-onp3', 'in' => 'bg-surface'][$product->stockStatus()] }}">{{ $product->stock }}</span>
                        </td>
                        <td class="whitespace-nowrap p-4 text-right">
                            <a href="{{ route('products.edit', $product) }}" class="rounded-full border-2 border-ink px-3 py-1 text-xs font-bold hover:bg-p3 hover:text-onp3">Edit</a>
                            <a href="{{ route('products.create', ['from' => $product->id]) }}" class="rounded-full border-2 border-ink px-3 py-1 text-xs font-bold hover:bg-p3 hover:text-onp3" title="Copy details into a new product">Duplicate</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline"
                                  onsubmit="return confirm('Delete “{{ addslashes($product->name) }}”?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-full border-2 border-ink px-3 py-1 text-xs font-bold text-p1 hover:bg-p1 hover:text-onp1">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-14 text-center">
                            <p class="text-5xl">🎈</p>
                            <p class="mt-2 font-display text-2xl font-bold">No products found</p>
                            <a href="{{ route('products.create') }}" class="mt-1 inline-block font-bold underline">Upload one</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links('partials.pagination') }}</div>
@endsection

@push('scripts')
<script>
    // Show the bulk bar when any row is ticked
    (function () {
        const all = document.getElementById('check-all');
        const rows = [...document.querySelectorAll('.row-check')];
        const bar = document.getElementById('bulk-bar');
        const count = document.getElementById('bulk-count');
        function refresh() {
            const n = rows.filter(r => r.checked).length;
            count.textContent = n;
            bar.classList.toggle('hidden', n === 0);
            bar.classList.toggle('flex', n > 0);
            all.checked = n > 0 && n === rows.length;
        }
        all.addEventListener('change', () => { rows.forEach(r => r.checked = all.checked); refresh(); });
        rows.forEach(r => r.addEventListener('change', refresh));
    })();
</script>
@endpush
