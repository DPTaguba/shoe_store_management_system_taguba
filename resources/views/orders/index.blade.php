<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-600">Module Two</p>
                <h2 class="text-3xl font-bold text-stone-900">Order Management</h2>
            </div>
            <a href="{{ route('orders.create') }}" class="btn-primary">Create Order</a>
        </div>
    </x-slot>

    <section class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-stone-50 text-stone-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Customer</th>
                        <th class="px-6 py-4 font-semibold">Products</th>
                        <th class="px-6 py-4 font-semibold">Quantity</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Total</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-stone-900">{{ $order->customer->name }}</p>
                                <p class="text-xs text-stone-500">{{ $order->order_date->format('M d, Y') }}</p>
                            </td>
                            <td class="px-6 py-4 text-stone-600">{{ $order->items->pluck('shoeProduct.name')->filter()->join(', ') }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ $order->items->sum('quantity') }}</td>
                            <td class="px-6 py-4">
                                <span class="badge {{ $order->status === 'Delivered' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'Shipped' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-stone-900">PHP {{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('orders.show', $order) }}" class="btn-secondary">View</a>
                                    <a href="{{ route('orders.edit', $order) }}" class="btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Delete this order?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-stone-500">No orders have been created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-stone-200 px-6 py-4">
            {{ $orders->links() }}
        </div>
    </section>
</x-app-layout>
