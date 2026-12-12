@extends('admin.layouts.app')

@section('title', __('labels.permission'))

@section('page-title', __('labels.permission'))

@section('content')
    @can('permission-show')
        <div class="gap-2 pb-2 mb-4 d-flex align-items-center justify-content-between">
            <h3 class="page-title show-page-title mb-0">{{ __('labels.permission') }}</h3>
            <a href="{{ route('admin.permission.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                {{ __('buttons.back') }}
            </a>
        </div>

        <div class="col-md-12 dashboard-card-main-col">
            <div class="card no-scale show-detail-card">
                <div class="card-body p-0 pb-3">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 show-detail-table">
                            <tbody>
                                <tr>
                                    <th>{{ __('labels.sr_no') }}</th>
                                    <td>{{ $permission->id }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.name') }}</th>
                                    <td>{{ $permission->name }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.parent_permission') }}</th>
                                    <td>{{ $permission->parent?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.created_at') }}</th>
                                    <td>{{ $permission->created_at }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.updated_at') }}</th>
                                    <td>{{ $permission->updated_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endsection
