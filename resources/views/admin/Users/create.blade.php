@extends('admin.layouts.app')

@section('title', __('labels.create_user'))

@section('page-title', __('labels.create_user'))

@section('content')
    @can('user-create')
        <div class="gap-2 pb-2 mb-4 d-flex align-items-center justify-content-between">
            <h3 class="page-title mb-0">{{ __('labels.create_user') }}</h3>
            <x-form.button :href="route('admin.users.index')" icon="bi-arrow-left" :label="__('buttons.back')" />
        </div>

        <div class="col-md-12 dashboard-card-main-col">
            <div class="card no-scale">
                <div class="card-body p-4">
                    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                        @csrf

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <x-form.input
                                    name="name"
                                    :label="__('labels.name')"
                                    :placeholder="__('labels.enter_name')"
                                    autocomplete="off"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="email"
                                    name="email"
                                    :label="__('labels.email')"
                                    :placeholder="__('labels.enter_email')"
                                    autocomplete="new-email"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="password"
                                    name="password"
                                    :label="__('labels.password')"
                                    :placeholder="__('labels.enter_password')"
                                    autocomplete="new-password"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="number"
                                    name="phone_no"
                                    :label="__('labels.phone_number')"
                                    :placeholder="__('labels.enter_phone_number')"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.select
                                    name="role"
                                    :label="__('labels.role')"
                                    :options="$roles"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.select
                                    name="status"
                                    :label="__('labels.status')"
                                    :options="$statusOptions"
                                    :selected="$defaultStatus"
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="date"
                                    name="date_of_birth"
                                    :label="__('labels.date_of_birth')"
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.select
                                    name="gender"
                                    :label="__('labels.gender')"
                                    :options="$genderOptions"
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="file"
                                    name="profile_pic"
                                    :label="__('labels.profile_pic')"
                                    accept="image/jpeg,image/png,image/jpg"
                                />
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address" class="form-label">{{ __('labels.address') }}</label>
                                    <textarea
                                        name="address"
                                        id="address"
                                        rows="2"
                                        placeholder="{{ __('labels.enter_address') }}"
                                        class="form-control @error('address') is-invalid @enderror"
                                    >{{ old('address') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <x-form.button type="submit" class="px-3" :label="__('buttons.create')" />
                            <x-form.button :href="route('admin.users.index')" variant="light" class="border px-3" :label="__('buttons.cancel')" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan
@endsection
