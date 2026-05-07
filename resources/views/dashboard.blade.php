<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="panel p-6">
                <p class="text-sm text-gray-500">Products</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $productCount }}</p>
            </div>
            <div class="panel p-6">
                <p class="text-sm text-gray-500">Orders</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $orderCount }}</p>
            </div>
            <div class="panel p-6">
                <p class="text-sm text-gray-500">Payments</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $paymentCount }}</p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="panel">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h3 class="text-lg font-medium text-gray-900">Recent Orders</h3>
                    <a href="{{ route('orders.index') }}" class="btn-secondary">View Orders</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-3 font-semibold">Customer</th>
                                <th class="px-6 py-3 font-semibold">Products</th>
                                <th class="px-6 py-3 font-semibold">Status</th>
                                <th class="px-6 py-3 font-semibold">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-gray-900">{{ $order->customer->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->order_date->format('M d, Y') }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">{{ $order->items->pluck('shoeProduct.name')->filter()->join(', ') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="badge {{ $order->status === 'Delivered' ? 'bg-green-100 text-green-800' : ($order->status === 'Shipped' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-900">PHP {{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="space-y-6">
                <section class="panel p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Low Stock</h3>
                        <a href="{{ route('shoe-products.index') }}" class="btn-secondary">Manage</a>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse ($lowStockProducts as $product)
                            <div class="panel-muted flex items-center justify-between px-4 py-3">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->brand }} - {{ $product->category }}</p>
                                </div>
                                <span class="badge bg-red-100 text-red-800">{{ $product->stock_quantity }} left</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">All products are stocked above the alert threshold.</p>
                        @endforelse
                    </div>
                </section>

                <section class="panel p-6">
                    <h3 class="text-lg font-medium text-gray-900">Recent Payments</h3>

                    <div class="mt-4 space-y-3">
                        @forelse ($recentPayments as $payment)
                            <div class="panel-muted px-4 py-3">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $payment->order->customer->name }}</p>
                                        <p class="text-xs text-gray-500">Order #{{ $payment->order_id }} - {{ optional($payment->paid_at)->format('M d, Y h:i A') }}</p>
                                    </div>
                                    <span class="badge {{ $payment->status === 'Paid' ? 'bg-green-100 text-green-800' : ($payment->status === 'Partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-200 text-gray-700') }}">
                                        {{ $payment->status }}
                                    </span>
                                </div>
                                <p class="mt-2 text-sm font-semibold text-gray-900">PHP {{ number_format($payment->amount_paid, 2) }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No payments recorded yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
