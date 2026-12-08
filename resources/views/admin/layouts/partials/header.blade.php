<header class="admin-header">

    {{-- Header Left --}}
    <div class="header-left">

        {{-- Sidebar Toggle --}}
        <button type="button"
                class="sidebar-toggle"
                id="sidebarToggle"
                aria-label="Toggle sidebar"
                aria-controls="adminSidebar"
                aria-expanded="true">

            <i class="bi bi-list"></i>

        </button>

        {{-- Global Search --}}
        <div class="header-search">

            <i class="bi bi-search"></i>

            <input type="search"
                   id="globalSearch"
                   placeholder="Search anything..."
                   aria-label="Global search">

        </div>

    </div>

    {{-- Header Right --}}
    <div class="header-right">

        {{-- Notifications --}}
        <div class="header-dropdown notification-dropdown">

            <button type="button"
                    class="header-icon-btn dropdown-toggle-btn"
                    aria-label="Notifications"
                    aria-expanded="false">

                <i class="bi bi-bell"></i>

                <span class="notification-badge">2</span>

            </button>

            <div class="header-dropdown-menu notification-menu">

                <div class="dropdown-heading">

                    <h4>Notifications</h4>

                    <span>2 New</span>

                </div>

                <div class="notification-list">

                    <div class="notification-item">

                        <div class="notification-icon warning">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div class="notification-content">

                            <h5>Low Stock Alert</h5>

                            <p>5 products are running low.</p>

                            <small>5 minutes ago</small>

                        </div>

                    </div>

                    <div class="notification-item">

                        <div class="notification-icon success">
                            <i class="bi bi-cart-check"></i>
                        </div>

                        <div class="notification-content">

                            <h5>New Purchase</h5>

                            <p>Purchase successfully created.</p>

                            <small>10 minutes ago</small>

                        </div>

                    </div>

                </div>

                <a href="{{ url('admin/notifications') }}"
                   class="notification-view-all">

                    View All Notifications

                </a>

            </div>

        </div>

        <div class="header-divider"></div>

        {{-- Profile Dropdown --}}
        <div class="header-dropdown account-dropdown">

            <button type="button"
                    class="header-profile dropdown-toggle-btn"
                    aria-label="Account menu"
                    aria-expanded="false">

                <div class="profile-avatar">

                    {{ strtoupper(substr(auth()->user()?->name ?? 'Admin', 0, 2)) }}

                </div>

                <div class="profile-info">

                    <span class="profile-name">
                        {{ auth()->user()?->name ?? 'Admin' }}
                    </span>

                    <span class="profile-role">
                        My Account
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

                <a href="{{ url('admin/profile') }}"
                   class="header-dropdown-item">

                    <i class="bi bi-person"></i>

                    My Profile

                </a>

                <a href="{{ url('admin/settings/general') }}"
                   class="header-dropdown-item">

                    <i class="bi bi-gear"></i>

                    Account Settings

                </a>

                <a href="{{ url('admin/change-password') }}"
                   class="header-dropdown-item">

                    <i class="bi bi-shield-lock"></i>

                    Change Password

                </a>

                <div class="dropdown-divider"></div>

                <form action="{{ url('logout') }}" method="POST">

                    @csrf

                    <button type="submit"
                            class="header-dropdown-item logout-btn">

                        <i class="bi bi-box-arrow-right"></i>

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</header>