@php
    $locales = config('app.application_locales', []);
    $localeCodes = collect($locales)->pluck('code')->filter()->values()->all();
    $defaultOptionName = collect($localeCodes)->mapWithKeys(fn ($code) => [$code => ''])->all();
    /**
     * @var array<int, array{id?: int|null, name?: array<string, string>}>|null $options
     */
    $options = $options ?? old('options', [['name' => $defaultOptionName]]);
    if ($options === []) {
        $options = [['name' => $defaultOptionName]];
    }
    $rtlLocales = ['ar', 'ur'];
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="card-title mb-0">{{ __('Options') }}</h5>
            <p class="text-muted small mb-0">{{ __('Values for this variation in each language.') }}</p>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary" id="add-variation-option">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add option') }}
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="variation-options-table" data-locale-codes='@json($localeCodes)'>
                <thead class="table-light">
                    <tr>
                        @foreach ($locales as $locale)
                            <th>
                                <span class="fi fi-{{ $locale['flag'] }} me-1" aria-hidden="true"></span>
                                {{ $locale['name'] }}
                            </th>
                        @endforeach
                        <th class="text-end" style="width: 80px;">{{ __('Remove') }}</th>
                    </tr>
                </thead>
                <tbody id="variation-options-body">
                    @foreach ($options as $index => $option)
                        <tr class="variation-option-row">
                            @foreach ($locales as $locale)
                                @php $code = $locale['code']; @endphp
                                <td>
                                    @if ($loop->first && ! empty($option['id']))
                                        <input type="hidden" name="options[{{ $index }}][id]" value="{{ $option['id'] }}">
                                    @endif
                                    <input type="text"
                                        name="options[{{ $index }}][name][{{ $code }}]"
                                        data-locale="{{ $code }}"
                                        value="{{ old('options.'.$index.'.name.'.$code, data_get($option, 'name.'.$code)) }}"
                                        class="form-control form-control-sm @error('options.'.$index.'.name.'.$code) is-invalid @enderror"
                                        required maxlength="255"
                                        @if (in_array($code, $rtlLocales, true)) dir="rtl" @endif
                                        autocomplete="off">
                                    @error('options.'.$index.'.name.'.$code)
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </td>
                            @endforeach
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-variation-option" title="{{ __('Remove option') }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @error('options')
            <div class="text-danger small px-3 pb-3">{{ $message }}</div>
        @enderror
    </div>
</div>

<template id="variation-option-row-template">
    <tr class="variation-option-row">
        @foreach ($locales as $locale)
            @php $code = $locale['code']; @endphp
            <td>
                <input type="text"
                    data-locale="{{ $code }}"
                    class="form-control form-control-sm"
                    required maxlength="255"
                    @if (in_array($code, $rtlLocales, true)) dir="rtl" @endif
                    autocomplete="off">
            </td>
        @endforeach
        <td class="text-end">
            <button type="button" class="btn btn-sm btn-outline-danger remove-variation-option" title="{{ __('Remove option') }}">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    </tr>
</template>

@once
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
    @endpush

    @push('scripts')
    <script>
        (function () {
            var table = document.getElementById('variation-options-table');
            var body = document.getElementById('variation-options-body');
            var template = document.getElementById('variation-option-row-template');
            var addBtn = document.getElementById('add-variation-option');

            if (!table || !body || !template || !addBtn) {
                return;
            }

            var localeCodes = [];
            try {
                localeCodes = JSON.parse(table.dataset.localeCodes || '[]');
            } catch (e) {
                localeCodes = [];
            }

            function reindexRows() {
                body.querySelectorAll('.variation-option-row').forEach(function (row, index) {
                    var idInput = row.querySelector('input[name*="[id]"]');
                    if (idInput) {
                        idInput.setAttribute('name', 'options[' + index + '][id]');
                    }

                    localeCodes.forEach(function (code) {
                        var input = row.querySelector('[data-locale="' + code + '"]');
                        if (input) {
                            input.setAttribute('name', 'options[' + index + '][name][' + code + ']');
                        }
                    });
                });
            }

            function bindRemoveButtons(scope) {
                (scope || document).querySelectorAll('.remove-variation-option').forEach(function (btn) {
                    if (btn.dataset.bound === '1') {
                        return;
                    }
                    btn.dataset.bound = '1';
                    btn.addEventListener('click', function () {
                        var rows = body.querySelectorAll('.variation-option-row');
                        if (rows.length <= 1) {
                            return;
                        }
                        btn.closest('tr').remove();
                        reindexRows();
                    });
                });
            }

            addBtn.addEventListener('click', function () {
                var clone = template.content.cloneNode(true);
                body.appendChild(clone);
                reindexRows();
                bindRemoveButtons(body.lastElementChild);
            });

            bindRemoveButtons(body);
        })();
    </script>
    @endpush
@endonce
