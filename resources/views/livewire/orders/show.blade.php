<div class="mx-auto max-w-2xl">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold tracking-tight text-slate-900">{{ __('Order #:id', ['id' => $order->id]) }}</h1>
        <x-ui.badge :color="$order->status->color()">{{ $order->status->label() }}</x-ui.badge>
    </div>

    <x-ui.card class="mt-4 divide-y divide-slate-100 p-4 text-sm text-slate-700">
        <div class="grid grid-cols-2 gap-1 pb-3">
            <p class="text-slate-500">{{ __('From') }}</p>
            <p class="text-right font-medium text-slate-900">{{ $order->sourceLocation->name }}</p>
            <p class="text-slate-500">{{ __('To') }}</p>
            <p class="text-right font-medium text-slate-900">{{ $order->destinationLocation->name }}</p>
        </div>

        <div class="space-y-1.5 py-3 text-slate-500">
            <p>{{ __('Created by :name on :date', ['name' => $order->creator->name, 'date' => $order->created_at->format('M j, Y H:i')]) }}</p>

            @if ($order->approver)
                <p>
                    @if ($order->status->value === 'rejected')
                        {{ __('Rejected by :name on :date', ['name' => $order->approver->name, 'date' => $order->approved_at->format('M j, Y H:i')]) }}
                    @else
                        {{ __('Approved by :name on :date', ['name' => $order->approver->name, 'date' => $order->approved_at->format('M j, Y H:i')]) }}
                    @endif
                </p>
            @endif

            @if ($order->fulfiller)
                <p>{{ __('Fulfilled by :name on :date', ['name' => $order->fulfiller->name, 'date' => $order->fulfilled_at->format('M j, Y H:i')]) }}</p>
            @endif
        </div>

        @if ($order->rejected_reason)
            <p class="py-3 text-red-700">{{ $order->rejected_reason }}</p>
        @endif

        @if ($order->notes)
            <p class="py-3 text-slate-500">{{ $order->notes }}</p>
        @endif
    </x-ui.card>

    <x-ui.card class="mt-4 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Product') }}</th>
                    <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Requested') }}</th>
                    <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Fulfilled') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($order->items as $item)
                    <tr>
                        <td class="px-4 py-3 text-slate-900">{{ $item->product->name }} <span class="text-slate-400">({{ $item->product->sku }})</span></td>
                        <td class="px-4 py-3 text-right text-slate-700">{{ $item->quantity_requested }}</td>
                        <td class="px-4 py-3 text-right text-slate-700">{{ $item->quantity_fulfilled ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4 flex flex-wrap gap-2">
        @can('approve', $order)
            @if ($order->status->value === 'pending_approval')
                <x-ui.button wire:click="approve">
                    <x-icon name="check-circle" class="size-4" /> {{ __('Approve') }}
                </x-ui.button>
                <x-ui.button variant="danger" wire:click="$set('showRejectForm', true)">
                    <x-icon name="x-circle" class="size-4" /> {{ __('Reject') }}
                </x-ui.button>
            @endif
        @endcan

        @can('fulfill', $order)
            @if ($order->status->value === 'approved')
                <x-ui.button wire:click="fulfill">{{ __('Fulfill') }}</x-ui.button>
            @endif
        @endcan

        @can('cancel', $order)
            @if (in_array($order->status->value, ['pending_approval', 'approved']))
                <x-ui.button variant="secondary" wire:click="cancel" wire:confirm="{{ __('Cancel this order?') }}">{{ __('Cancel order') }}</x-ui.button>
            @endif
        @endcan
    </div>

    @if ($showRejectForm)
        <x-ui.card class="mt-4 p-4">
            <x-ui.label>{{ __('Reason for rejection') }}</x-ui.label>
            <x-ui.textarea wire:model="rejectedReason" rows="3" />
            <x-ui.error for="rejectedReason" />

            <div class="mt-3 flex gap-2">
                <x-ui.button variant="danger-solid" wire:click="reject">{{ __('Confirm rejection') }}</x-ui.button>
                <x-ui.button variant="ghost" wire:click="$set('showRejectForm', false)">{{ __('Cancel') }}</x-ui.button>
            </div>
        </x-ui.card>
    @endif
</div>
