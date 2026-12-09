import './bootstrap';
import $ from 'jquery';
import DataTable from 'datatables.net-bs5';
import 'laravel-datatables-vite';

window.$ = window.jQuery = $;
window.DataTable = DataTable;
DataTable.use($);


$(document).ready(function () {

    // ========================================
    // Sidebar Collapse / Expand
    // ========================================

    $('#sidebarToggle').on('click', function () {

        $('body').toggleClass('sidebar-collapsed');

        const isCollapsed = $('body')
            .hasClass('sidebar-collapsed');

        $(this).attr('aria-expanded', !isCollapsed);

    });

    // ========================================
    // Sidebar Dropdown
    // ========================================

    $('.submenu-toggle').on('click', function (e) {

        e.preventDefault();

        const parent = $(this).closest('.has-submenu');
        const isOpen = parent.hasClass('open');
        const isCollapsed = $('body')
            .hasClass('sidebar-collapsed');

        // Expand collapsed sidebar
        $('body').removeClass('sidebar-collapsed');

        $('#sidebarToggle')
            .attr('aria-expanded', 'true');

        // Close other submenus
        $('.has-submenu.open')
            .removeClass('open')
            .find('.submenu-toggle')
            .attr('aria-expanded', 'false');

        // Open selected submenu
        if (!isOpen || isCollapsed) {

            parent.addClass('open');

            $(this).attr('aria-expanded', 'true');

        }

    });

    // ========================================
    // Header Dropdown Functions
    // ========================================

    let notificationTimer;

    function closeHeaderDropdowns() {

        clearTimeout(notificationTimer);

        $('.header-dropdown')
            .removeClass('open')
            .find('.dropdown-toggle-btn')
            .attr('aria-expanded', 'false');

    }

    function openHeaderDropdown(dropdown) {

        closeHeaderDropdowns();

        dropdown.addClass('open');

        dropdown.find('.dropdown-toggle-btn')
            .attr('aria-expanded', 'true');

    }

    // ========================================
    // Notification Bell Hover
    // ========================================

    $('.notification-dropdown').on('mouseenter', function () {

        clearTimeout(notificationTimer);

        openHeaderDropdown($(this));

    });

    $('.notification-dropdown').on('mouseleave', function () {

        const dropdown = $(this);

        clearTimeout(notificationTimer);

        notificationTimer = setTimeout(function () {

            dropdown.removeClass('open');

            dropdown.find('.dropdown-toggle-btn')
                .attr('aria-expanded', 'false');

        }, 250);

    });

    // ========================================
    // Notification Bell Click
    // ========================================

    $('.notification-dropdown .dropdown-toggle-btn')
        .on('click', function (e) {

            e.stopPropagation();

            openHeaderDropdown(
                $(this).closest('.notification-dropdown')
            );

        });

    // ========================================
    // My Account Dropdown
    // ========================================

    $('.account-dropdown .dropdown-toggle-btn')
        .on('click', function (e) {

            e.stopPropagation();

            const dropdown = $(this)
                .closest('.account-dropdown');

            const isOpen = dropdown.hasClass('open');

            closeHeaderDropdowns();

            if (!isOpen) {

                openHeaderDropdown(dropdown);

            }

        });

    // ========================================
    // Close Dropdown On Outside Click
    // ========================================

    $(document).on('click', function (e) {

        if (!$(e.target).closest('.header-dropdown').length) {

            closeHeaderDropdowns();

        }

    });

    // ========================================
    // Close Dropdown On Escape Key
    // ========================================

    $(document).on('keydown', function (e) {

        if (e.key === 'Escape') {

            closeHeaderDropdowns();

        }

    });

});