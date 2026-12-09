<header class="admin-header">

    {{-- Header Left --}}
    <div class="header-left">

        {{-- Sidebar Toggle --}}
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar"
            aria-controls="adminSidebar" aria-expanded="true">

            <i class="bi bi-list"></i>

        </button>

        {{-- Global Search --}}
        <div class="header-search">

            <i class="bi bi-search"></i>

            <input type="search" id="globalSearch" placeholder="Search anything..." aria-label="Global search">

        </div>

    </div>

    {{-- Header Right --}}
    <div class="header-right">

        {{-- Notifications --}}
        <div class="header-dropdown notification-dropdown">

            <button type="button" class="header-icon-btn dropdown-toggle-btn" aria-label="Notifications"
                aria-expanded="false">

                <i class="bi bi-bell"></i>

                <span class="notification-badge">2</span>

            </button>

            <div class="header-dropdown-menu notification-menu">

                <div class="dropdown-heading">

                    <h4>{{__('labels.notifications')}}</h4>

                    <span>2{{__('labels.new')}}</span>

                </div>

                <div class="notification-list">

                    <div class="notification-item">

                        <div class="notification-icon warning">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div class="notification-content">

                            <h5>{{__('labels.low_stock_alert')}}</h5>

                            <p>{{__('messages.5_products_running_low')}}</p>

                            <small>{{__('labels.5_minutes_ago')}}</small>

                        </div>

                    </div>

                    <div class="notification-item">

                        <div class="notification-icon success">
                            <i class="bi bi-cart-check"></i>
                        </div>

                        <div class="notification-content">

                            <h5>{{__('labels.new_purchase')}}</h5>

                            <p>{{__('messages.purchase_successfully_created')}}</p>

                            <small>{{__('labels.10_minutes_ago')}}</small>

                        </div>

                    </div>

                </div>

                <a href="{{ url('admin/notifications') }}" class="notification-view-all">

                    {{__('labels.view_all_notifications')}}

                </a>

            </div>

        </div>

        <div class="header-divider"></div>

        {{-- Profile Dropdown --}}
        <div class="header-dropdown account-dropdown">

            <button type="button" class="header-profile dropdown-toggle-btn" aria-label="Account menu"
                aria-expanded="false">

                <div class="profile-avatar">

                    {{ strtoupper(substr(auth()->user()?->name ?? 'Admin', 0, 2)) }}

                </div>

                <div class="profile-info">

                    <span class="profile-name">
                        {{ auth()->user()?->name ?? 'Admin' }}
                    </span>

                    <span class="profile-role">
                       {{__('labels.my_account')}}
                    </span>

                </div>

                <i class="bi bi-chevron-down profile-arrow"></i>

            </button>

            {{-- Profile Menu --}}
            <div class="header-dropdown-menu profile-menu">

                <div class="profile-menu-heading">

                    <h4>{{ auth()->user()?->name ?? 'Admin' }}</h4>

                    <p>{{ auth()->user()?->email ?? '' }}</p>

                </div>

                <div class="dropdown-divider"></div>

                <a href="{{ url('admin/profile') }}" class="header-dropdown-item">

                    <i class="bi bi-person"></i>

                  {{__('labels.my_profile')}}

                </a>

                <a href="{{ url('admin/settings/general') }}" class="header-dropdown-item">

                    <i class="bi bi-gear"></i>

                    {{__('labels.account_settings')}}

                </a>

                <a href="{{ url('admin/change-password') }}" class="header-dropdown-item">

                    <i class="bi bi-shield-lock"></i>

                    {{__('labels.change_password')}}

                </a>

                <div class="dropdown-divider"></div>



                <a href="{{ route('admin.logout') }}" class="header-dropdown-item logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    {{__('buttons.logout')}}

                </a>


            </div>

        </div>

    </div>

</header>
