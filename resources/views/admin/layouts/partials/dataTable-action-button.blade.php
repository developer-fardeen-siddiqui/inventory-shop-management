@if (!empty($viewRoute) || !empty($editRoute) || !empty($restoreRoute) || !empty($deleteRoute))
    <div class="dropdown action-dropdown d-inline-block">
        <button
            type="button"
            class="btn btn-sm action-dropdown-toggle"
            data-bs-toggle="dropdown"
            data-bs-popper-config='{"strategy":"fixed"}'
            aria-expanded="false"
            aria-label="{{ __('labels.action') }}">
            <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end action-dropdown-menu">
            @if (!empty($viewRoute))
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ $viewRoute }}">
                        <i class="bi bi-eye text-success" aria-hidden="true"></i>
                        <span>{{ __('buttons.view') }}</span>
                    </a>
                </li>
            @endif

            @if (!empty($editRoute))
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ $editRoute }}">
                        <i class="bi bi-pencil text-primary" aria-hidden="true"></i>
                        <span>{{ __('buttons.edit') }}</span>
                    </a>
                </li>
            @endif

            @if (!empty($restoreRoute))
                <li>
                    <form action="{{ $restoreRoute }}" method="POST" onsubmit="return confirm('Are you want to restore ?');">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2">
                            <i class="bi bi-arrow-counterclockwise text-warning" aria-hidden="true"></i>
                            <span>Restore</span>
                        </button>
                    </form>
                </li>
            @endif

            @if (!empty($deleteRoute))
                <li>
                    <form action="{{ $deleteRoute }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                            <i class="bi bi-trash" aria-hidden="true"></i>
                            <span>{{ __('buttons.delete') }}</span>
                        </button>
                    </form>
                </li>
            @endif
        </ul>
    </div>
@endif
