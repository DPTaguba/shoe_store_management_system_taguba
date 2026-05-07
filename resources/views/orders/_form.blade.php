@php
    $initialItems = old('items', isset($order)
        ? $order->items->map(fn ($item) => ['shoe_product_id' => $item->shoe_product_id, 'quantity' => $item->quantity])->toArray()
        : [['shoe_product_id' => '', 'quantity' => 1]]);

    $productPayload = $products->map(fn ($product) => [
        'id' => $product->id,
        'name' => $product->name,
        'brand' => $product->brand,
        'price' => (float) $product->price,
        'stock_quantity' => $product->stock_quantity,
    ])->values();
@endphp

@csrf

<div
    x-data="{
        products: @js($productPayload),
        items: @js($initialItems),
        addItem() { this.items.push({ shoe_product_id: '', quantity: 1 }); },
        removeItem(index) { if (this.items.length > 1) { this.items.splice(index, 1); } },
        productFor(item) { return this.products.find((product) => product.id == item.shoe_product_id) || null; },
        subtotal(item) { const product = this.productFor(item); return product ? Number(item.quantity || 0) * Number(product.price) : 0; },
        total() { return this.items.reduce((sum, item) => sum + this.subtotal(item), 0); }
    }"
    class="space-y-8"
>
    <div class="grid gap-6 lg:grid-cols-3">
        <div>
            <label for="user_id" class="field-label">Customer</label>
            <select id="user_id" name="user_id" class="field-input" required>
                <option value="">Select customer</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('user_id', $order->user_id ?? '') == $customer->id)>
                        {{ $customer->name }} ({{ $customer->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="order_date" class="field-label">Order Date</label>
            <input id="order_date" name="order_date" type="date" value="{{ old('order_date', isset($order) ? $order->order_date->format('Y-m-d') : now()->format('Y-m-d')) }}" class="field-input" required>
            @error('order_date') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="field-label">Order Status</label>
            <select id="status" name="status" class="field-input" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $order->status ?? 'Pending') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-stone-500">Order Items</p>
                <h3 class="text-xl font-bold text-stone-900">Selected Products</h3>
            </div>
            <button type="button" class="btn-secondary" @click="addItem()">Add Row</button>
        </div>

        @error('items') <p class="mb-4 text-sm text-rose-600">{{ $message }}</p> @enderror

        <div class="space-y-4">
            <template x-for="(item, index) in items" :key="index">
                <div class="panel-muted grid gap-4 px-4 py-4 lg:grid-cols-[2fr,1fr,1fr,auto] lg:items-end">
                    <div>
                        <label class="field-label">Product</label>
                        <select :name="`items[${index}][shoe_product_id]`" x-model="item.shoe_product_id" class="field-input" required>
                            <option value="">Select shoe product</option>
                            <template x-for="product in products" :key="product.id">
                                <option :value="product.id" x-text="`${product.name} - ${product.brand} (PHP ${Number(product.price).toFixed(2)})`"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="field-label">Quantity</label>
                        <input :name="`items[${index}][quantity]`" x-model="item.quantity" type="number" min="1" class="field-input" required>
                    </div>

                    <div class="rounded-2xl border border-stone-200 bg-white px-4 py-3">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-stone-500">Line Total</p>
                        <p class="mt-2 text-lg font-bold text-stone-900" x-text="`PHP ${subtotal(item).toFixed(2)}`"></p>
                        <p class="mt-1 text-xs text-stone-500" x-text="productFor(item) ? `${productFor(item).stock_quantity} in stock` : 'Choose a product'"></p>
                    </div>

                    <button type="button" class="rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white" @click="removeItem(index)">Remove</button>
                </div>
            </template>
        </div>

        @error('items.*.shoe_product_id') <p class="mt-3 text-sm text-rose-600">{{ $message }}</p> @enderror
        @error('items.*.quantity') <p class="mt-3 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-6 lg:grid-cols-[2fr,1fr]">
        <div>
            <label for="notes" class="field-label">Order Notes</label>
            <textarea id="notes" name="notes" rows="4" class="field-input">{{ old('notes', $order->notes ?? '') }}</textarea>
            @error('notes') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="panel p-5">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-stone-500">Order Total</p>
            <p class="mt-3 text-4xl font-black text-stone-900" x-text="`PHP ${total().toFixed(2)}`"></p>
            <p class="mt-2 text-sm text-stone-500">Computed automatically from quantity × product price.</p>
        </div>
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('orders.index') }}" class="btn-secondary">Cancel</a>
</div>
