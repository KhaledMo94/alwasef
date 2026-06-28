@extends('layouts.dashboard')

@section('title', __('Add purchase'))

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            min-height: 38px;
            padding: 4px 8px;
            border: 1px solid var(--bs-border-color, #dee2e6);
        }
    </style>
@endpush

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">{{ __('Add purchase') }}</h1>
            <p class="text-muted mb-0">{{ __('Select hotel and payment account, add products and quantities. Stock increases and the account is charged by purchase cost.') }}</p>
        </div>
        <a href="{{ route('dashboard.purchases.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('Purchases') }}
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('dashboard.purchases.store') }}" method="POST" id="purchase-form">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="hotel_id" class="form-label">{{ __('Hotel') }}</label>
                        <select name="hotel_id" id="hotel_id" class="form-select @error('hotel_id') is-invalid @enderror" required>
                            <option value="">{{ __('Select hotel') }}</option>
                            @foreach ($hotels as $hotel)
                                @php
                                    $hotelName = $hotel->getTranslation('name', app()->getLocale())
                                        ?: $hotel->getTranslation('name', config('app.fallback_locale', 'en'))
                                        ?: ('#'.$hotel->id);
                                @endphp
                                <option value="{{ $hotel->id }}" @selected(old('hotel_id') == $hotel->id)>{{ $hotelName }}</option>
                            @endforeach
                        </select>
                        @error('hotel_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="payment_account_id" class="form-label">{{ __('Payment account') }}</label>
                        <select name="payment_account_id" id="payment_account_id" class="form-select @error('payment_account_id') is-invalid @enderror" required>
                            <option value="">{{ __('Select payment account') }}</option>
                            @foreach ($paymentAccounts as $account)
                                @php
                                    $accountName = $account->getTranslation('name', app()->getLocale())
                                        ?: $account->getTranslation('name', config('app.fallback_locale', 'en'))
                                        ?: '—';
                                @endphp
                                <option value="{{ $account->id }}" data-balance="{{ (float) $account->balance }}" @selected(old('payment_account_id') == $account->id)>
                                    {{ $accountName }} ({{ __('Balance') }}: {{ number_format((float) $account->balance, 2) }})
                                </option>
                            @endforeach
                        </select>
                        @error('payment_account_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="card-title mb-0">{{ __('Products') }}</h5>
                    <p class="text-muted small mb-0">{{ __('Search and add lines. Each product can appear once.') }}</p>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm" id="add-line">
                    <i class="bi bi-plus-lg me-1"></i> {{ __('Add line') }}
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">{{ __('Product') }}</th>
                                <th style="width: 140px;">{{ __('Quantity') }}</th>
                                <th style="width: 56px;"></th>
                            </tr>
                        </thead>
                        <tbody id="lines-body">
                            <tr class="purchase-line">
                                <td class="ps-3">
                                    <select name="item_product_id[]" class="form-select product-select" data-placeholder="{{ __('Search product') }}"></select>
                                </td>
                                <td>
                                    <input type="number" name="item_quantity[]" class="form-control" min="1" max="999999" value="{{ old('item_quantity.0', 1) }}" required>
                                </td>
                                <td class="pe-3 text-end">
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-line" title="{{ __('Remove') }}" disabled>&times;</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                @error('items')
                    <div class="text-danger small px-3 pb-3">{{ $message }}</div>
                @enderror                 @error('items.*')
                    <div class="text-danger small px-3 pb-3">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" id="purchase-summary-card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">{{ __('Summary') }}</h5>
                <p class="text-muted small mb-0">{{ __('Live totals and payment check (client-side estimate).') }}</p>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-center">
                    <div class="col-6 col-md-3">
                        <div class="text-muted small text-uppercase fw-semibold">{{ __('Purchase cost') }}</div>
                        <div class="fs-5 fw-semibold" id="sum-purchase">—</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small text-uppercase fw-semibold">{{ __('At default price') }}</div>
                        <div class="fs-5 fw-semibold text-secondary" id="sum-sale">—</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small text-uppercase fw-semibold">{{ __('Account balance') }}</div>
                        <div class="fs-5 fw-semibold" id="display-balance">—</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small text-uppercase fw-semibold">{{ __('After purchase') }}</div>
                        <div class="fs-5 fw-semibold" id="sum-remaining">—</div>
                    </div>
                </div>
                <div id="summary-status" class="mt-3 small" role="status" aria-live="polite"></div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" id="purchase-submit">
                <i class="bi bi-check-lg me-1"></i> {{ __('Save purchase') }}
            </button>
            <a href="{{ route('dashboard.purchases.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchUrl = @json(route('dashboard.purchases.products-search'));
            const rtl = @json(\Illuminate\Support\Str::startsWith(app()->getLocale(), 'ar'));
            const msgs = {
                selectAccount: @json(__('Select a payment account to check availability.')),
                insufficient: @json(__('Insufficient balance: purchase cost exceeds this account balance.')),
                duplicate: @json(__('The same product appears on more than one line.')),
                incomplete: @json(__('Each line needs a product and a valid quantity.')),
                noProducts: @json(__('Select at least one product to purchase.')),
                ok: @json(__('Sufficient balance for this purchase.')),
            };

            function formatMoney(n) {
                if (n === null || n === undefined || isNaN(n)) {
                    return '—';
                }
                return Number(n).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function roundMoney(n) {
                return Math.round(Number(n) * 100) / 100;
            }

            function getRowProductData($select) {
                if (!$select.length || !$select.hasClass('select2-hidden-accessible')) {
                    return null;
                }
                const data = $select.select2('data');
                if (!data || !data.length || !data[0].id) {
                    return null;
                }
                const d = data[0];
                return {
                    id: String(d.id),
                    purchase_price: parseFloat(d.purchase_price) || 0,
                    default_price: parseFloat(d.default_price) || 0,
                };
            }

            function recalculateTotals() {
                let sumPurchase = 0;
                let sumSale = 0;
                const seenIds = [];
                let duplicate = false;
                let incomplete = false;
                let linesWithProduct = 0;

                $('#lines-body .purchase-line').each(function () {
                    const $row = $(this);
                    const $sel = $row.find('.product-select');
                    const qtyRaw = $row.find('input[name="item_quantity[]"]').val();
                    const qty = parseInt(qtyRaw, 10);
                    const hasQty = qtyRaw !== '' && !isNaN(qty) && qty >= 1;
                    const pdata = getRowProductData($sel);

                    if (pdata) {
                        if (!hasQty) {
                            incomplete = true;
                        } else {
                            linesWithProduct++;
                            if (seenIds.indexOf(pdata.id) !== -1) {
                                duplicate = true;
                            }
                            seenIds.push(pdata.id);
                            sumPurchase += pdata.purchase_price * qty;
                            sumSale += pdata.default_price * qty;
                        }
                    } else if (hasQty || $sel.val()) {
                        incomplete = true;
                    }
                });

                sumPurchase = roundMoney(sumPurchase);
                sumSale = roundMoney(sumSale);

                $('#sum-purchase').text(linesWithProduct ? formatMoney(sumPurchase) : '—');
                $('#sum-sale').text(linesWithProduct ? formatMoney(sumSale) : '—');

                const $acc = $('#payment_account_id');
                const $opt = $acc.find('option:selected');
                const balanceRaw = $opt.data('balance');
                const hasAccount = !!$opt.val();

                let balance = null;
                if (hasAccount && balanceRaw !== undefined && balanceRaw !== '') {
                    balance = parseFloat(balanceRaw);
                }

                if (hasAccount && balance !== null && !isNaN(balance)) {
                    $('#display-balance').text(formatMoney(balance));
                    const remaining = roundMoney(balance - sumPurchase);
                    $('#sum-remaining').text(formatMoney(remaining));
                    $('#sum-remaining').toggleClass('text-danger', remaining < 0);
                    $('#sum-remaining').toggleClass('text-success', remaining >= 0 && linesWithProduct > 0);
                } else {
                    $('#display-balance').text('—');
                    $('#sum-remaining').text('—').removeClass('text-danger text-success');
                }

                const $status = $('#summary-status');
                const $card = $('#purchase-summary-card');
                const $submit = $('#purchase-submit');
                const issues = [];

                if (!hasAccount) {
                    issues.push({ type: 'info', text: msgs.selectAccount });
                }
                if (duplicate) {
                    issues.push({ type: 'danger', text: msgs.duplicate });
                }
                if (incomplete) {
                    issues.push({ type: 'warning', text: msgs.incomplete });
                }
                if (linesWithProduct === 0) {
                    issues.push({ type: 'warning', text: msgs.noProducts });
                }
                if (hasAccount && balance !== null && linesWithProduct > 0 && sumPurchase > balance + 0.0001) {
                    issues.push({ type: 'danger', text: msgs.insufficient });
                }
                if (hasAccount && balance !== null && linesWithProduct > 0 && sumPurchase <= balance + 0.0001 && !duplicate && !incomplete) {
                    issues.push({ type: 'success', text: msgs.ok });
                }

                $status.empty();
                issues.forEach(function (issue) {
                    const cls = issue.type === 'danger' ? 'text-danger' : issue.type === 'warning' ? 'text-warning' : issue.type === 'success' ? 'text-success' : 'text-muted';
                    $status.append($('<div class="' + cls + ' mb-1"></div>').text(issue.text));
                });

                $card.removeClass('border-danger border-success');
                if (issues.some(function (i) { return i.type === 'danger'; })) {
                    $card.addClass('border border-danger');
                } else if (issues.some(function (i) { return i.type === 'success'; })) {
                    $card.addClass('border border-success');
                }

                const blockSubmit = duplicate || incomplete || (hasAccount && balance !== null && linesWithProduct > 0 && sumPurchase > balance + 0.0001) || linesWithProduct === 0;
                $submit.prop('disabled', !!blockSubmit);
            }

            function initProductSelect($select) {
                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }
                $select.select2({
                    ajax: {
                        url: searchUrl,
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return { q: params.term || '', page: params.page || 1 };
                        },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return {
                                results: data.results,
                                pagination: { more: data.pagination.more }
                            };
                        },
                        cache: true
                    },
                    placeholder: $select.data('placeholder') || '',
                    allowClear: true,
                    minimumInputLength: 0,
                    width: '100%',
                    dir: rtl ? 'rtl' : 'ltr'
                });
                $select.off('select2:select.purchaseSummary select2:clear.purchaseSummary')
                    .on('select2:select.purchaseSummary select2:clear.purchaseSummary', recalculateTotals);
            }

            function refreshRemoveButtons() {
                const rows = document.querySelectorAll('#lines-body .purchase-line');
                rows.forEach(function (row, index) {
                    const btn = row.querySelector('.btn-remove-line');
                    if (btn) {
                        btn.disabled = rows.length <= 1;
                    }
                });
            }

            $('#payment_account_id').on('change', recalculateTotals);

            $('#lines-body').on('input change', 'input[name="item_quantity[]"]', recalculateTotals);

            $('#lines-body .product-select').each(function () {
                initProductSelect($(this));
            });
            refreshRemoveButtons();
            recalculateTotals();

            document.getElementById('add-line').addEventListener('click', function () {
                const $row = $('<tr class="purchase-line">' +
                    '<td class="ps-3"><select name="item_product_id[]" class="form-select product-select" data-placeholder="{{ __('Search product') }}"></select></td>' +
                    '<td><input type="number" name="item_quantity[]" class="form-control" min="1" max="999999" value="1" required></td>' +
                    '<td class="pe-3 text-end"><button type="button" class="btn btn-outline-danger btn-sm btn-remove-line" title="{{ __('Remove') }}">&times;</button></td>' +
                    '</tr>');
                $('#lines-body').append($row);
                initProductSelect($row.find('.product-select'));
                refreshRemoveButtons();
                recalculateTotals();
            });

            document.getElementById('lines-body').addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-remove-line');
                if (!btn || btn.disabled) {
                    return;
                }
                const row = btn.closest('.purchase-line');
                const tbody = document.getElementById('lines-body');
                if (tbody.querySelectorAll('.purchase-line').length <= 1) {
                    return;
                }
                const $sel = $(row).find('.product-select');
                if ($sel.hasClass('select2-hidden-accessible')) {
                    $sel.select2('destroy');
                }
                row.remove();
                refreshRemoveButtons();
                recalculateTotals();
            });

            $('#purchase-form').on('submit', function (e) {
                if ($('#purchase-submit').prop('disabled')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endpush
