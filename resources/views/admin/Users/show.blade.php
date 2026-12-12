@extends('admin.layouts.app')

@section('title', __('labels.user'))

@section('page-title', __('labels.user'))

@section('content')
    @can('user-show')
        <div class="gap-2 pb-2 mb-4 d-flex align-items-center justify-content-between">
            <h3 class="page-title show-page-title mb-0">{{ __('labels.user') }}</h3>
            <x-form.button :href="route('admin.users.index')" icon="bi-arrow-left" :label="__('buttons.back')" />
        </div>

        <div class="col-md-12 dashboard-card-main-col">
            <div class="card no-scale show-detail-card">
                <div class="card-body p-0 pb-3">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 show-detail-table">
                            <tbody>
                                <tr>
                                    <th>{{ __('labels.sr_no') }}</th>
                                    <td>{{ $user->id }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.profile_pic') }}</th>
                                    <td>
                                        @if (!empty($user->profile_pic))
                                            <img
                                                src="{{ asset('storage/profile_images/' . $user->profile_pic) }}"
                                                alt="{{ $user->name }}"
                                                width="56"
                                                height="56"
                                                class="rounded-circle border object-fit-cover"
                                            >
                                        @else
                                            <div class="profile-avatar">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.name') }}</th>
                                    <td>{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.email') }}</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.phone_number') }}</th>
                                    <td>{{ $user->phone_no }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.role') }}</th>
                                    <td>{{ $user->roles->first()?->name ? ucwords($user->roles->first()->name) : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.gender') }}</th>
                                    <td>{{ $user->gender ? ucfirst($user->gender) : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.date_of_birth') }}</th>
                                    <td>{{ $user->date_of_birth?->format('d-m-Y') ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.address') }}</th>
                                    <td>{{ $user->address ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.status') }}</th>
                                    <td>
                                        @if ($status)
                                            <span class="badge bg-{{ $status->color() }}">{{ $status->label() }}</span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.created_by') }}</th>
                                    <td>{{ $user->createdBy?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.updated_by') }}</th>
                                    <td>{{ $user->updatedBy?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.created_at') }}</th>
                                    <td>{{ $user->created_at }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('labels.updated_at') }}</th>
                                    <td>{{ $user->updated_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endsection
