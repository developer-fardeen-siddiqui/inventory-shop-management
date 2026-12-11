@php

    $menus = [

        // ========================================
        // General
        // ========================================

        'GENERAL' => [

            [
                'title' => 'Dashboard',
                'icon' => 'bi-speedometer2',
                'url' => 'admin.dashboard.index',
            ],

            [
                'title' => 'User Management',
                'icon' => 'bi-people',
                'children' => [
                    'admin.role.index' => 'Roles',
                    'admin.permission.index' => 'Permissions',
                    'admin.users.index' => 'Users',
                ],
            ],

        ],

        // ========================================
        // Inventory
        // ========================================

        'INVENTORY' => [

            [
                'title' => 'Products',
                'icon' => 'bi-box-seam',
                'children' => [
                    'products' => 'Product List',
                    'products/create' => 'Add Product',
                    'products/import' => 'Import Products',
                    'barcodes' => 'Print Barcode',
                ],
            ],

            [
                'title' => 'Product Masters',
                'icon' => 'bi-layers',
                'children' => [
                    'categories' => 'Categories',
                    'sub-categories' => 'Sub Categories',
                    'brands' => 'Brands',
                    'manufacturers' => 'Manufacturers',
                    'units' => 'Units',
                    'unit-conversions' => 'Unit Conversion',
                    'tax-rates' => 'Tax Rates',
                    'product-attributes' => 'Product Attributes',
                ],
            ],

            [
                'title' => 'Stock Management',
                'icon' => 'bi-boxes',
                'children' => [
                    'stock' => 'Stock List',
                    'stock-adjustments' => 'Stock Adjustment',
                    'stock-history' => 'Stock History',
                    'low-stock' => 'Low Stock',
                    'expired-products' => 'Expired Products',
                ],
            ],

            [
                'title' => 'Purchases',
                'icon' => 'bi-cart3',
                'children' => [
                    'purchases' => 'Purchase List',
                    'purchases/create' => 'Add Purchase',
                    'purchase-returns' => 'Purchase Return',
                ],
            ],

            [
                'title' => 'Sales',
                'icon' => 'bi-receipt',
                'children' => [
                    'sales' => 'Sales List',
                    'sales/create' => 'Add Sale',
                    'sale-returns' => 'Sales Return',
                    'pos' => 'POS',
                ],
            ],

            [
                'title' => 'Suppliers',
                'icon' => 'bi-truck',
                'children' => [
                    'suppliers' => 'Supplier List',
                    'suppliers/create' => 'Add Supplier',
                ],
            ],

            [
                'title' => 'Customers',
                'icon' => 'bi-person-lines-fill',
                'children' => [
                    'customers' => 'Customer List',
                    'customers/create' => 'Add Customer',
                ],
            ],

        ],

        // ========================================
        // System
        // ========================================

        'SYSTEM' => [

            [
                'title' => 'Reports',
                'icon' => 'bi-bar-chart',
                'children' => [
                    'reports/sales' => 'Sales Report',
                    'reports/purchases' => 'Purchase Report',
                    'reports/stock' => 'Stock Report',
                    'reports/profit-loss' => 'Profit & Loss',
                    'reports/tax' => 'Tax Report',
                ],
            ],

            [
                'title' => 'Settings',
                'icon' => 'bi-gear',
                'children' => [
                    'settings/general' => 'General Settings',
                    'settings/business' => 'Business Settings',
                    'settings/payment-methods' => 'Payment Methods',
                ],
            ],

            [
                'title' => 'My Profile',
                'icon' => 'bi-person-circle',
                'url' => 'admin.edit-user-profile',
            ],

        ],

    ];

    $resolveMenuUrl = static function (string $target): string {
        return \Illuminate\Support\Facades\Route::has($target)
            ? route($target)
            : url('admin/' . ltrim($target, '/'));
    };

    $isMenuActive = static function (string $target): bool {
        if (\Illuminate\Support\Facades\Route::has($target)) {
            $pattern = \Illuminate\Support\Str::endsWith($target, '.index')
                ? \Illuminate\Support\Str::replaceLast('.index', '.*', $target)
                : $target;

            return request()->routeIs($pattern);
        }

        $trimmed = ltrim($target, '/');

        return request()->is('admin/' . $trimmed, 'admin/' . $trimmed . '/*');
    };

@endphp

<aside class="admin-sidebar" id="adminSidebar">

    {{-- Sidebar Brand --}}
    <div class="sidebar-brand">

        <a href="{{ route('admin.dashboard.index') }}"
           class="sidebar-link-content"
           aria-label="Inventory Pro">

            <i class="bi bi-box-seam"
               aria-hidden="true"></i>

            <span class="sidebar-brand-text">
                Inventory Pro
            </span>

        </a>

    </div>

    {{-- Sidebar Navigation --}}
    <nav class="sidebar-navigation">

        @foreach($menus as $group => $items)

            {{-- Group Title --}}
            <div class="sidebar-menu-title">
                {{ $group }}
            </div>

            <ul class="sidebar-menu">

                @foreach($items as $item)

                    @if(!empty($item['children']))

                        @php

                            $activePath = collect(
                                array_keys($item['children'])
                            )
                            ->sortByDesc(fn ($path) => strlen($path))
                            ->first(fn ($path) => $isMenuActive($path));

                            $isOpen = $activePath !== null;

                            $submenuId = 'submenu-' .
                                \Illuminate\Support\Str::slug(
                                    $item['title']
                                );

                        @endphp

                        {{-- Dropdown Menu --}}
                        <li class="sidebar-item has-submenu
                            {{ $isOpen ? 'open' : '' }}">

                            <button
                                type="button"
                                class="sidebar-link submenu-toggle"
                                title="{{ $item['title'] }}"
                                aria-label="{{ $item['title'] }}"
                                aria-controls="{{ $submenuId }}"
                                aria-expanded="{{ $isOpen ? 'true' : 'false' }}">

                                <span class="sidebar-link-content">

                                    <i class="bi {{ $item['icon'] }}"
                                       aria-hidden="true"></i>

                                    <span class="sidebar-label">
                                        {{ $item['title'] }}
                                    </span>

                                </span>

                                <i class="bi bi-chevron-right submenu-arrow"
                                   aria-hidden="true"></i>

                            </button>

                            {{-- Submenu --}}
                            <ul class="sidebar-submenu"
                                id="{{ $submenuId }}">

                                @foreach($item['children'] as $path => $label)

                                    <li class="submenu-item">

                                        <a href="{{ $resolveMenuUrl($path) }}"
                                           class="submenu-link
                                           {{ $activePath === $path ? 'active' : '' }}">

                                            {{ $label }}

                                        </a>

                                    </li>

                                @endforeach

                            </ul>

                        </li>

                    @else

                        {{-- Direct Menu --}}
                        <li class="sidebar-item">

                            <a href="{{ $resolveMenuUrl($item['url']) }}"
                               title="{{ $item['title'] }}"
                               aria-label="{{ $item['title'] }}"
                               class="sidebar-link
                               {{ $isMenuActive($item['url']) ? 'active' : '' }}">

                                <span class="sidebar-link-content">

                                    <i class="bi {{ $item['icon'] }}"
                                       aria-hidden="true"></i>

                                    <span class="sidebar-label">
                                        {{ $item['title'] }}
                                    </span>

                                </span>

                            </a>

                        </li>

                    @endif

                @endforeach

            </ul>

        @endforeach

    </nav>

    {{-- Sidebar Footer --}}
    <div class="sidebar-footer">
        Inventory Pro v1.0.0
    </div>

</aside>