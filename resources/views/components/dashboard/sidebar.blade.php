<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-wrapper">
            <div class="logo d-flex justify-content-center align-items-center overflow-hidden">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center justify-content-center w-100" style="min-height: 60px;">
                    <img src="{{ asset('images/wasef-logo.png') }}" alt="{{ config('app.name') }}" class="logo-img" style="max-width: 100%; max-height: 60px; width: auto; height: auto; object-fit: contain;">
                </a>
            </div>
            <button class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="Collapse Sidebar">
                <i class="bi bi-chevron-left"></i>
            </button>
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav-menu">
            @php
                $navCatalogOpen = request()->routeIs(
                    'dashboard.categories.*',
                    'dashboard.products.*',
                    'dashboard.variations.*',
                    'dashboard.banners.*',
                );
                $navServicesOpen = request()->routeIs(
                    'dashboard.service-categories.*',
                    'dashboard.services.*',
                );
                $navFinanceOpen = request()->routeIs(
                    'dashboard.expense-categories.*',
                    'dashboard.payment-accounts.*',
                    'dashboard.transactions.*',
                    'dashboard.purchases.*',
                    'dashboard.cash-registers.*',
                );
                $navSalesOpen = request()->routeIs(
                    'dashboard.orders.*',
                );
                $navStockOpen = request()->routeIs(
                    'dashboard.stocks.*',
                    'dashboard.open-stocks.*',
                    'dashboard.stock-adjustments.*',
                );
                $navHotelsOpen = request()->routeIs(
                    'dashboard.hotels.*',
                    'dashboard.hotel-products.*',
                    'dashboard.hotel-services.*',
                    'dashboard.hotel-moderators.*',
                    'dashboard.hotel-room-users.*',
                    'dashboard.deliveries.*',
                );
            @endphp

            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 nav-icon"></i>
                    <span class="nav-text">{{ __('Dashboard') }}</span>
                </a>
            </li>

            <li class="nav-group">
                <button type="button" class="nav-group-toggle w-100" data-bs-toggle="collapse" data-bs-target="#navGroupCatalog" aria-expanded="{{ $navCatalogOpen ? 'true' : 'false' }}" aria-controls="navGroupCatalog">
                    <span class="nav-group-toggle-text">{{ __('Catalog') }}</span>
                    <i class="bi bi-chevron-down nav-group-chevron" aria-hidden="true"></i>
                </button>
                <div id="navGroupCatalog" class="collapse {{ $navCatalogOpen ? 'show' : '' }}">
                    <ul class="nav-submenu">
                        <li>
                            <a href="{{ route('dashboard.categories.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.categories.*') ? 'active' : '' }}" title="{{ __('Categories') }}">
                                <i class="bi bi-folder2 nav-icon"></i>
                                <span class="nav-text">{{ __('Categories') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.products.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.products.*') ? 'active' : '' }}" title="{{ __('Products') }}">
                                <i class="bi bi-box-seam nav-icon"></i>
                                <span class="nav-text">{{ __('Products') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.variations.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.variations.*') ? 'active' : '' }}" title="{{ __('Variations') }}">
                                <i class="bi bi-sliders nav-icon"></i>
                                <span class="nav-text">{{ __('Variations') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.banners.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.banners.*') ? 'active' : '' }}" title="{{ __('Banners') }}">
                                <i class="bi bi-window-stack nav-icon"></i>
                                <span class="nav-text">{{ __('Banners') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-group">
                <button type="button" class="nav-group-toggle w-100" data-bs-toggle="collapse" data-bs-target="#navGroupServices" aria-expanded="{{ $navServicesOpen ? 'true' : 'false' }}" aria-controls="navGroupServices">
                    <span class="nav-group-toggle-text">{{ __('Service management') }}</span>
                    <i class="bi bi-chevron-down nav-group-chevron" aria-hidden="true"></i>
                </button>
                <div id="navGroupServices" class="collapse {{ $navServicesOpen ? 'show' : '' }}">
                    <ul class="nav-submenu">
                        <li>
                            <a href="{{ route('dashboard.service-categories.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.service-categories.*') ? 'active' : '' }}" title="{{ __('Service categories') }}">
                                <i class="bi bi-bookmarks nav-icon"></i>
                                <span class="nav-text">{{ __('Service categories') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.services.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.services.*') ? 'active' : '' }}" title="{{ __('Services') }}">
                                <i class="bi bi-grid nav-icon"></i>
                                <span class="nav-text">{{ __('Services') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-group">
                <button type="button" class="nav-group-toggle w-100" data-bs-toggle="collapse" data-bs-target="#navGroupFinance" aria-expanded="{{ $navFinanceOpen ? 'true' : 'false' }}" aria-controls="navGroupFinance">
                    <span class="nav-group-toggle-text">{{ __('Finance') }}</span>
                    <i class="bi bi-chevron-down nav-group-chevron" aria-hidden="true"></i>
                </button>
                <div id="navGroupFinance" class="collapse {{ $navFinanceOpen ? 'show' : '' }}">
                    <ul class="nav-submenu">
                        <li>
                            <a href="{{ route('dashboard.expense-categories.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.expense-categories.*') ? 'active' : '' }}" title="{{ __('Expense categories') }}">
                                <i class="bi bi-cash-stack nav-icon"></i>
                                <span class="nav-text">{{ __('Expense categories') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.payment-accounts.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.payment-accounts.*') ? 'active' : '' }}" title="{{ __('Payment accounts') }}">
                                <i class="bi bi-wallet2 nav-icon"></i>
                                <span class="nav-text">{{ __('Payment accounts') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.transactions.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.transactions.*') ? 'active' : '' }}" title="{{ __('Transactions') }}">
                                <i class="bi bi-arrow-left-right nav-icon"></i>
                                <span class="nav-text">{{ __('Transactions') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.cash-registers.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.cash-registers.*') ? 'active' : '' }}" title="{{ __('Cash registers') }}">
                                <i class="bi bi-cash-stack nav-icon"></i>
                                <span class="nav-text">{{ __('Cash registers') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.purchases.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.purchases.*') ? 'active' : '' }}" title="{{ __('Purchases') }}">
                                <i class="bi bi-bag-check nav-icon"></i>
                                <span class="nav-text">{{ __('Purchases') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-group">
                <button type="button" class="nav-group-toggle w-100" data-bs-toggle="collapse" data-bs-target="#navGroupStock" aria-expanded="{{ $navStockOpen ? 'true' : 'false' }}" aria-controls="navGroupStock">
                    <span class="nav-group-toggle-text">{{ __('Stock') }}</span>
                    <i class="bi bi-chevron-down nav-group-chevron" aria-hidden="true"></i>
                </button>
                <div id="navGroupStock" class="collapse {{ $navStockOpen ? 'show' : '' }}">
                    <ul class="nav-submenu">
                        <li>
                            <a href="{{ route('dashboard.stocks.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.stocks.index') ? 'active' : '' }}" title="{{ __('Stock overview') }}">
                                <i class="bi bi-graph-up nav-icon"></i>
                                <span class="nav-text">{{ __('Stock overview') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.stocks.export') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.stocks.export', 'dashboard.stocks.export.download') ? 'active' : '' }}" title="{{ __('Stock management') }}">
                                <i class="bi bi-sliders2 nav-icon"></i>
                                <span class="nav-text">{{ __('Stock management') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.open-stocks.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.open-stocks.index') ? 'active' : '' }}" title="{{ __('Opening stocks') }}">
                                <i class="bi bi-clipboard-data nav-icon"></i>
                                <span class="nav-text">{{ __('Opening stocks') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.open-stocks.import') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.open-stocks.import', 'dashboard.open-stocks.import-template') ? 'active' : '' }}" title="{{ __('Import opening stock') }}">
                                <i class="bi bi-upload nav-icon"></i>
                                <span class="nav-text">{{ __('Import opening stock') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.stock-adjustments.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.stock-adjustments.*') ? 'active' : '' }}" title="{{ __('Stock adjustments') }}">
                                <i class="bi bi-dash-circle nav-icon"></i>
                                <span class="nav-text">{{ __('Stock adjustments') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-group">
                <button type="button" class="nav-group-toggle w-100" data-bs-toggle="collapse" data-bs-target="#navGroupSales" aria-expanded="{{ $navSalesOpen ? 'true' : 'false' }}" aria-controls="navGroupSales">
                    <span class="nav-group-toggle-text">{{ __('Sales department') }}</span>
                    <i class="bi bi-chevron-down nav-group-chevron" aria-hidden="true"></i>
                </button>
                <div id="navGroupSales" class="collapse {{ $navSalesOpen ? 'show' : '' }}">
                    <ul class="nav-submenu">
                        <li>
                            <a href="{{ route('dashboard.orders.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.orders.*') ? 'active' : '' }}" title="{{ __('Orders') }}">
                                <i class="bi bi-receipt nav-icon"></i>
                                <span class="nav-text">{{ __('Orders') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-group">
                <button type="button" class="nav-group-toggle w-100" data-bs-toggle="collapse" data-bs-target="#navGroupHotels" aria-expanded="{{ $navHotelsOpen ? 'true' : 'false' }}" aria-controls="navGroupHotels">
                    <span class="nav-group-toggle-text">{{ __('Hotel management') }}</span>
                    <i class="bi bi-chevron-down nav-group-chevron" aria-hidden="true"></i>
                </button>
                <div id="navGroupHotels" class="collapse {{ $navHotelsOpen ? 'show' : '' }}">
                    <ul class="nav-submenu">
                        <li>
                            <a href="{{ route('dashboard.hotels.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.hotels.*') ? 'active' : '' }}" title="{{ __('Hotels') }}">
                                <i class="bi bi-building nav-icon"></i>
                                <span class="nav-text">{{ __('Hotels') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.hotel-products.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.hotel-products.*') ? 'active' : '' }}" title="{{ __('Hotel products') }}">
                                <i class="bi bi-list-check nav-icon"></i>
                                <span class="nav-text">{{ __('Hotel products') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.hotel-services.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.hotel-services.*') ? 'active' : '' }}" title="{{ __('Hotel services') }}">
                                <i class="bi bi-gear-wide-connected nav-icon"></i>
                                <span class="nav-text">{{ __('Hotel services') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.hotel-moderators.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.hotel-moderators.*') ? 'active' : '' }}" title="{{ __('Hotel moderators') }}">
                                <i class="bi bi-person-badge nav-icon"></i>
                                <span class="nav-text">{{ __('Hotel moderators') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.hotel-room-users.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.hotel-room-users.*') ? 'active' : '' }}" title="{{ __('Hotel Rooms') }}">
                                <i class="bi bi-door-open nav-icon"></i>
                                <span class="nav-text">{{ __('Hotel Rooms') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.deliveries.index') }}" class="nav-link nav-link-child {{ request()->routeIs('dashboard.deliveries.*') ? 'active' : '' }}" title="{{ __('Delivery users') }}">
                                <i class="bi bi-truck nav-icon"></i>
                                <span class="nav-text">{{ __('Delivery users') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Dashboard Link (All Roles) --}}
            {{-- <li class="nav-item">
                @if ($userRole === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 nav-icon"></i>
                        <span class="nav-text">{{ __('Dashboard') }}</span>
                    </a>
                @elseif ($userRole === 'restaurant_manager')
                    <a href="{{ route('restaurant.dashboard') }}" class="nav-link {{ request()->routeIs('restaurant.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 nav-icon"></i>
                        <span class="nav-text">{{ __('Dashboard') }}</span>
                    </a>
                @elseif ($userRole === 'branch_employee')
                    <a href="{{ route('branch.dashboard') }}" class="nav-link {{ request()->routeIs('branch.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 nav-icon"></i>
                        <span class="nav-text">{{ __('Dashboard') }}</span>
                    </a>
                @endif
            </li> --}}

            {{-- Admin Only Menu Items --}}
            {{-- @if ($userRole === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.restaurants.index') }}" class="nav-link {{ request()->routeIs('admin.restaurants.*') ? 'active' : '' }}">
                        <i class="bi bi-shop nav-icon"></i>
                        <span class="nav-text">{{ __('Restaurants') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam nav-icon"></i>
                        <span class="nav-text">{{ __('Orders') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.deliveries.index') }}" class="nav-link {{ request()->routeIs('admin.deliveries.*') ? 'active' : '' }}">
                        <i class="bi bi-truck nav-icon"></i>
                        <span class="nav-text">{{ __('Deliveries') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.admins.index') }}" class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                        <i class="bi bi-people nav-icon"></i>
                        <span class="nav-text">{{ __('Admins') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text nav-icon"></i>
                        <span class="nav-text">{{ __('Reports') }}</span>
                    </a>
                </li>
            @endif --}}

            {{-- Restaurant Manager Menu Items --}}
            {{-- @if ($userRole === 'restaurant_manager')
                <li class="nav-item">
                    <a href="{{ route('restaurant.orders.index') }}" class="nav-link {{ request()->routeIs('restaurant.orders.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam nav-icon"></i>
                        <span class="nav-text">{{ __('Orders') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('restaurant.branches.index') }}" class="nav-link {{ request()->routeIs('restaurant.branches.*') ? 'active' : '' }}">
                        <i class="bi bi-shop nav-icon"></i>
                        <span class="nav-text">{{ __('Branches') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('restaurant.employees.index') }}" class="nav-link {{ request()->routeIs('restaurant.employees.*') ? 'active' : '' }}">
                        <i class="bi bi-people nav-icon"></i>
                        <span class="nav-text">{{ __('Branch Employees') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('restaurant.reports.index') }}" class="nav-link {{ request()->routeIs('restaurant.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text nav-icon"></i>
                        <span class="nav-text">{{ __('Reports') }}</span>
                    </a>
                </li>
            @endif --}}

            {{-- Branch Employee Menu Items --}}
            {{-- @if ($userRole === 'branch_employee')
                <li class="nav-item">
                    <a href="{{ route('branch.orders.index') }}" class="nav-link {{ request()->routeIs('branch.orders.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam nav-icon"></i>
                        <span class="nav-text">{{ __('Orders') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('branch.reports.index') }}" class="nav-link {{ request()->routeIs('branch.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text nav-icon"></i>
                        <span class="nav-text">{{ __('Reports') }}</span>
                    </a>
                </li>
            @endif --}}

            {{-- Profile Link (All Roles) --}}
            {{-- <li class="nav-item">
                <a href="{{ route('dashboard.profile') }}" class="nav-link {{ request()->routeIs('dashboard.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-circle nav-icon"></i>
                    <span class="nav-text">{{ __('Profile') }}</span>
                </a>
            </li> --}}
        </ul>
    </nav>

    {{-- Sidebar Footer with User Type --}}
    {{-- <div class="sidebar-footer">
        <div class="sidebar-user-info">
            <div class="sidebar-user-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="sidebar-user-details">
                <div class="sidebar-user-name">{{ $user->name }}</div>
                <div class="sidebar-user-email fs-6">
                    <small class="text-muted">
                        {{ $user->restaurant?->name  }}
                        {{ $user->branch? $user->branch->restaurant->name . ' - ' . $user->branch->name : '' }}
                    </small>
                </div>
                <div class="sidebar-user-type">
                    @php
                        $roleLabels = [
                            'admin' => __('Admin'),
                            'restaurant_manager' => __('Restaurant Manager'),
                            'branch_employee' => __('Branch Employee'),
                            'delivery' => __('Delivery Driver'),
                        ];
                        $roleLabel = $roleLabels[$userRole] ?? ucfirst($userRole);
                    @endphp
                    <i class="bi bi-person-badge me-1"></i>
                    <span>{{ $roleLabel }}</span>
                </div>
            </div>
        </div>
    </div> --}}
</aside>
