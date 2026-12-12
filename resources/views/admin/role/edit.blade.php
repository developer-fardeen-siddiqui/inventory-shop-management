@extends('admin.layouts.app')

@section('title', __('labels.edit_role'))

@section('page-title', __('labels.edit_role'))

@section('content')
    @can('role-edit')
        <div class="gap-2 pb-2 mb-4 d-flex align-items-center justify-content-between">
            <h3 class="page-title mb-0">{{ __('labels.edit_role') }}</h3>
            <a href="{{ route('admin.role.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                {{ __('buttons.back') }}
            </a>
        </div>

        <div class="col-md-12 dashboard-card-main-col">
            <div class="card no-scale">
                <div class="card-body p-4">
                    <form action="{{ route('admin.role.update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <x-form.input
                                    name="name"
                                    :label="__('labels.name')"
                                    :value="$role->name"
                                    :placeholder="__('labels.enter_role_name')"
                                    required
                                />
                            </div>
                        </div>

                        @php
                            $selectedParents = array_map('strval', old() ? (array) old('parents', []) : $rolePermissionIds);
                            $selectedChildren = array_map('strval', old() ? (array) old('children', []) : $rolePermissionIds);
                        @endphp

                        <div class="col-12">
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="select-all">
                                <label class="form-check-label fw-semibold" for="select-all">
                                    {{ __('labels.select_all') }}
                                </label>
                            </div>

                            <div id="category-checkboxes" class="mt-4">
                                @foreach ($permissions['children'] as $category)
                                    @if ($category->parent_id === null)
                                        <!-- Parent Category -->
                                        <div class="roles-area mb-0">
                                            <div class="form-check mt-4">
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input parent-checkbox"
                                                    id="parent-{{ $category->id }}"
                                                    name="parents[]"
                                                    value="{{ $category->id }}"
                                                    @checked(in_array((string) $category->id, $selectedParents, true))
                                                >
                                                <label
                                                    class="form-check-label fw-semibold text-primary"
                                                    for="parent-{{ $category->id }}"
                                                >
                                                    {{ $category->name }}
                                                </label>
                                            </div>

                                            <!-- Child Categories -->
                                            <div class="child-categories row mt-3">
                                                @foreach ($category->children as $child)
                                                    <div class="col-12 col-xl-3 col-lg-4 col-md-6 mb-3">
                                                        <div class="form-check role-child-checkbox position-relative p-0 rounded-2">
                                                            <label
                                                                class="form-check-label py-2 px-2 d-block text-center cursor-pointer border border-1 border-secondary rounded-2"
                                                                for="child-{{ $child->id }}"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    class="form-check-input child-checkbox rounded-2"
                                                                    id="child-{{ $child->id }}"
                                                                    name="children[]"
                                                                    value="{{ $child->id }}"
                                                                    data-parent-id="{{ $category->id }}"
                                                                    @checked(in_array((string) $child->id, $selectedChildren, true))
                                                                >
                                                                <span class="rol-label-text">{{ $child->name }}</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                {{ __('buttons.update') }}
                            </button>
                            <a href="{{ route('admin.role.index') }}" class="btn btn-light border btn-sm px-3">
                                {{ __('buttons.cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan
@endsection
