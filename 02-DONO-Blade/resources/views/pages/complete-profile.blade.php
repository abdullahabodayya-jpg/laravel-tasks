{-- DONO frontend-only Laravel Blade conversion: complete-profile.html --}
@extends('layouts.app')

@section('title', 'Complete Profile - DONO')
@section('body_class', '')

@section('head')
<link rel="stylesheet" href="./assets/css/auth.css">
<link rel="stylesheet" href="/assets/css/customer-shell.css">
<link rel="stylesheet" href="/assets/css/customer-theme.css">

<link rel="stylesheet" href="/assets/css/customer-product-reference.css">
@endsection

@section('content')
<div class="auth-container">

        <div class="auth-card">

            <div class="auth-header">

                <span class="step-badge">Step 2 of 2</span>

                <h1>Complete Profile</h1>

                <p>Please provide the missing details</p>

            </div>

            <div class="alert-box error d-none" id="errorAlert"></div>

            <form id="completeProfileForm" novalidate>

                <div class="form-group">
                    <label for="phone">
                        Phone Number <span class="required">*</span>
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        class="form-control"
                        placeholder="Enter your phone number"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="gender">
                        Gender <span class="required">*</span>
                    </label>

                    <select id="gender" class="form-control" required>
                        <option value="">Select gender...</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="address">
                        Delivery Address <span class="required">*</span>
                    </label>

                    <textarea
                        id="address"
                        class="form-control"
                        rows="3"
                        placeholder="Enter your delivery address"
                        required
                    ></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    Save and Continue
                </button>

            </form>

        </div>

    </div>
@endsection
