<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-600">Module One</p>
                <h2 class="text-3xl font-bold text-stone-900">Shoe Menu Management</h2>
            </div>
            <a href="{{ route('shoe-products.create') }}" class="btn-primary">Add Product</a>
        </div>
    </x-slot>

    <section class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-stone-50 text-stone-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Product</th>
                        <th class="px-6 py-4 font-semibold">Category</th>
                        <th class="px-6 py-4 font-semibold">Size / Color</th>
                        <th class="px-6 py-4 font-semibold">Stock</th>
                        <th class="px-6 py-4 font-semibold">Price</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-stone-900">{{ $product->name }}</p>
                                <p class="text-xs uppercase tracking-[0.2em] text-stone-500">{{ $product->brand }}</p>
                            </td>
                            <td class="px-6 py-4 text-stone-600">{{ $product->category }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ $product->size }} / {{ $product->color }}</td>
                            <td class="px-6 py-4">
                                <span class="badge {{ $product->stock_quantity <= 5 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $product->stock_quantity }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-stone-900">PHP {{ number_format($product->price, 2) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('shoe-products.edit', $product) }}" class="btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('shoe-products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-stone-500">No shoe products found yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-stone-200 px-6 py-4">
            {{ $products->links() }}
        </div>
    </section>
</x-app-layout>
