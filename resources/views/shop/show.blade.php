@extends('layouts.shop')

@section('title', $product->name)

@section('content')
@php $saved = in_array($product->id, session('wishlist', [])); @endphp

    {{-- Breadcrumb --}}
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm font-semibold text-muted">
        <a href="{{ route('shop.index') }}" class="hover:text-ink">Shop</a> <span>›</span>
        <a href="{{ route('shop.index', ['category' => $product->category_id]) }}#catalog" class="hover:text-ink">{{ $product->category->name }}</a> <span>›</span>
        <span class="text-ink">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-10 lg:grid-cols-2">
        {{-- Photo (hover to zoom) --}}
        <div class="self-start lg:sticky lg:top-28">
            <div id="zoom" class="relative cursor-zoom-in overflow-hidden rounded-[32px] border-2 border-ink bg-surface shadow-pop-lg">
                <img id="zoom-img" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                     onerror="this.onerror=null;this.src='{{ asset('placeholder.svg') }}'"
                     class="aspect-square w-full object-cover transition-transform duration-300">
                @if ($product->onSale())
                    <span class="absolute left-5 top-5 -rotate-6 rounded-full border-2 border-ink bg-p1 px-4 py-1.5 font-display text-lg font-extrabold text-onp1 shadow-pop-sm">−{{ $product->discountPercent() }}%</span>
                @endif
            </div>
            <p class="mt-3 text-center font-hand text-lg text-muted">hover the photo to zoom 🔍</p>
        </div>

        {{-- Details --}}
        <div>
            <span class="inline-block rounded-full border-2 border-ink bg-p3 px-3 py-1 text-xs font-bold uppercase tracking-wider text-onp3">{{ $product->category->name }}</span>
            <h1 class="mt-3 font-display text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">{{ $product->name }}</h1>

            <div class="mt-4 flex flex-wrap items-baseline gap-3">
                <span class="font-display text-4xl font-extrabold {{ $product->onSale() ? 'text-p1' : '' }}">₱{{ number_format($product->currentPrice(), 2) }}</span>
                @if ($product->onSale())
                    <span class="text-xl text-muted line-through">₱{{ number_format($product->price, 2) }}</span>
                    <span class="rounded-full border-2 border-ink bg-p3 px-3 py-0.5 text-sm font-bold text-onp3">You save ₱{{ number_format($product->price - $product->currentPrice(), 2) }}</span>
                @endif
            </div>
            @if ($product->pack_size)
                <p class="mt-1 text-sm text-muted">₱{{ number_format($product->currentPrice() / $product->pack_size, 2) }} per piece · {{ $product->pack_size }} pcs per pack</p>
            @endif

            <p class="mt-4 flex items-center gap-2 font-bold">
                @switch($product->stockStatus())
                    @case('out')
                        <span class="h-3 w-3 rounded-full border-2 border-ink bg-ink"></span> Sold out, check back soon!
                        @break
                    @case('low')
                        <span class="h-3 w-3 animate-pulse rounded-full border-2 border-ink bg-p2"></span> Hurry, only {{ $product->stock }} left!
                        @break
                    @default
                        <span class="h-3 w-3 rounded-full border-2 border-ink bg-good"></span> In stock · {{ $product->stock }} available
                @endswitch
            </p>

            {{-- Party calculator + Add to cart --}}
            <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-7 space-y-5 rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop">
                @csrf

                @if ($product->pack_size)
                    <div class="rounded-2xl border-2 border-dashed border-ink bg-p3/40 p-4">
                        <p class="font-display font-bold">🧮 Party calculator</p>
                        <div class="mt-3 grid grid-cols-2 gap-3 text-sm">
                            <label class="font-semibold">How many guests?
                                <input id="guests" type="number" min="1" value="20" class="mt-1 w-full rounded-xl border-2 border-ink bg-surface px-3 py-2 font-bold outline-none">
                            </label>
                            <label class="font-semibold">Pieces per guest
                                <select id="per-guest" class="mt-1 w-full rounded-xl border-2 border-ink bg-surface px-3 py-2 font-bold outline-none">
                                    <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="5">5</option>
                                </select>
                            </label>
                        </div>
                        <p id="calc-result" class="mt-3 text-sm font-semibold"></p>
                        <button type="button" onclick="useCalc()" class="mt-2 text-sm font-bold underline decoration-2 underline-offset-4">Use this quantity ↓</button>
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center rounded-full border-2 border-ink bg-surface">
                        <button type="button" onclick="step(-1)" class="h-12 w-12 text-xl font-bold">−</button>
                        <input id="qty" type="number" name="qty" value="1" min="1" max="{{ max(1, $product->stock) }}" class="w-14 bg-transparent text-center font-display text-lg font-bold outline-none">
                        <button type="button" onclick="step(1)" class="h-12 w-12 text-xl font-bold">+</button>
                    </div>
                    <button @disabled($product->stock <= 0)
                            class="btn-pop flex-1 rounded-full border-2 border-ink bg-p1 py-3.5 font-display text-lg font-bold text-onp1 shadow-pop disabled:cursor-not-allowed disabled:opacity-40">
                        {{ $product->stock > 0 ? 'Add to cart 🎉' : 'Sold out' }}
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="mt-3">
                @csrf
                <button class="text-sm font-bold underline decoration-2 underline-offset-4">
                    {{ $saved ? '♥ Saved to your party board (remove)' : '♡ Save to my party board' }}
                </button>
            </form>

            {{-- Description --}}
            <div class="mt-8">
                <h2 class="font-display text-2xl font-extrabold">About this item</h2>
                <p class="mt-2 whitespace-pre-line leading-relaxed">{{ $product->description }}</p>
            </div>

            @if ($product->occasionList())
                <div class="mt-6">
                    <p class="mb-2 font-display font-bold">Perfect for</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product->occasionList() as $occasion)
                            <a href="{{ route('shop.index', ['occasion' => $occasion]) }}#catalog" class="rounded-full border-2 border-ink bg-surface px-3 py-1 text-sm font-bold hover:bg-p3 hover:text-onp3">
                                {{ \App\Models\Product::OCCASIONS[$occasion] ?? '' }} {{ $occasion }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <dl class="mt-6 grid grid-cols-2 overflow-hidden rounded-2xl border-2 border-ink text-sm sm:grid-cols-4">
                @foreach (['Category' => $product->category->name, 'Color' => $product->color ?: 'Assorted', 'Per pack' => $product->pack_size ? $product->pack_size . ' pcs' : '1 pc', 'Stock' => $product->stock] as $label => $value)
                    <div class="border-ink/20 bg-surface p-3 {{ $loop->last ? '' : 'border-r-2' }}">
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">{{ $label }}</dt>
                        <dd class="font-display font-bold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>

            {{-- Admin actions --}}
            <div class="mt-8 flex flex-wrap items-center gap-2 rounded-2xl border-2 border-dashed border-ink/40 p-4">
                <span class="mr-auto font-hand text-lg text-muted">studio tools:</span>
                <a href="{{ route('products.edit', $product) }}" class="rounded-full border-2 border-ink bg-surface px-4 py-1.5 text-sm font-bold hover:bg-p3 hover:text-onp3">✏️ Edit</a>
                <a href="{{ route('products.create', ['from' => $product->id]) }}" class="rounded-full border-2 border-ink bg-surface px-4 py-1.5 text-sm font-bold hover:bg-p3 hover:text-onp3">⧉ Duplicate</a>
                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete “{{ addslashes($product->name) }}”? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-full border-2 border-ink bg-surface px-4 py-1.5 text-sm font-bold text-p1 hover:bg-p1 hover:text-onp1">🗑 Delete</button>
                </form>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-20">
            <h2 class="mb-6 font-display text-3xl font-extrabold">Complete the party 🎊</h2>
            <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
                @foreach ($related as $item)
                    @include('shop._card', ['product' => $item, 'delay' => $loop->index * 60])
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    const qty = document.getElementById('qty');
    function step(n) { qty.value = Math.min(+qty.max, Math.max(1, (+qty.value || 1) + n)); }

    // Party calculator: guests × pieces per guest ÷ pieces per pack
    const packSize = {{ (int) $product->pack_size }};
    let suggested = 1;
    function calc() {
        if (!packSize) return;
        const guests = Math.max(1, +document.getElementById('guests').value || 1);
        const per = +document.getElementById('per-guest').value;
        const pieces = guests * per;
        suggested = Math.max(1, Math.ceil(pieces / packSize));
        document.getElementById('calc-result').textContent =
            `You need ${pieces} pieces → ${suggested} pack${suggested > 1 ? 's' : ''} (${suggested * packSize} pcs).`;
    }
    function useCalc() { qty.value = Math.min(+qty.max, suggested); }
    if (packSize) {
        ['guests', 'per-guest'].forEach(id => document.getElementById(id).addEventListener('input', calc));
        calc();
    }

    // Zoom follows the mouse
    (function () {
        const box = document.getElementById('zoom'), img = document.getElementById('zoom-img');
        box.addEventListener('mousemove', e => {
            const r = box.getBoundingClientRect();
            img.style.transformOrigin = `${(e.clientX - r.left) / r.width * 100}% ${(e.clientY - r.top) / r.height * 100}%`;
            img.style.transform = 'scale(1.8)';
        });
        box.addEventListener('mouseleave', () => img.style.transform = 'scale(1)');
    })();
</script>
@endpush
