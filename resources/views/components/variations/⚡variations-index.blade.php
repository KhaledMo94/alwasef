<?php

use App\Services\VariationService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function submitSearch(): void
    {
        //
    }

    public function render()
    {
        $variations = app(VariationService::class)->paginate(10, ['options'], ['options'], $this->search);

        return view('components.variations.⚡variations-index', compact('variations'));
    }
};
?>

@php
    $locales = config('app.application_locales', []);
@endphp

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Variations') }}</h1>
            <p class="text-muted mb-0">{{ __('Search by name, description, or option in any language (case insensitive).') }}</p>
        </div>
        <a href="{{ route('dashboard.variations.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add variation') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="#" wire:submit.prevent="submitSearch">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0"
                        placeholder="{{ __('Search…') }}"
                        aria-label="{{ __('Search') }}"
                        wire:key="variations-search"
                        wire:model.live.debounce.400ms="search"
                        autocomplete="off">
                </div>
            </form>
        </div>
    </div>

    @if ($variations->count())
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th class="d-none d-lg-table-cell">{{ __('Description') }}</th>
                                <th>{{ __('Options') }}</th>
                                <th class="text-end" style="width: 140px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($variations as $variation)
                                <tr wire:key="variation-{{ $variation->id }}">
                                    <td>
                                        @foreach ($locales as $locale)
                                            <span class="badge bg-primary text-uppercase">{{ $locale['code'] }}</span>
                                            <a href="{{ route('dashboard.variations.show', $variation) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $variation->getTranslation('name', $locale['code']) }}
                                            </a>
                                            @if (! $loop->last)
                                                <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="d-none d-lg-table-cell text-muted small">
                                        @foreach ($locales as $locale)
                                            <span class="badge bg-secondary text-uppercase">{{ $locale['code'] }}</span>
                                            {{ \Illuminate\Support\Str::limit($variation->getTranslation('description', $locale['code']) ?? '', 80) ?: '—' }}
                                            @if (! $loop->last)
                                                <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $variation->options_count }}</span>
                                        @if ($variation->options->isNotEmpty())
                                            <div class="small text-muted mt-1">
                                                @foreach ($variation->options->take(4) as $option)
                                                    <span class="badge bg-secondary-subtle text-dark me-1 mb-1">
                                                        {{ $option->getTranslation('name', app()->getLocale()) ?: $option->getTranslation('name', 'en') }}
                                                    </span>
                                                @endforeach
                                                @if ($variation->options->count() > 4)
                                                    <span class="text-muted">+{{ $variation->options->count() - 4 }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('dashboard.variations.show', $variation) }}" class="btn btn-outline-secondary" title="{{ __('View') }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.variations.edit', $variation) }}" class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" title="{{ __('Delete') }}" data-bs-toggle="modal" data-bs-target="#deleteVariationModal-{{ $variation->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('dashboard.variations.destroy', $variation) }}" method="POST" class="d-none" id="delete-variation-form-{{ $variation->id }}">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <div class="modal fade" id="deleteVariationModal-{{ $variation->id }}" tabindex="-1" aria-labelledby="deleteVariationModalLabel-{{ $variation->id }}" aria-hidden="true" wire:ignore>
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteVariationModalLabel-{{ $variation->id }}">{{ __('Delete variation') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ __('Are you sure you want to delete this variation and all its options? This action cannot be undone.') }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" form="delete-variation-form-{{ $variation->id }}" class="btn btn-danger">{{ __('Delete') }}</button>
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
                    <div class="text-muted small">
                        {{ __('Showing :from-:to of :total', ['from' => $variations->firstItem() ?? 0, 'to' => $variations->lastItem() ?? 0, 'total' => $variations->total()]) }}
                    </div>
                    <div>
                        {{ $variations->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-sliders fs-1 text-muted d-block mb-3"></i>
                <h5 class="mb-2">{{ __('No variations found') }}</h5>
                <p class="text-muted mb-3">
                    @if ($search !== '')
                        {{ __('Try a different search or clear the search box.') }}
                    @else
                        {{ __('Create your first variation type (e.g. Color, Size).') }}
                    @endif
                </p>
                @if ($search === '')
                    <a href="{{ route('dashboard.variations.create') }}" class="btn btn-primary">{{ __('Add variation') }}</a>
                @endif
            </div>
        </div>
    @endif
</div>
