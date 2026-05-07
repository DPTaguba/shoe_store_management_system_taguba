<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-600">Revise Transaction</p>
            <h2 class="text-3xl font-bold text-stone-900">Edit Order #{{ $order->id }}</h2>
        </div>
    </x-slot>

    <section class="panel p-6">
        <form method="POST" action="{{ route('orders.update', $order) }}">
            @method('PUT')
            @include('orders._form', ['submitLabel' => 'Update Order'])
        </form>
    </section>
</x-app-layout>
