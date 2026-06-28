<?php

use App\Models\CashRegister;
use App\Models\User;
use App\Services\CashRegisterService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;

    /** @var string '' = all */
    public string $deliveryId = '';

    /** @var string '' = all, open, closed */
    public string $status = '';

    public function updatingDeliveryId(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $deliveryFilter = $this->deliveryId !== '' ? (int) $this->deliveryId : null;
        $statusFilter = $this->status !== '' ? $this->status : null;

        $rows = app(CashRegisterService::class)->paginate(
            10,
            ['deliveryUser'],
            ['transactions'],
            $deliveryFilter,
            $statusFilter,
        );

        $deliveryIds = CashRegister::query()
            ->whereNotNull('delivery_id')
            ->distinct()
            ->pluck('delivery_id');

        $filterDeliveries = $deliveryIds->isEmpty()
            ? collect()
            : User::query()->whereIn('id', $deliveryIds)->orderBy('name')->get();

        return view('components.cash-registers.⚡cash-registers-index', compact(
            'rows',
            'filterDeliveries',
        ));
    }
};
?>

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Cash registers') }}</h1>
            <p class="text-muted mb-0">{{ __('Cash register sessions, newest first. Filter by delivery man and status.') }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label small text-muted text-uppercase fw-semibold mb-1">{{ __('Delivery man') }}</label>
                    <select class="form-select" wire:model.live="deliveryId" aria-label="{{ __('Delivery man') }}">
                        <option value="">{{ __('All delivery men') }}</option>
                        @foreach ($filterDeliveries as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label small text-muted text-uppercase fw-semibold mb-1">{{ __('Status') }}</label>
                    <select class="form-select" wire:model.live="status" aria-label="{{ __('Status') }}">
                        <option value="">{{ __('All') }}</option>
                        <option value="open">{{ __('Open') }}</option>
                        <option value="closed">{{ __('Closed') }}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if ($rows->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>{{ __('Delivery man') }}</th>
                                <th class="text-end">{{ __('Opening') }}</th>
                                <th class="text-end">{{ __('Closing') }}</th>
                                <th>{{ __('Opened') }}</th>
                                <th>{{ __('Closed') }}</th>
                                <th class="text-end">{{ __('Transactions') }}</th>
                                <th class="pe-3">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr wire:key="cash-register-{{ $row->id }}">
                                    <td class="ps-3 text-muted">{{ $row->id }}</td>
                                    <td>{{ $row->deliveryUser?->name ?? '—' }}</td>
                                    <td class="text-end">{{ number_format((float) $row->opening_balance, 2) }}</td>
                                    <td class="text-end">{{ number_format((float) $row->closing_balance, 2) }}</td>
                                    <td class="text-muted small">{{ $row->open_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') ?? '—' }}</td>
                                    <td class="text-muted small">{{ $row->close_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') ?? '—' }}</td>
                                    <td class="text-end">{{ $row->transactions_count }}</td>
                                    <td class="pe-3">
                                        @if ($row->is_open)
                                            <span class="badge bg-success">{{ __('Open') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('Closed') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-top-0 py-3">
                {{ $rows->links() }}
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-cash-stack fs-1 d-block mb-3 opacity-50"></i>
                <p class="mb-0">{{ __('No cash registers match the selected filters.') }}</p>
            </div>
        </div>
    @endif
</div>

