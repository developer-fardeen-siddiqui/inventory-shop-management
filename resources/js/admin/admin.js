import './bootstrap';
import $ from 'jquery';
import DataTable from 'datatables.net-bs5';
import 'laravel-datatables-vite';
import Swal from 'sweetalert2';

window.$ = window.jQuery = $;
window.DataTable = DataTable;
window.Swal = Swal;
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

    // role permission nested tree start
    // Parent checkbox change - toggle child checkboxes
    $(".parent-checkbox").on("change", function () {
        const parentId = $(this).val();
        $('input.child-checkbox[data-parent-id="' + parentId + '"]').prop("checked", $(this).prop("checked"));
        updateSelectAllStatus();
    });

    // "Select All" checkbox functionality
    $("#select-all").on("change", function () {
        $(".parent-checkbox, .child-checkbox").prop("checked", $(this).prop("checked"));
    });

    // Update "Select All" checkbox based on individual selections
    function updateSelectAllStatus() {
        const total = $(".parent-checkbox, .child-checkbox").length;
        const checked = $(".parent-checkbox:checked, .child-checkbox:checked").length;
        $("#select-all").prop("checked", total > 0 && total === checked);
    }

    // Child checkbox change - update parent checkbox and "Select All"
    $(".child-checkbox").on("change", function () {
        const parentId = $(this).data("parent-id");
        const parentCheckbox = $('input.parent-checkbox[value="' + parentId + '"]');
        parentCheckbox.prop("checked", $('input.child-checkbox[data-parent-id="' + parentId + '"]:checked').length > 0);
        updateSelectAllStatus();
    });

    updateSelectAllStatus();
    /// end role permission nested tree

    // Toast Notification
    window.showToast = function (msg, type = 'success', ms = 4000) {
        if (!msg) return;
        const err = type === 'error' || type === 'danger';
        const $t = $(`<div class="admin-toast admin-toast-${err ? 'error' : 'success'} show" role="alert"><i class="bi ${err ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill'} admin-toast-icon"></i><div class="admin-toast-body"><div class="admin-toast-title">${err ? 'Error' : 'Success'}</div><div class="admin-toast-message"></div></div><button type="button" class="admin-toast-close" aria-label="Close"><i class="bi bi-x-lg"></i></button><div class="admin-toast-progress" style="animation-duration:${ms}ms"></div></div>`);
        $t.find('.admin-toast-message').text(msg);
        $('#adminToastContainer').append($t);
        const hide = () => $t.fadeOut(200, () => $t.remove());
        $t.find('.admin-toast-close').on('click', hide);
        setTimeout(hide, ms);
    };
    const $toastBox = $('#adminToastContainer');
    const successMsg = $toastBox.data('success-message');
    if (sessionStorage.getItem('swalDeleted')) {
        sessionStorage.removeItem('swalDeleted');
        if (successMsg) {
            Swal.fire({ title: 'Deleted!', text: successMsg, icon: 'success', confirmButtonColor: '#4f46e5' });
        }
    } else {
        window.showToast(successMsg);
    }
    window.showToast($toastBox.data('error-message'), 'error');

    // SweetAlert Delete Confirmation
    $(document).on('submit', '.delete-confirm-form', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#dc2626',
            confirmButtonText: 'Yes, delete it!',
        }).then((result) => {
            if (result.isConfirmed) {
                sessionStorage.setItem('swalDeleted', '1');
                form.submit();
            }
        });
    });

    // Two-Step Shop Wizard
    const setStep = (s2) => {
        $('.wizard-pane').each((i, el) => $(el).toggleClass('active', i === +s2));
        $('#shopWizardStepper .wizard-step').eq(0).toggleClass('active', !s2).toggleClass('completed', s2);
        $('#shopWizardStepper .wizard-step').eq(1).toggleClass('active', s2);
        $('#shopWizardConnector').toggleClass('active', s2);
        $('#wizardStepCounter').text(`Step ${s2 ? 2 : 1} of 2`);
        $('#wizardPrevBtn, #wizardSubmitBtn').toggleClass('d-none', !s2);
        $('#wizardNextBtn').toggleClass('d-none', s2);
    };
    $('#wizardNextBtn').on('click', () => {
        const bad = $('.wizard-pane.active :input').get().find((el) => !el.checkValidity());
        bad ? bad.reportValidity() : setStep(true);
    });
    $('#wizardPrevBtn').on('click', () => setStep(false));

});






