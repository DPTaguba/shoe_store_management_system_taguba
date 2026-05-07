<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShoeProduct;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', [
            'orders' => Order::with(['customer', 'items.shoeProduct', 'payments'])
                ->latest('order_date')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('orders.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated): void {
            $products = $this->productsForItems($validated['items']);
            $preparedItems = $this->prepareItems($validated['items'], $products);

            $order = Order::create([
                'user_id' => $validated['user_id'],
                'order_date' => $validated['order_date'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'total_amount' => $preparedItems->sum('subtotal'),
            ]);

            $order->items()->createMany($preparedItems->all());
            $this->applyStockAdjustments($preparedItems, decrement: true);
        });

        return redirect()->route('orders.index')->with('status', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'items.shoeProduct', 'payments']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        $order->load('items');

        return view('orders.edit', $this->formData([
            'order' => $order,
        ]));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated, $order): void {
            $order->load('items');
            $this->restoreOrderStock($order);

            $products = $this->productsForItems($validated['items']);
            $preparedItems = $this->prepareItems($validated['items'], $products);

            $order->update([
                'user_id' => $validated['user_id'],
                'order_date' => $validated['order_date'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'total_amount' => $preparedItems->sum('subtotal'),
            ]);

            $order->items()->delete();
            $order->items()->createMany($preparedItems->all());
            $this->applyStockAdjustments($preparedItems, decrement: true);
        });

        return redirect()->route('orders.index')->with('status', 'Order updated successfully.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order): void {
            $order->load('items');
            $this->restoreOrderStock($order);
            $order->delete();
        });

        return redirect()->route('orders.index')->with('status', 'Order deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(array $extra = []): array
    {
        return array_merge([
            'customers' => User::orderBy('name')->get(),
            'products' => ShoeProduct::orderBy('name')->get(),
            'statuses' => ['Pending', 'Shipped', 'Delivered'],
        ], $extra);
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'order_date' => ['required', 'date'],
            'status' => ['required', 'in:Pending,Shipped,Delivered'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.shoe_product_id' => ['required', 'distinct', 'exists:shoe_products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return \Illuminate\Support\Collection<int, \App\Models\ShoeProduct>
     */
    private function productsForItems(array $items): Collection
    {
        $productIds = collect($items)->pluck('shoe_product_id')->all();

        return ShoeProduct::whereIn('id', $productIds)->get()->keyBy('id');
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @param  \Illuminate\Support\Collection<int|string, \App\Models\ShoeProduct>  $products
     * @return \Illuminate\Support\Collection<int, array<string, int|float>>
     */
    private function prepareItems(array $items, Collection $products): Collection
    {
        return collect($items)->map(function (array $item) use ($products): array {
            /** @var \App\Models\ShoeProduct|null $product */
            $product = $products->get($item['shoe_product_id']);

            if (! $product) {
                throw ValidationException::withMessages([
                    'items' => 'One of the selected products could not be found.',
                ]);
            }

            if ($product->stock_quantity < (int) $item['quantity']) {
                throw ValidationException::withMessages([
                    'items' => "Insufficient stock for {$product->name}.",
                ]);
            }

            $unitPrice = (float) $product->price;
            $quantity = (int) $item['quantity'];

            return [
                'shoe_product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $quantity * $unitPrice,
            ];
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<int, array<string, int|float>>  $items
     */
    private function applyStockAdjustments(Collection $items, bool $decrement): void
    {
        $items->each(function (array $item) use ($decrement): void {
            $product = ShoeProduct::findOrFail($item['shoe_product_id']);
            $stockChange = (int) $item['quantity'];

            $product->update([
                'stock_quantity' => $decrement
                    ? $product->stock_quantity - $stockChange
                    : $product->stock_quantity + $stockChange,
            ]);
        });
    }

    private function restoreOrderStock(Order $order): void
    {
        $items = $order->items->map(fn ($item): array => [
            'shoe_product_id' => $item->shoe_product_id,
            'quantity' => $item->quantity,
        ]);

        $this->applyStockAdjustments($items, decrement: false);
    }
}
