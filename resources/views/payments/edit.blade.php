<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-600">Adjust Payment</p>
            <h2 class="text-3xl font-bold text-stone-900">Edit Payment #{{ $payment->id }}</h2>
        </div>
    </x-slot>

    <section class="panel p-6">
        <form method="POST" action="{{ route('payments.update', $payment) }}">
            @method('PUT')
            @include('payments._form', ['submitLabel' => 'Update Payment'])
        </form>
    </section>
</x-app-layout>
