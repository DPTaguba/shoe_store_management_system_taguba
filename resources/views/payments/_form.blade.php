@csrf

<div class="grid gap-6 lg:grid-cols-2">
    <div class="lg:col-span-2">
        <label for="order_id" class="field-label">Order</label>
        <select id="order_id" name="order_id" class="field-input" required>
            <option value="">Select order</option>
            @foreach ($orders as $orderOption)
                <option value="{{ $orderOption->id }}" @selected(old('order_id', $payment->order_id ?? '') == $orderOption->id)>
                    Order #{{ $orderOption->id }} - {{ $orderOption->customer->name }} - Balance PHP {{ number_format($orderOption->remaining_balance, 2) }}
                </option>
            @endforeach
        </select>
        @error('order_id') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="amount_paid" class="field-label">Amount Paid</label>
        <input id="amount_paid" name="amount_paid" type="number" step="0.01" min="0.01" value="{{ old('amount_paid', $payment->amount_paid ?? '') }}" class="field-input" required>
        @error('amount_paid') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="field-label">Payment Status</label>
        <select id="status" name="status" class="field-input" required>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $payment->status ?? 'Partial') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="paid_at" class="field-label">Payment Date</label>
        <input id="paid_at" name="paid_at" type="datetime-local" value="{{ old('paid_at', isset($payment) && $payment->paid_at ? $payment->paid_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" class="field-input">
        @error('paid_at') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="reference_number" class="field-label">Reference Number</label>
        <input id="reference_number" name="reference_number" type="text" value="{{ old('reference_number', $payment->reference_number ?? '') }}" class="field-input">
        @error('reference_number') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="lg:col-span-2">
        <label for="notes" class="field-label">Notes</label>
        <textarea id="notes" name="notes" rows="4" class="field-input">{{ old('notes', $payment->notes ?? '') }}</textarea>
        @error('notes') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('payments.index') }}" class="btn-secondary">Cancel</a>
</div>
