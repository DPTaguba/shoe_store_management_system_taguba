<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-600">Process Transaction</p>
            <h2 class="text-3xl font-bold text-stone-900">Record Payment</h2>
        </div>
    </x-slot>

    <section class="panel p-6">
        <form method="POST" action="{{ route('payments.store') }}">
            @include('payments._form', ['submitLabel' => 'Save Payment'])
        </form>
    </section>
</x-app-layout>
