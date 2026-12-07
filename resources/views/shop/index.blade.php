@extends('layouts.shop')

@section('title', 'Shop')

@section('content')
@php
    // Removable "chips" for every active filter
    $chips = [];
    if (request('search'))   $chips[] = ['search',   '“' . request('search') . '”'];
    if (request('category')) $chips[] = ['category', optional($categories->firstWhere('id', request('category')))->name];
    if (request('occasion')) $chips[] = ['occasion', (\App\Models\Product::OCCASIONS[request('occasion')] ?? '') . ' ' . request('occasion')];
    if (request('min'))      $chips[] = ['min',      'From ₱' . request('min')];
    if (request('max'))      $chips[] = ['max',      'Up to ₱' . request('max')];
    if (request('in_stock')) $chips[] = ['in_stock', 'In stock'];
    if (request('on_sale'))  $chips[] = ['on_sale',  'On sale'];
    $field = 'w-full rounded-xl border-2 border-ink bg-surface px-3 py-2 text-sm font-medium outline-none focus:shadow-pop-sm';
@endphp

@if (! $filtering && $products->onFirstPage())
    {{-- ================= HERO ================= --}}
    <section class="confetti-bg relative mb-12 overflow-hidden rounded-[36px] border-2 border-ink bg-p3 shadow-pop-lg">
        <div class="grid items-center gap-8 p-7 sm:p-12 lg:grid-cols-[1.15fr_1fr]">
            <div class="relative z-10">
                <span class="inline-block -rotate-2 rounded-full border-2 border-ink bg-surface px-4 py-1 font-hand text-xl text-ink shadow-pop-sm">psst… it's party time 🎈</span>
                <h1 class="mt-5 font-display text-5xl font-extrabold leading-[.92] tracking-tight text-onp3 sm:text-7xl">
                    Let's make it a
                    <span class="relative inline-block">
                        <span class="relative z-10 text-p1">party!</span>
                        <svg class="absolute -bottom-2 left-0 w-full text-p2" viewBox="0 0 200 20" preserveAspectRatio="none"><path d="M3 14c40-10 80-12 120-6s50 4 74-2" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round"/></svg>
                    </span>
                </h1>
                <p class="mt-6 max-w-md text-lg font-medium text-onp3/80">
                    Balloons, banners, tableware and tiny extras for birthdays, weddings, debuts and every “why not?” in between.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#catalog" class="btn-pop rounded-full border-2 border-ink bg-p1 px-7 py-3.5 font-display font-bold text-onp1 shadow-pop">Shop all {{ $totalCount }} products →</a>
                    <a href="#occasions" class="btn-pop rounded-full border-2 border-ink bg-surface px-7 py-3.5 font-display font-bold text-ink shadow-pop">Shop by occasion</a>
                </div>
            </div>

            {{-- Newest 4 products as tilted polaroids --}}
            <div class="relative grid grid-cols-2 gap-4">
                <span class="float absolute -left-4 -top-6 z-20 text-5xl">🎈</span>
                <span class="float absolute -bottom-4 -right-2 z-20 text-5xl" style="animation-delay:-2s">🎊</span>
                @forelse ($featured as $item)
                    <a href="{{ route('shop.show', $item) }}"
                       class="{{ ['-rotate-3', 'rotate-2 translate-y-6', 'rotate-1', '-rotate-2 translate-y-6'][$loop->index] }} rounded-2xl border-2 border-ink bg-surface p-2 shadow-pop transition hover:z-10 hover:rotate-0 hover:scale-105">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" class="aspect-square w-full rounded-xl object-cover">
                        <p class="mt-1.5 truncate px-1 font-hand text-lg text-ink">{{ $item->name }}</p>
                    </a>
                @empty
                    <div class="col-span-2 grid aspect-[4/3] place-items-center rounded-3xl border-2 border-dashed border-ink bg-surface/70 p-6 text-center">
                        <p class="font-hand text-2xl text-ink">your newest products will pop up here!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================= PERKS ================= --}}
    <section class="mb-14 grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ([['🚚', 'Free delivery', 'on ₱2,000+ orders'], ['⚡', 'Same-day pickup', 'order before 3 PM'], ['📦', 'Bulk friendly', 'big parties welcome'], ['💛', 'Party-ready', 'checked & packed with care']] as [$icon, $title, $sub])
            <div class="flex items-center gap-3 rounded-2xl border-2 border-ink bg-surface p-4">
                <span class="text-3xl">{{ $icon }}</span>
                <div><p class="font-display font-bold leading-tight">{{ $title }}</p><p class="text-xs text-muted">{{ $sub }}</p></div>
            </div>
        @endforeach
    </section>

    {{-- ================= OCCASIONS ================= --}}
    <section id="occasions" class="mb-14 scroll-mt-28">
        <div class="mb-5 flex items-end justify-between gap-4">
            <h2 class="font-display text-4xl font-extrabold tracking-tight">What are we <span class="text-p1">celebrating?</span></h2>
            <span class="hidden font-hand text-xl text-muted sm:block">pick a party ↓</span>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($occasions as $name => $occasion)
                <a href="{{ route('shop.index', ['occasion' => $name]) }}#catalog"
                   class="btn-pop group flex items-center gap-3 rounded-2xl border-2 border-ink p-4 shadow-pop-sm
                          {{ ['bg-p1 text-onp1', 'bg-p2 text-onp3', 'bg-p3 text-onp3', 'bg-surface text-ink'][$loop->index % 4] }}">
                    <span class="text-3xl transition group-hover:scale-125">{{ $occasion['emoji'] }}</span>
                    <span class="leading-tight">
                        <span class="block font-display font-bold">{{ $name }}</span>
                        <span class="text-xs opacity-75">{{ $occasion['count'] }} items</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= DEALS ================= --}}
    @if ($deals->isNotEmpty())
        <section class="mb-14 rounded-[32px] border-2 border-ink bg-p1 p-6 text-onp1 shadow-pop sm:p-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="font-hand text-2xl">hurry, hurry!</p>
                    <h2 class="font-display text-4xl font-extrabold">Party deals 🔥</h2>
                </div>
                <a href="{{ route('shop.index', ['on_sale' => 1]) }}#catalog" class="btn-pop rounded-full border-2 border-ink bg-surface px-5 py-2 font-bold text-ink shadow-pop-sm">See all deals →</a>
            </div>
            <div class="grid grid-cols-2 gap-5 text-ink lg:grid-cols-4">
                @foreach ($deals as $product)
                    @include('shop._card', ['product' => $product, 'delay' => $loop->index * 60])
                @endforeach
            </div>
        </section>
    @endif

    <div class="wave mb-12 opacity-80"></div>
