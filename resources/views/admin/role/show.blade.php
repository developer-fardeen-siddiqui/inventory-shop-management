@extends('admin.layouts.app')

@section('title', __('labels.role'))

@section('page-title', __('labels.role'))

@section('content')
    @can('role-show')
        <div class="gap-2 pb-2 mb-4 d-flex align-items-center justify-content-between">
            <h3 class="page-title show-page-title mb-0">{{ __('labels.role') }}</h3>
            <a href="{{ route('admin.role.index') }}" class="btn btn-primary btn-sm">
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
                                    <th>{{ __('labels.record_id') }}</th>
                                    <td>{{ $role->id }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.name') }}</th>
                                    <td>{{ $role->name }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.created_at') }}</th>
                                    <td>{{ $role->created_at?->format('d-m-Y H:i') ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.updated_at') }}</th>
                                    <td>{{ $role->updated_at?->format('d-m-Y H:i') ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endsection
