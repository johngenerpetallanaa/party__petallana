{{--
    Shared fields for Create & Edit.
    $product  = product being edited (Edit page)
    $template = product being duplicated (Create page with ?from=ID)
--}}
@php
    $product  = $product ?? null;
    $template = $template ?? null;
    $src      = $product ?? $template;                       // where default values come from
    $checked  = old('occasions', $src?->occasionList() ?? []);
    $field    = 'w-full rounded-xl border-2 border-ink bg-canvas px-4 py-2.5 font-medium outline-none transition focus:bg-surface focus:shadow-pop-sm';
    $label    = 'mb-1.5 block font-display text-sm font-bold';
@endphp

@if ($errors->any())
    <div class="mb-6 rounded-2xl border-2 border-ink bg-p1 p-4 text-onp1 shadow-pop-sm">
        <p class="font-display font-bold">Oops! Please fix these:</p>
        <ul class="mt-1 list-disc pl-5 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($template)
    <div class="mb-6 rounded-2xl border-2 border-dashed border-ink bg-p3/40 p-4 text-sm font-semibold">
        ⧉ Copied details from <strong>{{ $template->name }}</strong>. Change what's different and upload the new photo.
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-[1fr_330px]">
    <div class="space-y-6">
        {{-- Basics --}}
        <section class="space-y-4 rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop-sm">
            <h2 class="font-display text-xl font-extrabold">📝 Basics</h2>

            <div>
                <label class="{{ $label }}" for="name">Product name *</label>
                <input id="name" type="text" name="name" value="{{ old('name', $src?->name) }}" required autofocus
                       placeholder="e.g. Rose Gold Number Balloon 40&quot;" class="{{ $field }}">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="{{ $label }}" for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required class="{{ $field }}">
                        <option value="">Choose a category…</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $src?->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="{{ $label }}" for="color">Color / design</label>
                    <input id="color" type="text" name="color" value="{{ old('color', $src?->color) }}" placeholder="e.g. Rose Gold" class="{{ $field }}">
                </div>
            </div>

            <div>
                <div class="flex justify-between">
                    <label class="{{ $label }}" for="description">Description *</label>
                    <span id="desc-count" class="text-xs font-semibold text-muted"></span>
                </div>
                <textarea id="description" name="description" rows="5" required maxlength="5000"
                          placeholder="Size, material, what's in the pack, how to use it…"
                          class="{{ $field }} leading-relaxed">{{ old('description', $src?->description) }}</textarea>
            </div>
        </section>

        {{-- Pricing --}}
        <section class="space-y-4 rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop-sm">
            <h2 class="font-display text-xl font-extrabold">💸 Price & stock</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="{{ $label }}" for="price">Price (₱) *</label>
                    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $src?->price) }}" required class="{{ $field }}">
                </div>
                <div>
                    <label class="{{ $label }}" for="sale_price">Sale price (₱)</label>
                    <input id="sale_price" type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price', $src?->sale_price) }}" placeholder="optional" class="{{ $field }}">
                </div>
                <div>
                    <label class="{{ $label }}" for="stock">Stock *</label>
                    <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $src?->stock) }}" required class="{{ $field }}">
                </div>
                <div>
                    <label class="{{ $label }}" for="pack_size">Pcs per pack</label>
                    <input id="pack_size" type="number" min="1" name="pack_size" value="{{ old('pack_size', $src?->pack_size) }}" placeholder="e.g. 12" class="{{ $field }}">
                </div>
            </div>
            <p id="sale-hint" class="text-sm font-semibold text-p1"></p>
        </section>

        {{-- Occasions --}}
        <section class="rounded-3xl border-2 border-ink bg-surface p-6 shadow-pop-sm">
            <h2 class="mb-1 font-display text-xl font-extrabold">🎉 Perfect for…</h2>
            <p class="mb-3 text-sm text-muted">Tick every occasion this product fits. Shoppers can filter by these.</p>
            <div class="flex flex-wrap gap-2">
                @foreach (\App\Models\Product::OCCASIONS as $name => $emoji)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="occasions[]" value="{{ $name }}" class="peer sr-only" @checked(in_array($name, $checked))>
                        <span class="block rounded-full border-2 border-ink px-4 py-2 text-sm font-bold transition hover:bg-p3/40 peer-checked:bg-p1 peer-checked:text-onp1 peer-checked:shadow-pop-sm">{{ $emoji }} {{ $name }}</span>
                    </label>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Photo upload --}}
    <aside class="self-start lg:sticky lg:top-6">
        <section class="rounded-3xl border-2 border-ink bg-surface p-5 shadow-pop-sm">
            <h2 class="mb-3 font-display text-xl font-extrabold">📸 Photo {{ $product ? '' : '*' }}</h2>

            <label id="dropzone" for="image"
                   class="group relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded-2xl border-2 border-dashed border-ink bg-canvas text-center transition hover:bg-p3/30">
                <img id="preview" src="{{ $product?->imageUrl() }}" alt="Preview"
                     class="absolute inset-0 h-full w-full object-cover {{ $product ? '' : 'hidden' }}">
                <div id="drop-hint" class="relative p-6 {{ $product ? 'hidden' : '' }}">
                    <p class="text-5xl transition group-hover:-translate-y-1">📤</p>
                    <p class="mt-2 font-display font-bold">Drop a photo here</p>
                    <p class="text-sm text-muted">or click to choose a file</p>
                </div>
                @if ($product)
                    <span class="absolute inset-x-3 bottom-3 rounded-full border-2 border-ink bg-surface py-1.5 text-xs font-bold">Click or drop to replace</span>
                @endif
            </label>

            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="sr-only" {{ $product ? '' : 'required' }}>
            <p id="file-info" class="mt-2 truncate text-xs font-semibold text-muted">
                {{ $product ? 'The current photo is kept unless you choose a new one.' : 'JPG, JPEG, PNG or WEBP · max 4 MB' }}
            </p>
        </section>
    </aside>
</div>

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('image'), zone = document.getElementById('dropzone');
        const preview = document.getElementById('preview'), hint = document.getElementById('drop-hint');
        const info = document.getElementById('file-info');

        function show(file) {
            if (!file) return;
            if (file.size > 4 * 1024 * 1024) {
                info.textContent = '⚠ This file is over 4 MB. Please choose a smaller one.';
                info.classList.add('text-p1');
                return;
            }
            info.classList.remove('text-p1');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            hint.classList.add('hidden');
            info.textContent = `✓ ${file.name} · ${(file.size / 1024).toFixed(0)} KB`;
        }

        input.addEventListener('change', () => show(input.files[0]));
        ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.add('bg-p3/40'); }));
        ['dragleave', 'drop'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.remove('bg-p3/40'); }));
        zone.addEventListener('drop', e => {
            if (!e.dataTransfer.files.length) return;
            input.files = e.dataTransfer.files;
            show(input.files[0]);
        });

        // Description counter
        const desc = document.getElementById('description'), counter = document.getElementById('desc-count');
        const count = () => counter.textContent = `${desc.value.length} / 5000`;
        desc.addEventListener('input', count); count();

        // Live discount hint
        const price = document.getElementById('price'), sale = document.getElementById('sale_price'), saleHint = document.getElementById('sale-hint');
        function discount() {
            const p = +price.value, s = +sale.value;
            saleHint.textContent = (p > 0 && s > 0)
                ? (s < p ? `🔥 That's ${Math.round((1 - s / p) * 100)}% off!` : '⚠ Sale price must be lower than the price.')
                : '';
        }
        price.addEventListener('input', discount); sale.addEventListener('input', discount); discount();
    })();
</script>
@endpush
