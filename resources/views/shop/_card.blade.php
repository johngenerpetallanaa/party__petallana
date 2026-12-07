{{-- One product card. Expects $product, optional $delay (ms) --}}
@php
    $saved = in_array($product->id, session('wishlist', []));
    $tilt  = ['-rotate-2', 'rotate-1', 'rotate-2', '-rotate-1'][$product->id % 4];
@endphp
<article class="pop-in group relative flex flex-col rounded-3xl border-2 border-ink bg-surface shadow-pop transition hover:-translate-y-1 hover:shadow-pop-lg"
         style="animation-delay: {{ $delay ?? 0 }}ms">

    {{-- Image --}}
    <a href="{{ route('shop.show', $product) }}" class="relative block overflow-hidden rounded-t-[22px] border-b-2 border-ink">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy"
             onerror="this.onerror=null;this.src='{{ asset('placeholder.svg') }}'"
             class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105 {{ $product->stockStatus() === 'out' ? 'grayscale opacity-70' : '' }}">

        {{-- Sticker badges --}}
        <div class="absolute left-3 top-3 flex flex-col items-start gap-1.5">
            @if ($product->onSale())
                <span class="{{ $tilt }} rounded-full border-2 border-ink bg-p1 px-2.5 py-0.5 font-display text-xs font-extrabold text-onp1 shadow-pop-sm">−{{ $product->discountPercent() }}%</span>
            @endif
            @if ($product->stockStatus() === 'out')
                <span class="rounded-full border-2 border-ink bg-ink px-2.5 py-0.5 font-display text-xs font-bold text-canvas">Sold out</span>
            @elseif ($product->stockStatus() === 'low')
                <span class="rounded-full border-2 border-ink bg-p3 px-2.5 py-0.5 font-display text-xs font-bold text-onp3">Only {{ $product->stock }} left!</span>
            @endif
        </div>

        @if ($product->pack_size)
            <span class="absolute bottom-3 left-3 rounded-full bg-surface/95 px-2.5 py-0.5 font-hand text-base">{{ $product->pack_size }} pcs / pack</span>
        @endif
    </a>

    {{-- Wishlist heart --}}
    <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="absolute right-3 top-3">
        @csrf
        <button title="{{ $saved ? 'Remove from party board' : 'Save to party board' }}"
                class="grid h-9 w-9 place-items-center rounded-full border-2 border-ink transition hover:scale-110 {{ $saved ? 'bg-p1 text-onp1' : 'bg-surface' }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/></svg>
        </button>
    </form>

    {{-- Info --}}
    <div class="flex flex-1 flex-col p-4">
        <p class="text-[11px] font-bold uppercase tracking-wider text-muted">{{ $product->category->name }}</p>
        <a href="{{ route('shop.show', $product) }}" class="mt-0.5 line-clamp-2 font-display text-lg font-bold leading-snug hover:underline decoration-p1 decoration-[3px] underline-offset-4">{{ $product->name }}</a>

        @if ($product->occasionList())
            <p class="mt-1 text-sm" title="{{ implode(', ', $product->occasionList()) }}">
                @foreach (array_slice($product->occasionList(), 0, 5) as $occasion){{ \App\Models\Product::OCCASIONS[$occasion] ?? '' }}@endforeach
            </p>
        @endif

        <div class="mt-auto flex items-end justify-between gap-2 pt-3">
            <div>
                <p class="font-display text-xl font-extrabold {{ $product->onSale() ? 'text-p1' : '' }}">₱{{ number_format($product->currentPrice(), 2) }}</p>
                <p class="text-xs text-muted">
                    @if ($product->onSale())<span class="line-through">₱{{ number_format($product->price, 2) }}</span> · @endif
                    Stock: {{ $product->stock }}
                </p>
            </div>

            {{-- Quick add --}}
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <button @disabled($product->stock <= 0) title="Add to cart"
                        class="btn-pop grid h-11 w-11 place-items-center rounded-full border-2 border-ink bg-p3 text-xl font-bold text-onp3 shadow-pop-sm disabled:cursor-not-allowed disabled:opacity-30">+</button>
            </form>
        </div>
    </div>
</article>
