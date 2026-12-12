@extends('admin.layouts.app')

@section('title', __('labels.edit_user'))

@section('page-title', __('labels.edit_user'))

@section('content')
    @can('user-edit')
        <div class="gap-2 pb-2 mb-4 d-flex align-items-center justify-content-between">
            <h3 class="page-title mb-0">{{ __('labels.edit_user') }}</h3>
            <x-form.button :href="route('admin.users.index')" icon="bi-arrow-left" :label="__('buttons.back')" />
        </div>

        <div class="col-md-12 dashboard-card-main-col">
            <div class="card no-scale">
                <div class="card-body p-4">
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <x-form.input
                                    name="name"
                                    :label="__('labels.name')"
                                    :value="$user->name"
                                    :placeholder="__('labels.enter_name')"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="email"
                                    name="email"
                                    :label="__('labels.email')"
                                    :value="$user->email"
                                    :placeholder="__('labels.enter_email')"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="number"
                                    name="phone_no"
                                    :label="__('labels.phone_number')"
                                    :value="$user->phone_no"
                                    :placeholder="__('labels.enter_phone_number')"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.select
                                    name="role"
                                    :label="__('labels.role')"
                                    :options="$roles"
                                    :selected="$userRole?->id"
                                    required
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.select
                                    name="status"
                                    :label="__('labels.status')"
                                    :options="$statusOptions"
                                    :selected="$user->status"
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="date"
                                    name="date_of_birth"
                                    :label="__('labels.date_of_birth')"
                                    :value="$user->date_of_birth?->format('Y-m-d')"
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.select
                                    name="gender"
                                    :label="__('labels.gender')"
                                    :options="$genderOptions"
                                    :selected="$user->gender"
                                />
                            </div>

                            <div class="col-md-6">
                                <x-form.input
                                    type="file"
                                    name="profile_pic"
                                    :label="__('labels.profile_pic')"
                                    accept="image/jpeg,image/png,image/jpg"
                                />
                                @if (!empty($user->profile_pic))
                                    <div class="mt-2">
                                        <img
                                            src="{{ asset('storage/profile_images/' . $user->profile_pic) }}"
                                            alt="{{ $user->name }}"
                                            width="56"
                                            height="56"
                                            class="rounded-circle border object-fit-cover"
                                        >
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address" class="form-label">{{ __('labels.address') }}</label>
                                    <textarea
                                        name="address"
                                        id="address"
                                        rows="2"
                                        placeholder="{{ __('labels.enter_address') }}"
                                        class="form-control @error('address') is-invalid @enderror"
                                    >{{ old('address', $user->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <x-form.button type="submit" class="px-3" :label="__('buttons.update')" />
                            <x-form.button :href="route('admin.users.index')" variant="light" class="border px-3" :label="__('buttons.cancel')" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan
@endsection
