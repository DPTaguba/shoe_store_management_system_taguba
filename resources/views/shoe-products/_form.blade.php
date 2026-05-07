@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label for="name" class="field-label">Product Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $shoeProduct->name ?? '') }}" class="field-input" required>
        @error('name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="brand" class="field-label">Brand</label>
        <input id="brand" name="brand" type="text" value="{{ old('brand', $shoeProduct->brand ?? '') }}" class="field-input" required>
        @error('brand') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="field-label">Category</label>
        <input id="category" name="category" type="text" value="{{ old('category', $shoeProduct->category ?? '') }}" class="field-input" required>
        @error('category') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="size" class="field-label">Size</label>
        <input id="size" name="size" type="number" step="0.5" value="{{ old('size', $shoeProduct->size ?? '') }}" class="field-input" required>
        @error('size') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="color" class="field-label">Color</label>
        <input id="color" name="color" type="text" value="{{ old('color', $shoeProduct->color ?? '') }}" class="field-input" required>
        @error('color') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="stock_quantity" class="field-label">Stock Quantity</label>
        <input id="stock_quantity" name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity', $shoeProduct->stock_quantity ?? 0) }}" class="field-input" required>
        @error('stock_quantity') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="price" class="field-label">Price</label>
        <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $shoeProduct->price ?? '') }}" class="field-input" required>
        @error('price') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="field-label">Description</label>
        <textarea id="description" name="description" rows="4" class="field-input">{{ old('description', $shoeProduct->description ?? '') }}</textarea>
        @error('description') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('shoe-products.index') }}" class="btn-secondary">Cancel</a>
</div>
