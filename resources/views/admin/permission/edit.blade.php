@extends('admin.layouts.app')

@section('title', __('labels.edit_permission'))

@section('page-title', __('labels.edit_permission'))

@section('content')
    @can('permission-edit')
        <div class="gap-2 pb-2 mb-4 d-flex align-items-center justify-content-between">
            <h3 class="page-title mb-0">{{ __('labels.edit_permission') }}</h3>
            <a href="{{ route('admin.permission.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                {{ __('buttons.back') }}
            </a>
        </div>

        <div class="col-md-12 dashboard-card-main-col">
            <div class="card no-scale">
                <div class="card-body p-4">
                    <form action="{{ route('admin.permission.update', $permission->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <x-form.input
                                    name="name"
                                    :label="__('labels.name')"
                                    :value="$permission->name"
                                    :placeholder="__('labels.enter_permission_name')"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.select
                                    name="parent_id"
                                    :label="__('labels.parent_permission')"
                                    :options="$parentOptions"
                                    :selected="$permission->parent_id"
                                />
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                {{ __('buttons.update') }}
                            </button>
                            <a href="{{ route('admin.permission.index') }}" class="btn btn-light border btn-sm px-3">
                                {{ __('buttons.cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan
@endsection
