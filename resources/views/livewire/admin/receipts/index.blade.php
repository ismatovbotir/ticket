<div class="mx-auto max-w-4xl">
    <x-ui.page-header :title="__('Receipts')" :subtitle="__('Sales receipts pushed in from shop POS terminals.')" />

    <div class="mt-4">
        <x-ui.select wire:model.live="locationId" class="sm:w-64">
            <option value="">{{ __('All shops') }}</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}">{{ $location->name }} ({{ $location->code }})</option>
            @endforeach
        </x-ui.select>
    </div>

    {{-- Mobile card list --}}
    <div class="mt-4 space-y-3 md:hidden">
        @forelse ($receipts as $receipt)
            <x-ui.card class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-medium text-slate-900">{{ $receipt->location->name }}</p>
                        <p class="text-sm text-slate-500">{{ $receipt->pos->name ?? '—' }} &middot; {{ $receipt->external_receipt_no ?? __('No ref') }}</p>
                        <p class="text-sm text-slate-500">{{ $receipt->sold_at->format('M j, Y H:i') }} &middot; {{ __(':count item(s)', ['count' => $receipt->items->count()]) }}</p>
                    </div>
                    <p class="whitespace-nowrap font-medium text-slate-900">${{ number_format($receipt->total_amount, 2) }}</p>
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty-state icon="clipboard" :title="__('No receipts found')" />
        @endforelse
    </div>

    {{-- Desktop table --}}
    <x-ui.card class="mt-4 hidden overflow-hidden md:block">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Shop') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Register') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Reference') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Sold at') }}</th>
                    <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Items') }}</th>
                    <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Total') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($receipts as $receipt)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $receipt->location->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $receipt->pos->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $receipt->external_receipt_no ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $receipt->sold_at->format('M j, Y H:i') }}</td>
                        <td class="px-4 py-3 text-right text-slate-700">{{ $receipt->items->count() }}</td>
                        <td class="px-4 py-3 text-right text-slate-900">${{ number_format($receipt->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10">
                            <x-ui.empty-state icon="clipboard" :title="__('No receipts found')" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4">
        {{ $receipts->links() }}
    </div>
</div>
