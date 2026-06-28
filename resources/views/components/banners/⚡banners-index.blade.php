<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Services\BannerService;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    public function updatingSearch($value): void
    {
        $this->resetPage();
    }

    /**
     * No-op to prevent form submit (Enter key) from causing full page reload.
     */
    public function submitSearch(): void
    {
        // Search is already handled by wire:model.live.debounce
    }

    public function render()
    {
        $bannerService = app(BannerService::class);
        $banners = $bannerService->paginate(10, ['bannerable'], [], $this->search);

        return view('components.banners.⚡banners-index', compact('banners'));
    }
};
?>

<div>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
            <h1 class="h5 mb-0">{{ __('Banners') }}</h1>
            <span class="text-muted small d-none d-sm-inline">—
                {{ __('View all promotional banners, their titles and descriptions.') }}</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <form class="d-flex" role="search" method="get" action="#" style="min-width: 180px;"
                wire:submit.prevent="submitSearch">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 py-2"><i class="bi bi-search text-muted"></i></span>
                    <input type="text"
                        class="form-control border-start-0 py-2"
                        placeholder="{{ __('Search banners...') }}"
                        aria-label="{{ __('Search') }}"
                        wire:key="banners-search-input"
                        wire:model.live.debounce.500ms="search"
                        autocomplete="off">
                </div>
            </form>
            <a href="{{ route('dashboard.banners.create') }}" class="btn btn-primary btn-sm flex-shrink-0">
                <i class="bi bi-plus-lg me-1"></i>{{ __('Add Banner') }}
            </a>
        </div>
    </div>

    @if ($banners->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 120px;" class="ps-3">{{ __('Image') }}</th>
                                <th>{{ __('Title') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Description') }}</th>
                                <th>{{ __('Linked To') }}</th>
                                <th class="text-center" style="width: 100px;">{{ __('Status') }}</th>
                                <th class="text-end pe-3" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($banners as $banner)
                                <tr>
                                    <td class="ps-3">
                                        @if ($banner->image)
                                            <img src="{{ $banner->image }}" alt="" class="rounded border shadow-sm"
                                                style="width: 100px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted shadow-sm"
                                                style="width: 100px; height: 60px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @foreach (config('app.application_locales') as $locale)
                                            <div class="mb-1 d-flex align-items-center gap-2">
                                                <span class="badge bg-primary">
                                                    {{ $locale['name'] }}
                                                </span>
                                                <a href="{{ route('dashboard.banners.show', $banner) }}"
                                                    class="fw-semibold text-decoration-none text-dark">
                                                    {{ $banner->getTranslation('name', $locale['code']) ?: '—' }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted small">
                                        @foreach (config('app.application_locales') as $locale)
                                            <div class="mb-1 d-flex align-items-start gap-2">
                                                <span class="badge bg-primary" style="min-width: 60px; text-align: center;">
                                                    {{ $locale['name'] }}
                                                </span>
                                                <a href="{{ route('dashboard.banners.show', $banner) }}"
                                                    class="fw-semibold text-decoration-none text-dark">
                                                    {{ Str::limit(strip_tags($banner->getTranslation('description', $locale['code'])), 40) ?: '—' }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($banner->bannerable)
                                            <div class="small">
                                                <span class="text-muted">{{ class_basename($banner->bannerable_type) }}:</span><br>
                                                <span class="fw-bold">{{ $banner->bannerable->name }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($banner->status === 'active')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                {{ __('Active') }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                                                {{ __('Inactive') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.banners.show', $banner) }}"
                                                class="btn btn-outline-secondary" title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.banners.edit', $banner) }}"
                                                class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger"
                                                title="{{ __('Delete') }}" data-bs-toggle="modal"
                                                data-bs-target="#deleteBannerModal-{{ $banner->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        {{-- Delete form + modal per row --}}
                                        <form action="{{ route('dashboard.banners.destroy', $banner) }}"
                                            method="POST" class="d-none" id="delete-form-{{ $banner->id }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <div class="modal fade" id="deleteBannerModal-{{ $banner->id }}"
                                            tabindex="-1"
                                            aria-labelledby="deleteBannerModalLabel-{{ $banner->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="deleteBannerModalLabel-{{ $banner->id }}">
                                                            {{ __('Delete Banner') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="{{ __('Close') }}"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        {{ __('Are you sure you want to delete this banner? This action cannot be undone.') }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" form="delete-form-{{ $banner->id }}"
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
                        {{ __('Showing :from-:to of :total', ['from' => $banners->firstItem() ?? 0, 'to' => $banners->lastItem() ?? 0, 'total' => $banners->total()]) }}
                    </div>
                    <div>
                        {{ $banners->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-window-stack fs-1 text-muted"></i>
                </div>
                <h5 class="mb-2">{{ __('No banners yet') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Banners will appear here when you add them.') }}
                </p>
                <a href="{{ route('dashboard.banners.create') }}" class="btn btn-primary mt-4 btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> {{ __('Add your first banner') }}
                </a>
            </div>
        </div>
    @endif
</div>
