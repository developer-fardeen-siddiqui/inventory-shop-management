@extends('admin.layouts.app')
@section('title') {{ __('labels.assign_permission') }}  @endsection
@section('content')
<div class="container mt-5">
        <div class="row">
            <div class="col-12">
            <div class="d-flex gap-2 align-items-center mb-4 pb-2">
                <h3 class="page-title">{{ __('labels.assign_permission') }}</h3>
            </div>
            </div>
            <div class="col-md-12">

                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h4>{{ __('labels.role') }} : {{ $role->name }}
                        </h4>
                    </div>
                    <div class="card-body">

                        <form action="{{ route('admin.role.add-permission',$role->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="">{{ __('labels.permissions') }}</label>
                                <div class="row">
                                    @foreach ($permissions as $permission)
                                    <div class="col-md-2">
                                        <label>
                                            <input
                                                type="checkbox"
                                                name="permission[]"
                                                value="{{ $permission->name }}"
                                                {{ in_array($permission->id, $rolePermissions) ? 'checked':'' }}
                                            />
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>

                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">{{ __('buttons.update') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
