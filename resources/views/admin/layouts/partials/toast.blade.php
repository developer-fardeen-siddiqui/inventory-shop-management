{{-- Toast Notification Container --}}
<div
    id="adminToastContainer"
    class="admin-toast-container"
    aria-live="polite"
    aria-atomic="true"
    @if (session('message') || session('success'))
        data-success-message="{{ session('message') ?? session('success') }}"
    @endif
    @if (session('error'))
        data-error-message="{{ session('error') }}"
    @endif
></div>
