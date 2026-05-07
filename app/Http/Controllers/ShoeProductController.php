<?php

namespace App\Http\Controllers;

use App\Models\ShoeProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShoeProductController extends Controller
{
    public function index(): View
    {
        return view('shoe-products.index', [
            'products' => ShoeProduct::orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('shoe-products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        ShoeProduct::create($validated);

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product added successfully.');
    }

    public function edit(ShoeProduct $shoeProduct): View
    {
        return view('shoe-products.edit', [
            'shoeProduct' => $shoeProduct,
        ]);
    }

    public function update(Request $request, ShoeProduct $shoeProduct): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $shoeProduct->update($validated);

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product updated successfully.');
    }

    public function destroy(ShoeProduct $shoeProduct): RedirectResponse
    {
        $shoeProduct->delete();

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'size' => ['required', 'numeric', 'min:1', 'max:20'],
            'color' => ['required', 'string', 'max:255'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ];
    }
}
