<?php

use App\Models\Hotel;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use App\Services\OrderService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;

    public string $search = '';
    public string $status = '';
    public string $type = '';
    public string $hotelId = '';
    public string $userId = '';
    public string $deliveryId = '';
    public string $serviceId = '';
    public string $dateFrom = '';
    public string $dateTo = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }
    public function updatingType(): void { $this->resetPage(); }
    public function updatingHotelId(): void { $this->resetPage(); }
    public function updatingUserId(): void { $this->resetPage(); }
    public function updatingDeliveryId(): void { $this->resetPage(); }
    public function updatingServiceId(): void { $this->resetPage(); }
    public function updatingDateFrom(): void { $this->resetPage(); }
    public function updatingDateTo(): void { $this->resetPage(); }

    public function render()
    {
        $rows = app(OrderService::class)->paginate(
            10,
            ['hotel', 'user', 'deliveryUser', 'service'],
            ['items'],
            $this->hotelId !== '' ? (int) $this->hotelId : null,
            $this->userId !== '' ? (int) $this->userId : null,
            $this->status !== '' ? $this->status : null,
            $this->type !== '' ? $this->type : null,
            $this->deliveryId !== '' ? (int) $this->deliveryId : null,
            $this->serviceId !== '' ? (int) $this->serviceId : null,
            $this->search,
            $this->dateFrom !== '' ? $this->dateFrom : null,
            $this->dateTo !== '' ? $this->dateTo : null,
        );

        $hotelIds = Order::query()->whereNotNull('hotel_id')->distinct()->pluck('hotel_id');
        $userIds = Order::query()->whereNotNull('user_id')->distinct()->pluck('user_id');
        $deliveryIds = Order::query()->whereNotNull('delivery_id')->distinct()->pluck('delivery_id');
        $serviceIds = Order::query()->whereNotNull('service_id')->distinct()->pluck('service_id');

        $hotels = $hotelIds->isEmpty() ? collect() : Hotel::query()->whereIn('id', $hotelIds)->orderBy('id')->get();
        $users = $userIds->isEmpty() ? collect() : User::query()->whereIn('id', $userIds)->orderBy('name')->get();
        $deliveries = $deliveryIds->isEmpty() ? collect() : User::query()->whereIn('id', $deliveryIds)->orderBy('name')->get();
        $services = $serviceIds->isEmpty() ? collect() : Service::query()->whereIn('id', $serviceIds)->orderBy('id')->get();

        return view('components.orders.⚡orders-index', compact('rows', 'hotels', 'users', 'deliveries', 'services'));
    }
};
?>

@php
    $locale = app()->getLocale();
    $fallback = config('app.fallback_locale', 'en');
@endphp

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Orders') }}</h1>
            <p class="text-muted mb-0">{{ __('Sales orders with full filter options.') }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-12 col-lg-4">
                    <input type="text" class="form-control" wire:model.live.debounce.400ms="search"
                        placeholder="{{ __('Search by id, room, delivery name') }}">
                </div>
                <div class="col-6 col-lg-2">
                    <select class="form-select" wire:model.live="status">
                        <option value="">{{ __('All statuses') }}</option>
                        @foreach (\App\Models\Order::STATUSES as $orderStatus)
                            <option value="{{ $orderStatus }}">{{ ucfirst($orderStatus) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select class="form-select" wire:model.live="type">
                        <option value="">{{ __('All types') }}</option>
                        @foreach (\App\Models\Order::TYPES as $orderType)
                            <option value="{{ $orderType }}">{{ ucfirst($orderType) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select class="form-select" wire:model.live="hotelId">
                        <option value="">{{ __('All hotels') }}</option>
                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel->id }}">
                                {{ $hotel->getTranslation('name', $locale) ?: $hotel->getTranslation('name', $fallback) ?: ('#'.$hotel->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select class="form-select" wire:model.live="userId">
                        <option value="">{{ __('All users') }}</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <select class="form-select" wire:model.live="deliveryId">
                        <option value="">{{ __('All deliveries') }}</option>
                        @foreach ($deliveries as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <select class="form-select" wire:model.live="serviceId">
                        <option value="">{{ __('All services') }}</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->getTranslation('name', $locale) ?: $service->getTranslation('name', $fallback) ?: ('#'.$service->id) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <input type="date" class="form-control" wire:model.live="dateFrom" />
                </div>
                <div class="col-6 col-lg-3">
                    <input type="date" class="form-control" wire:model.live="dateTo" />
                </div>
            </div>
        </div>
    </div>

    @if($rows->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Hotel') }}</th>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Delivery') }}</th>
                            <th>{{ __('Service') }}</th>
                            <th class="text-end">{{ __('Cost') }}</th>
                            <th class="text-end">{{ __('Total') }}</th>
                            <th class="text-end">{{ __('Items') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="pe-3">{{ __('Created') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($rows as $row)
                            <tr wire:key="order-{{ $row->id }}">
                                <td class="ps-3 text-muted">{{ $row->id }}</td>
                                <td>{{ ucfirst($row->type) }}</td>
                                <td>{{ $row->hotel?->getTranslation('name', $locale) ?: $row->hotel?->getTranslation('name', $fallback) ?: '—' }}</td>
                                <td>{{ $row->user?->name ?? '—' }}</td>
                                <td>{{ $row->deliveryUser?->name ?? ($row->delivery_name ?? '—') }}</td>
                                <td>{{ $row->service?->getTranslation('name', $locale) ?: $row->service?->getTranslation('name', $fallback) ?: '—' }}</td>
                                <td class="text-end">{{ number_format((float) $row->cost, 2) }}</td>
                                <td class="text-end">{{ number_format((float) $row->total, 2) }}</td>
                                <td class="text-end">{{ $row->items_count }}</td>
                                <td><span class="badge bg-secondary">{{ ucfirst($row->status) }}</span></td>
                                <td class="pe-3 text-muted small">{{ $row->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}</td>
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
                <i class="bi bi-receipt fs-1 d-block mb-3 opacity-50"></i>
                <p class="mb-0">{{ __('No orders match the selected filters.') }}</p>
            </div>
        </div>
    @endif
</div>

