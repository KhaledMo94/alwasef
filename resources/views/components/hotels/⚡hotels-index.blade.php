<?php

use App\Services\HotelService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    /** @var string '' = all, 'active', 'inactive' */
    public string $status = '';

    public function updatingSearch($value): void
    {
        $this->resetPage();
    }

    public function updatingStatus($value): void
    {
        $this->resetPage();
    }

    public function submitSearch(): void
    {
        // Search is already handled by wire:model.live.debounce
    }

    public function render()
    {
        $hotelService = app(HotelService::class);
        $statusFilter = $this->status !== '' ? $this->status : null;
        $hotels = $hotelService->paginate(10, [], [], $this->search, $statusFilter);

        return view('components.hotels.⚡hotels-index', compact('hotels'));
    }
};
?>

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Hotels') }}</h1>
            <p class="text-muted mb-0">{{ __('View all hotels.') }}</p>
        </div>
        <a href="{{ route('dashboard.hotels.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add Hotel') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="#" wire:submit.prevent="submitSearch">
                <div class="row g-2">
                    <div class="col-12">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0"
                                placeholder="{{ __('Search by name or description') }}"
                                aria-label="{{ __('Search') }}"
                                wire:key="hotels-search-input"
                                wire:model.live.debounce.500ms="search"
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <select class="form-select" wire:model.live="status" aria-label="{{ __('Activity') }}">
                            <option value="">{{ __('All statuses') }}</option>
                            <option value="active">{{ __('Active') }}</option>
                            <option value="inactive">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if ($hotels->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">{{ __('Image') }}</th>
                                <th>{{ __('Name') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Description') }}</th>
                                <th style="width: 90px;">{{ __('Status') }}</th>
                                <th class="d-none d-lg-table-cell">{{ __('Address') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hotels as $hotel)
                                <tr>
                                    <td>
                                        @if ($hotel->image)
                                            <img src="{{ $hotel->image }}" alt="" class="rounded"
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted"
                                                style="width: 50px; height: 50px;">
                                                <i class="bi bi-building"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('dashboard.hotels.show', $hotel) }}"
                                            class="fw-semibold text-decoration-none text-dark">
                                            {{ $hotel->getTranslation('name', app()->getLocale()) ?: $hotel->getTranslation('name', config('app.fallback_locale')) ?: '—' }}
                                        </a>
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted small">
                                        {{ \Illuminate\Support\Str::limit($hotel->getTranslation('description', app()->getLocale()) ?: $hotel->getTranslation('description', config('app.fallback_locale')) ?: '', 60) }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $hotel->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ $hotel->status === 'active' ? __('Active') : __('Inactive') }}
                                        </span>
                                    </td>
                                    <td class="d-none d-lg-table-cell small text-muted">
                                        {{ \Illuminate\Support\Str::limit($hotel->address ?? '—', 40) }}
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.hotels.show', $hotel) }}"
                                                class="btn btn-outline-secondary" title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.hotels.edit', $hotel) }}"
                                                class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger"
                                                title="{{ __('Delete') }}" data-bs-toggle="modal"
                                                data-bs-target="#deleteHotelModal-{{ $hotel->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('dashboard.hotels.destroy', $hotel) }}"
                                            method="POST" class="d-none" id="delete-form-{{ $hotel->id }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <div class="modal fade" id="deleteHotelModal-{{ $hotel->id }}"
                                            tabindex="-1"
                                            aria-labelledby="deleteHotelModalLabel-{{ $hotel->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="deleteHotelModalLabel-{{ $hotel->id }}">
                                                            {{ __('Delete Hotel') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="{{ __('Close') }}"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ __('Are you sure you want to delete this hotel? This action cannot be undone.') }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" form="delete-form-{{ $hotel->id }}"
                                                            class="btn btn-danger">{{ __('Delete') }}</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-3">
                <div class="d-flex justify-content-between align-items-center flex-column flex-md-row gap-2">
                    <div class="text-muted extra-small">
                        {{ __('Showing :from-:to of :total', ['from' => $hotels->firstItem() ?? 0, 'to' => $hotels->lastItem() ?? 0, 'total' => $hotels->total()]) }}
                    </div>
                    <div>
                        {{ $hotels->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-building fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No hotels yet') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Hotels will appear here when you add them.') }}
                </p>
            </div>
        </div>
    @endif
</div>
