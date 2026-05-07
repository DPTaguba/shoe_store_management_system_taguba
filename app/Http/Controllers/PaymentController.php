<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $payments = Payment::with(['order.customer'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('order.customer', function ($customerQuery) use ($search): void {
                    $customerQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('reference_number', 'like', "%{$search}%");
            })
            ->latest('paid_at')
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', [
            'payments' => $payments,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('payments.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $order = Order::with('payments')->findOrFail($validated['order_id']);

        if ((float) $validated['amount_paid'] > $order->remaining_balance) {
            return back()->withErrors([
                'amount_paid' => 'Payment cannot exceed the remaining balance.',
            ])->withInput();
        }

        Payment::create([
            ...$validated,
            'paid_at' => $validated['paid_at'] ?? now(),
        ]);

        return redirect()->route('payments.index')->with('status', 'Payment recorded successfully.');
    }

    public function edit(Payment $payment): View
    {
        $payment->load('order');

        return view('payments.edit', $this->formData([
            'payment' => $payment,
        ]));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $order = Order::with('payments')->findOrFail($validated['order_id']);
        $remainingBalance = $order->remaining_balance + (float) $payment->amount_paid;

        if ((float) $validated['amount_paid'] > $remainingBalance) {
            return back()->withErrors([
                'amount_paid' => 'Payment cannot exceed the remaining balance.',
            ])->withInput();
        }

        $payment->update($validated);

        return redirect()->route('payments.index')->with('status', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('status', 'Payment deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(array $extra = []): array
    {
        return array_merge([
            'orders' => Order::with(['customer', 'payments'])->latest('order_date')->get(),
            'statuses' => ['Unpaid', 'Partial', 'Paid'],
        ], $extra);
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'order_id' => ['required', 'exists:orders,id'],
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'in:Unpaid,Partial,Paid'],
            'paid_at' => ['nullable', 'date'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