@endif

{{-- ================= CATALOG ================= --}}
<section id="catalog" class="scroll-mt-28">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-hand text-xl text-muted">the whole party shop</p>
            <h2 class="font-display text-4xl font-extrabold tracking-tight">
                {{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
            </h2>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="document.getElementById('filters').classList.toggle('hidden')"
                    class="rounded-full border-2 border-ink bg-surface px-4 py-2 text-sm font-bold lg:hidden">⚙ Filters</button>
            <select name="sort" form="filter-form" onchange="this.form.submit()"
                    class="rounded-full border-2 border-ink bg-surface px-4 py-2 text-sm font-bold outline-none">
                <option value="">✨ Newest</option>
                <option value="price_asc"  @selected(request('sort') === 'price_asc')>Price: low → high</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high → low</option>
                <option value="name"       @selected(request('sort') === 'name')>Name A → Z</option>
            </select>
        </div>
    </div>

    @if ($chips)
        <div class="mb-6 flex flex-wrap items-center gap-2">
            @foreach ($chips as [$key, $label])
                <a href="{{ request()->fullUrlWithQuery([$key => null, 'page' => null]) }}#catalog"
                   class="flex items-center gap-2 rounded-full border-2 border-ink bg-p3 px-3 py-1 text-sm font-bold text-onp3 hover:bg-p2">
                    {{ $label }} <span>✕</span>
                </a>
            @endforeach
            <a href="{{ route('shop.index') }}#catalog" class="text-sm font-bold underline decoration-2 underline-offset-4">Clear all</a>
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-[250px_1fr]">
        {{-- ---------- Filters ---------- --}}
        <aside id="filters" class="hidden lg:block">
            <form id="filter-form" method="GET" action="{{ route('shop.index') }}#catalog"
                  class="space-y-6 rounded-3xl border-2 border-ink bg-surface p-5 shadow-pop lg:sticky lg:top-28">
                <div>
                    <p class="mb-2 font-display font-bold">🔎 Search</p>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Try “gold balloons”" class="{{ $field }}">
                </div>

                <div>
                    <p class="mb-2 font-display font-bold">🏷️ Category</p>
                    <select name="category" onchange="this.form.submit()" class="{{ $field }}">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }} ({{ $category->products_count }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <p class="mb-2 font-display font-bold">🎉 Occasion</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($occasions as $name => $occasion)
                            <label class="cursor-pointer">
                                <input type="radio" name="occasion" value="{{ $name }}" class="peer sr-only"
                                       @checked(request('occasion') === $name) onchange="this.form.submit()">
                                <span class="block rounded-full border-2 border-ink/20 px-2.5 py-1 text-xs font-bold transition hover:border-ink peer-checked:border-ink peer-checked:bg-p1 peer-checked:text-onp1">
                                    {{ $occasion['emoji'] }} {{ $name }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <p class="mb-2 font-display font-bold">💸 Price (₱)</p>
                    <div class="flex items-center gap-2">
                        <input type="number" name="min" min="0" value="{{ request('min') }}" placeholder="Min" class="{{ $field }}">
                        <span class="font-bold">–</span>
                        <input type="number" name="max" min="0" value="{{ request('max') }}" placeholder="Max" class="{{ $field }}">
                    </div>
                </div>

                <div class="space-y-2 text-sm font-semibold">
                    <label class="flex cursor-pointer items-center gap-2">
                        <input type="checkbox" name="in_stock" value="1" class="h-4 w-4 accent-[rgb(var(--p1))]" @checked(request('in_stock')) onchange="this.form.submit()"> In stock only
                    </label>
                    <label class="flex cursor-pointer items-center gap-2">
                        <input type="checkbox" name="on_sale" value="1" class="h-4 w-4 accent-[rgb(var(--p1))]" @checked(request('on_sale')) onchange="this.form.submit()"> On sale 🔥
                    </label>
                </div>

                <button class="btn-pop w-full rounded-full border-2 border-ink bg-p1 py-2.5 font-display font-bold text-onp1 shadow-pop-sm">Apply filters</button>
            </form>
        </aside>

        {{-- ---------- Grid ---------- --}}
        <div>
            <div class="grid grid-cols-2 gap-5 md:grid-cols-3">
                @forelse ($products as $product)
                    @include('shop._card', ['product' => $product, 'delay' => $loop->index * 40])
                @empty
                    <div class="col-span-full grid place-items-center rounded-3xl border-2 border-dashed border-ink bg-surface px-6 py-20 text-center">
                        <span class="float text-6xl">🎈</span>
                        <p class="mt-4 font-display text-2xl font-bold">No products found… yet!</p>
                        <p class="mt-1 text-muted">Try another filter, or <a href="{{ route('products.create') }}" class="font-bold underline">add a product</a>.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">{{ $products->links('partials.pagination') }}</div>
        </div>
    </div>
</section>
@endsection
