<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-600">Order Detail</p>
                <h2 class="text-3xl font-bold text-stone-900">Order #{{ $order->id }}</h2>
            </div>
            <a href="{{ route('payments.create') }}" class="btn-primary">Record Payment</a>
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[1.1fr,0.9fr]">
        <section class="panel p-6">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-stone-500">Customer</p>
                    <p class="mt-2 text-xl font-bold text-stone-900">{{ $order->customer->name }}</p>
                    <p class="text-sm text-stone-600">{{ $order->customer->email }}</p>
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-stone-500">Status</p>
                    <span class="badge mt-2 {{ $order->status === 'Delivered' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'Shipped' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700') }}">
                        {{ $order->status }}
                    </span>
                    <p class="mt-2 text-sm text-stone-600">{{ $order->order_date->format('F d, Y') }}</p>
                </div>
            </div>

            <div class="mt-8 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-stone-50 text-stone-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Product</th>
                            <th class="px-4 py-3 font-semibold">Qty</th>
                            <th class="px-4 py-3 font-semibold">Unit Price</th>
                            <th class="px-4 py-3 font-semibold">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-stone-900">{{ $item->shoeProduct->name }}</td>
                                <td class="px-4 py-3 text-stone-600">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-stone-600">PHP {{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-4 py-3 font-semibold text-stone-900">PHP {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($order->notes)
                <div class="mt-6 panel-muted px-4 py-4">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-stone-500">Notes</p>
                    <p class="mt-2 text-sm text-stone-700">{{ $order->notes }}</p>
                </div>
            @endif
        </section>

        <section class="space-y-6">
            <div class="panel p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-stone-500">Financial Summary</p>
                <div class="mt-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-stone-600">Order Total</span>
                        <span class="font-bold text-stone-900">PHP {{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-stone-600">Paid Amount</span>
                        <span class="font-bold text-stone-900">PHP {{ number_format($order->paid_amount, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-stone-600">Remaining Balance</span>
                        <span class="font-bold text-amber-700">PHP {{ number_format($order->remaining_balance, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="panel p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-stone-500">Payment History</p>
                <div class="mt-4 space-y-3">
                    @forelse ($order->payments as $payment)
                        <div class="panel-muted px-4 py-3">
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-semibold text-stone-900">PHP {{ number_format($payment->amount_paid, 2) }}</span>
                                <span class="badge {{ $payment->status === 'Paid' ? 'bg-emerald-100 text-emerald-700' : ($payment->status === 'Partial' ? 'bg-amber-100 text-amber-700' : 'bg-stone-200 text-stone-700') }}">{{ $payment->status }}</span>
                            </div>
                            <p class="mt-2 text-xs text-stone-500">{{ optional($payment->paid_at)->format('M d, Y h:i A') }}{{ $payment->reference_number ? ' • '.$payment->reference_number : '' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-500">No payment logs for this order yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
