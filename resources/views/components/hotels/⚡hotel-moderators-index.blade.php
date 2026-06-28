<?php

use App\Services\UserService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    /** @var array<int, array{id: int, name: string}> */
    public array $hotelOptions = [];

    public string $search = '';

    /** @var string '' | 'active' | 'inactive' */
    public string $status = '';

    /** @var string '' = all hotels */
    public string $hotelId = '';

    public function mount(array $hotels = []): void
    {
        $this->hotelOptions = $hotels;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingHotelId(): void
    {
        $this->resetPage();
    }

    public function submitSearch(): void
    {
        // Live search via wire:model.live
    }

    public function render()
    {
        $userService = app(UserService::class);
        $hotelFilter = $this->hotelId !== '' ? (int) $this->hotelId : null;
        $statusFilter = $this->status !== '' ? $this->status : null;

        $users = $userService->paginate(
            10,
            ['ModeratedHotel'],
            [],
            $this->search,
            $hotelFilter,
            null,
            $statusFilter,
            'hotelModerator'
        );

        return view('components.hotels.⚡hotel-moderators-index', [
            'users' => $users,
            'hotelOptions' => $this->hotelOptions,
        ]);
    }
};
?>

<div>
    <div
        class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Hotel moderators') }}</h1>
            <p class="text-muted mb-0">{{ __('Users assigned to moderate hotels.') }}</p>
        </div>
        <a href="{{ route('dashboard.hotel-moderators.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add moderator') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="#" wire:submit.prevent="submitSearch">
                <div class="row g-2">
                    <div class="col-12">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0"
                                placeholder="{{ __('Search by name or email') }}" aria-label="{{ __('Search') }}"
                                wire:key="hotel-moderators-search-input" wire:model.live.debounce.500ms="search"
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg">
                        <select class="form-select" wire:model.live="hotelId" aria-label="{{ __('Hotel') }}">
                            <option value="">{{ __('All hotels') }}</option>
                            @foreach ($hotelOptions as $hotel)
                                <option value="{{ $hotel['id'] }}">{{ $hotel['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-lg">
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

    @if ($users->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 56px;">{{ __('User') }}</th>
                                <th>{{ __('Name') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Email') }}</th>
                                <th class="d-none d-lg-table-cell">{{ __('Hotel') }}</th>
                                <th style="width: 90px;">{{ __('Status') }}</th>
                                <th class="text-end" style="width: 160px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr wire:key="moderator-{{ $user->id }}">
                                    <td>
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-semibold small"
                                            style="width: 40px; height: 40px;">
                                            {{ $user->initials() }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-dark">{{ $user->name }}</span>
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted small">
                                        {{ $user->email }}
                                    </td>
                                    <td class="d-none d-lg-table-cell">
                                        @if ($user->ModeratedHotel)
                                            <a href="{{ route('dashboard.hotels.show', $user->ModeratedHotel) }}"
                                                class="text-decoration-none text-muted">
                                                {{ $user->ModeratedHotel->getTranslation('name', app()->getLocale()) ?: $user->ModeratedHotel->getTranslation('name', config('app.fallback_locale')) ?: '—' }}
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ ($user->status ?? 'active') === 'active' ? 'success' : 'secondary' }}">
                                            {{ ($user->status ?? 'active') === 'active' ? __('Active') : __('Inactive') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            @if ($user->ModeratedHotel)
                                                <a href="{{ route('dashboard.hotels.show', $user->ModeratedHotel) }}"
                                                    class="btn btn-outline-secondary" title="{{ __('View hotel') }}">
                                                    <i class="bi bi-building"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('dashboard.hotel-moderators.edit', $user) }}"
                                                class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if ($user->id !== auth()->id())
                                                <button type="button" class="btn btn-outline-danger" title="{{ __('Delete') }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteHotelModeratorModal-{{ $user->id }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('dashboard.hotel-moderators.destroy', $user) }}"
                                                method="POST" class="d-none" id="delete-moderator-form-{{ $user->id }}">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <div class="modal fade" id="deleteHotelModeratorModal-{{ $user->id }}"
                                                tabindex="-1"
                                                aria-labelledby="deleteHotelModeratorModalLabel-{{ $user->id }}"
                                                aria-hidden="true" wire:ignore>
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deleteHotelModeratorModalLabel-{{ $user->id }}">
                                                                {{ __('Delete moderator') }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="{{ __('Close') }}"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            {{ __('Are you sure you want to delete this hotel moderator? Their account will be removed.') }}
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                            <button type="submit" form="delete-moderator-form-{{ $user->id }}"
                                                                class="btn btn-danger">{{ __('Delete') }}</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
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
                        {{ __('Showing :from-:to of :total', ['from' => $users->firstItem() ?? 0, 'to' => $users->lastItem() ?? 0, 'total' => $users->total()]) }}
                    </div>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-people fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No hotel moderators') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Assign users to hotels as moderators to see them here.') }}
                </p>
            </div>
        </div>
    @endif
</div>
