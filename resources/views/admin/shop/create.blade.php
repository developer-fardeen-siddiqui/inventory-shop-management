<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create New Shop | {{ __('labels.inventory_pro') }}</title>
    @vite('resources/scss/admin/admin.scss')
</head>

<body class="auth-body">

    <div class="shop-public-wrapper">
        <div class="shop-public-container">
            {{-- Top Brand Bar --}}
            <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="{{ route('admin.login') }}" class="d-inline-flex align-items-center gap-2 text-dark fw-bold fs-5">
                    <i class="bi bi-box-seam text-primary fs-4" aria-hidden="true"></i>
                    <span>{{ __('labels.inventory_pro') }}</span>
                </a>

                <x-form.button
                    :href="route('admin.login')"
                    variant="outline-primary"
                    icon="bi-box-arrow-in-right"
                    :label="__('buttons.sign_in')"
                />
            </div>

            {{-- Two-Step Shop Card --}}
            <div class="card no-scale shop-wizard-card">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h3 class="page-title mb-1">Create New Shop</h3>
                        <p class="text-muted small mb-0">Register a new shop and business owner.</p>
                    </div>

                    {{-- Step Indicator --}}
                    <div class="wizard-stepper mb-4" id="shopWizardStepper">
                        <div class="wizard-step active" data-step="1">
                            <div class="wizard-step-circle">
                                <span class="step-number">1</span>
                                <i class="bi bi-check-lg step-check" aria-hidden="true"></i>
                            </div>
                            <div class="wizard-step-label">Shop Details</div>
                        </div>

                        <div class="wizard-connector" id="shopWizardConnector">
                            <div class="wizard-connector-fill"></div>
                        </div>

                        <div class="wizard-step" data-step="2">
                            <div class="wizard-step-circle">
                                <span class="step-number">2</span>
                                <i class="bi bi-check-lg step-check" aria-hidden="true"></i>
                            </div>
                            <div class="wizard-step-label">Owner Details</div>
                        </div>
                    </div>

                    <hr class="wizard-divider my-4">

                    <form
                        action="{{ Route::has('shops.store') ? route('shops.store') : (Route::has('admin.shops.store') ? route('admin.shops.store') : '#') }}"
                        method="POST"
                        id="shopWizardForm"
                        autocomplete="off"
                    >
                        @csrf

                        {{-- Step 1: Shop Information --}}
                        <div class="wizard-pane active" data-step-pane="1">
                            <h5 class="wizard-section-title mb-3">Shop Information</h5>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <x-form.input
                                        name="shop_name"
                                        label="Shop Name"
                                        placeholder="Enter shop name"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        name="shop_code"
                                        label="Shop Code"
                                        placeholder="Auto generated"
                                        readonly
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.select
                                        name="business_type"
                                        label="Business Type"
                                        placeholder="Select business type"
                                        :options="[
                                            'retail' => 'Retail Store',
                                            'wholesale' => 'Wholesale',
                                            'supermarket' => 'Supermarket / Grocery',
                                            'pharmacy' => 'Pharmacy / Medical',
                                            'electronics' => 'Electronics',
                                            'other' => 'Other',
                                        ]"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="number"
                                        name="shop_phone"
                                        label="Shop Phone"
                                        placeholder="Enter phone number"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="number"
                                        name="alternate_phone"
                                        label="Alternate Phone"
                                        placeholder="Enter alternate phone"
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="email"
                                        name="shop_email"
                                        label="Shop Email"
                                        placeholder="Enter shop email"
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        name="gst_number"
                                        label="GST Number"
                                        placeholder="Enter GST number"
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        name="pan_number"
                                        label="PAN Number"
                                        placeholder="Enter PAN number"
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.select
                                        name="state_id"
                                        label="State"
                                        placeholder="Select state"
                                        :options="[]"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.select
                                        name="city_id"
                                        label="City"
                                        placeholder="Select city"
                                        :options="[]"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="number"
                                        name="postal_code"
                                        label="Postal Code"
                                        placeholder="Enter PIN code"
                                        required
                                    />
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="shop_address" class="form-label">
                                            Shop Address <span class="required">*</span>
                                        </label>
                                        <textarea
                                            name="shop_address"
                                            id="shop_address"
                                            rows="3"
                                            placeholder="Enter complete shop address"
                                            required
                                            class="form-control @error('shop_address') is-invalid @enderror"
                                        >{{ old('shop_address') }}</textarea>
                                        @error('shop_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Step 2: Business Owner Information --}}
                        <div class="wizard-pane" data-step-pane="2">
                            <h5 class="wizard-section-title mb-3">Business Owner Information</h5>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <x-form.input
                                        name="owner_name"
                                        label="Owner Name"
                                        placeholder="Enter full name"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="email"
                                        name="owner_email"
                                        label="Email Address"
                                        placeholder="Enter email"
                                        autocomplete="new-email"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="number"
                                        name="owner_phone"
                                        label="Phone Number"
                                        placeholder="Enter phone number"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="date"
                                        name="date_of_birth"
                                        label="Date of Birth"
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="password"
                                        name="password"
                                        label="Password"
                                        placeholder="Enter password"
                                        autocomplete="new-password"
                                        required
                                    />
                                </div>

                                <div class="col-md-6">
                                    <x-form.input
                                        type="password"
                                        name="password_confirmation"
                                        label="Confirm Password"
                                        placeholder="Confirm password"
                                        autocomplete="new-password"
                                        required
                                    />
                                </div>
                            </div>
                        </div>

                        <hr class="wizard-divider my-4">

                        {{-- Wizard Footer --}}
                        <div class="wizard-footer d-flex align-items-center justify-content-between">
                            <div>
                                <x-form.button
                                    type="button"
                                    id="wizardPrevBtn"
                                    variant="light"
                                    class="border px-3 d-none"
                                    icon="bi-arrow-left"
                                    label="Previous"
                                />
                            </div>

                            <div class="wizard-step-counter text-muted small fw-medium" id="wizardStepCounter">
                                Step 1 of 2
                            </div>

                            <div>
                                <x-form.button
                                    type="button"
                                    id="wizardNextBtn"
                                    class="px-3"
                                >
                                    Next <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                </x-form.button>

                                <x-form.button
                                    type="submit"
                                    id="wizardSubmitBtn"
                                    class="px-3 d-none"
                                    icon="bi-check-lg"
                                    label="Submit"
                                />
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center text-muted small mt-4">
                &copy; {{ date('Y') }} {{ __('labels.inventory_pro') }}. {{ __('labels.all_rights_reserved') }}
            </div>
        </div>
    </div>

    @include('admin.layouts.partials.toast')
    @vite('resources/js/admin/admin.js')

</body>

</html>
