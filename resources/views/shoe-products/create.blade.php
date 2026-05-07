<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-600">New Inventory</p>
            <h2 class="text-3xl font-bold text-stone-900">Add Shoe Product</h2>
        </div>
    </x-slot>

    <section class="panel p-6">
        <form method="POST" action="{{ route('shoe-products.store') }}">
            @include('shoe-products._form', ['submitLabel' => 'Save Product'])
        </form>
    </section>
</x-app-layout>
