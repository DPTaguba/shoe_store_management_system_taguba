<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-600">Module Three</p>
                <h2 class="text-3xl font-bold text-stone-900">Payment Management</h2>
            </div>
            <a href="{{ route('payments.create') }}" class="btn-primary">Record Payment</a>
        </div>
    </x-slot>

    <section class="panel p-6">
        <form method="GET" action="{{ route('payments.index') }}" class="mb-6 flex flex-col gap-3 lg:flex-row">
            <input type="text" name="search" value="{{ $search }}" class="field-input" placeholder="Search by customer email, name, or reference number">
            <button type="submit" class="btn-primary">Search</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-stone-50 text-stone-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Order</th>
                        <th class="px-6 py-4 font-semibold">Customer</th>
                        <th class="px-6 py-4 font-semibold">Amount</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Paid At</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-stone-900">#{{ $payment->order_id }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-stone-900">{{ $payment->order->customer->name }}</p>
                                <p class="text-xs text-stone-500">{{ $payment->reference_number ?: 'No reference number' }}</p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-stone-900">PHP {{ number_format($payment->amount_paid, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="badge {{ $payment->status === 'Paid' ? 'bg-emerald-100 text-emerald-700' : ($payment->status === 'Partial' ? 'bg-amber-100 text-amber-700' : 'bg-stone-200 text-stone-700') }}">
                                    {{ $payment->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-stone-600">{{ optional($payment->paid_at)->format('M d, Y h:i A') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('payments.edit', $payment) }}" class="btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment log?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-stone-500">No payment records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $payments->links() }}
        </div>
    </section>
</x-app-layout>
