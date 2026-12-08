<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('admin.layouts.partials.head')
</head>

<body class="admin-body">

    <div class="admin-wrapper">

        {{-- Sidebar --}}
        @include('admin.layouts.partials.sidebar')

        <div class="admin-main">

            {{-- Header --}}
            @include('admin.layouts.partials.header')

            {{-- Main Content --}}
            <main class="admin-content" id="adminContent">

                @yield('content')

            </main>

            {{-- Footer --}}
            @include('admin.layouts.partials.footer')

        </div>

    </div>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Scripts --}}
    @include('admin.layouts.partials.scripts')

</body>

</html>