<div wire:poll.30s class="mx-auto max-w-5xl">
    <x-ui.page-header :title="__('Dashboard')" :subtitle="__(\"Today's performance, updated automatically.\")" />

    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat :label="__('Sales today')" value="${{ number_format($totalSales, 2) }}" icon="home" />
        <x-ui.stat :label="__('Receipts today')" value="{{ $receiptCount }}" icon="clipboard" />
        <x-ui.stat :label="__('Orders awaiting approval')" value="{{ $pendingOrders }}" icon="sliders" />
    </div>

    @if ($shopBreakdown !== null)
        <div class="mt-6">
            <h2 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('By shop') }}</h2>

            <x-ui.card class="overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Shop') }}</th>
                            <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Receipts') }}</th>
                            <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Sales') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($shopBreakdown as $shop)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $shop->name }}</td>
                                <td class="px-4 py-3 text-right text-slate-700">{{ $shop->receipt_count }}</td>
                                <td class="px-4 py-3 text-right text-slate-900">${{ number_format($shop->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10">
                                    <x-ui.empty-state icon="home" :title="__('No sales yet today')" :description="__('Receipts will appear here as shops ring up sales.')" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </x-ui.card>
        </div>
    @endif
</div>
