<?php

use App\Models\ServiceCategory;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public int $serviceCategoryId;

    public function mount(int $serviceCategoryId): void
    {
        $this->serviceCategoryId = $serviceCategoryId;
    }

    public function render()
    {
        $serviceCategory = ServiceCategory::query()->withCount('services')->findOrFail($this->serviceCategoryId);
        $services = $serviceCategory->services()->latest()->paginate(10);

        return view('components.service-categories.⚡service-category-services', [
            'serviceCategory' => $serviceCategory,
            'services' => $services,
        ]);
    }
};
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="card-title mb-0">{{ __('Services in this category') }}</h5>
        <span class="text-muted small">{{ __(':from–:to of :total', ['from' => $services->firstItem() ?? 0, 'to' => $services->lastItem() ?? 0, 'total' => $services->total()]) }}</span>
    </div>
    <div class="card-body p-0">
        @if ($services->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-grid fs-1"></i>
                <p class="mb-2 mt-2">{{ __('No services in this category yet.') }}</p>
                <a href="{{ route('dashboard.services.create', ['service_category_id' => $serviceCategory->id]) }}" class="btn btn-sm btn-primary">{{ __('Add service') }}</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">{{ __('Image') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th class="d-none d-md-table-cell">{{ __('Description') }}</th>
                            <th class="text-center">{{ __('Status') }}</th>
                            <th class="text-end" style="width: 120px;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            <tr>
                                <td>
                                    @if ($service->image ?? null)
                                        <img src="{{ $service->image }}" alt="" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('dashboard.services.show', $service) }}" class="fw-semibold text-decoration-none text-dark">
                                        {{ $service->getTranslation('name', app()->getLocale()) ?: $service->getTranslation('name', config('app.fallback_locale')) ?: '—' }}
                                    </a>
                                </td>
                                <td class="d-none d-md-table-cell text-muted small">
                                    {{ \Illuminate\Support\Str::limit($service->getTranslation('description', app()->getLocale()) ?: $service->getTranslation('description', config('app.fallback_locale')) ?: '', 60) }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ ($service->status ?? 'active') === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ($service->status ?? 'active') === 'active' ? __('Active') : __('Inactive') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('dashboard.services.show', $service) }}" class="btn btn-outline-secondary" title="{{ __('View') }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('dashboard.services.edit', $service) }}" class="btn btn-outline-primary" title="{{ __('Edit') }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($services->hasPages())
                <div class="card-footer bg-transparent border-0 pt-2">
                    {{ $services->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
