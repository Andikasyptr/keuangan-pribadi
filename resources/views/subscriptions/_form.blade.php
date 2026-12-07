@php
    $input = 'block w-full rounded-lg border-slate-300 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500';
    $label = 'mb-1.5 block text-sm font-medium text-slate-700';
    $cycle = old('billing_cycle', $subscription->billing_cycle?->value ?? 'monthly');
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="{{ $label }}">Nama langganan</label>
        <input id="name" name="name" value="{{ old('name', $subscription->name) }}" required autofocus
               placeholder="Contoh: Netflix, Internet rumah" class="{{ $input }} @error('name') border-rose-400 @enderror">
        @error('name')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="amount" class="{{ $label }}">Nominal (Rp)</label>
            <input id="amount" name="amount" inputmode="numeric" value="{{ old('amount', $subscription->amount) }}" required
                   placeholder="54000" class="{{ $input }} @error('amount') border-rose-400 @enderror">
            @error('amount')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="billing_cycle" class="{{ $label }}">Siklus tagihan</label>
            <select id="billing_cycle" name="billing_cycle" class="{{ $input }}">
                @foreach (\App\Enums\BillingCycle::cases() as $c)
                    <option value="{{ $c->value }}" @selected($cycle === $c->value)>{{ $c->label() }}</option>
                @endforeach
            </select>
            @error('billing_cycle')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="next_billing_date" class="{{ $label }}">Tagih berikutnya</label>
            <input id="next_billing_date" type="date" name="next_billing_date" required
                   value="{{ old('next_billing_date', optional($subscription->next_billing_date)->format('Y-m-d')) }}"
                   class="{{ $input }} @error('next_billing_date') border-rose-400 @enderror">
            @error('next_billing_date')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="category" class="{{ $label }}">Kategori <span class="font-normal text-slate-400">(opsional)</span></label>
            <input id="category" name="category" value="{{ old('category', $subscription->category) }}"
                   placeholder="Hiburan, Utilitas…" class="{{ $input }}">
            @error('category')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="status" class="{{ $label }}">Status</label>
            <select id="status" name="status" class="{{ $input }}">
                @foreach (\App\Models\Subscription::STATUSES as $value => $text)
                    <option value="{{ $value }}" @selected(old('status', $subscription->status) === $value)>{{ $text }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="remind_days_before" class="{{ $label }}">Ingatkan (hari sebelum)</label>
            <input id="remind_days_before" type="number" min="0" max="30" name="remind_days_before" required
                   value="{{ old('remind_days_before', $subscription->remind_days_before) }}" class="{{ $input }}">
            @error('remind_days_before')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="notes" class="{{ $label }}">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
        <textarea id="notes" name="notes" rows="3" class="{{ $input }}">{{ old('notes', $subscription->notes) }}</textarea>
        @error('notes')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center gap-4 pt-1">
        <button type="submit"
                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Simpan
        </button>
        <a href="{{ $cancelUrl ?? route('subscriptions.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
    </div>
</div>