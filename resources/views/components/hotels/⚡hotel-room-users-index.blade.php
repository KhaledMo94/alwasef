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
        //
    }

    public function render()
    {
        $userService = app(UserService::class);
        $hotelFilter = $this->hotelId !== '' ? (int) $this->hotelId : null;
        $statusFilter = $this->status !== '' ? $this->status : null;

        $users = $userService->paginate(
            10,
            ['RoomOfHotel'],
            [],
            $this->search,
            null,
            $hotelFilter,
            $statusFilter,
            'hotelRoom'
        );

        return view('components.hotels.⚡hotel-room-users-index', [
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
            <h1 class="h3 mb-1">{{ __('Hotel Rooms') }}</h1>
            <p class="text-muted mb-0">{{ __('Guests or accounts linked to a hotel room.') }}</p>
        </div>
        <a href="{{ route('dashboard.hotel-room-users.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add Hotel Room') }}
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
                                placeholder="{{ __('Search by name, email or room') }}" aria-label="{{ __('Search') }}"
                                wire:key="hotel-room-users-search-input" wire:model.live.debounce.500ms="search"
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
                                <th class="d-none d-md-table-cell">{{ __('Room') }}</th>
                                <th style="width: 90px;">{{ __('Status') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr wire:key="room-user-{{ $user->id }}">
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
                                    <td class="d-none d-lg-table-cell text-muted small">
                                        @if ($user->RoomOfHotel)
                                            {{ $user->RoomOfHotel->getTranslation('name', app()->getLocale()) ?: $user->RoomOfHotel->getTranslation('name', config('app.fallback_locale')) ?: '—' }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <span class="badge bg-light text-dark border">{{ $user->room_number ?? '—' }}</span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ ($user->status ?? 'active') === 'active' ? 'success' : 'secondary' }}">
                                            {{ ($user->status ?? 'active') === 'active' ? __('Active') : __('Inactive') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.hotel-room-users.edit', $user) }}"
                                                class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if ($user->id !== auth()->id())
                                                <button type="button" class="btn btn-outline-danger" title="{{ __('Delete') }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteHotelRoomUserModal-{{ $user->id }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('dashboard.hotel-room-users.destroy', $user) }}"
                                                method="POST" class="d-none" id="delete-room-user-form-{{ $user->id }}">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <div class="modal fade" id="deleteHotelRoomUserModal-{{ $user->id }}"
                                                tabindex="-1"
                                                aria-labelledby="deleteHotelRoomUserModalLabel-{{ $user->id }}"
                                                aria-hidden="true" wire:ignore>
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deleteHotelRoomUserModalLabel-{{ $user->id }}">
                                                                {{ __('Delete Hotel Room') }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="{{ __('Close') }}"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            {{ __('Are you sure you want to delete this Hotel Room? The account will be removed.') }}
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                            <button type="submit" form="delete-room-user-form-{{ $user->id }}"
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
                    <i class="bi bi-door-open fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No Hotel Rooms yet') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Add Hotel Rooms to link guest accounts to hotels and room numbers.') }}
                </p>
            </div>
        </div>
    @endif
</div>
