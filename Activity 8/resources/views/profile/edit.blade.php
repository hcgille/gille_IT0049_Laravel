@extends('layouts.app')

@section('title', 'My Profile')
@section('breadcrumb', 'My Profile')

@section('content')

<!-- Back to Dashboard -->
<a class="back-link" href="{{ route('home') }}">
    @include('components.icon', [
        'name' => 'arrow-left',
        'size' => 17
    ])
    Back to Dashboard
</a>

<!-- Page Heading -->
<div class="form-page-heading">
    <span class="eyebrow">
        <span class="mini-spark">✦</span>
        ACCOUNT SETTINGS
    </span>

    <h1 class="page-h1">
        My <em>Profile.</em>
    </h1>

    <p class="page-subtitle">
        Manage your account information,
        password, and security settings.
    </p>
</div>

<!-- Profile Sections -->
<div class="form-layout">

    <div style="display: flex; flex-direction: column; gap: 24px; width: 100%;">

        <!-- PROFILE INFORMATION -->
        <section class="panel form-panel">

            <div class="form-panel-head">
                <div class="form-head-icon">
                    @include('components.icon', [
                        'name' => 'users',
                        'size' => 23
                    ])
                </div>

                <div>
                    <h3>Profile Information</h3>
                    <p>
                        Update your full name and email address.
                    </p>
                </div>
            </div>

            <div style="padding: 24px;">
                @include('profile.partials.update-profile-information-form')
            </div>

        </section>

        <!-- UPDATE PASSWORD -->
        <section class="panel form-panel">

            <div class="form-panel-head">
                <div class="form-head-icon">
                    @include('components.icon', [
                        'name' => 'shield',
                        'size' => 23
                    ])
                </div>

                <div>
                    <h3>Update Password</h3>
                    <p>
                        Change your password to keep your
                        account secure.
                    </p>
                </div>
            </div>

            <div style="padding: 24px;">
                @include('profile.partials.update-password-form')
            </div>

        </section>

        <!-- DELETE ACCOUNT -->
        <section class="panel form-panel">

            <div class="form-panel-head">
                <div class="form-head-icon">
                    @include('components.icon', [
                        'name' => 'shield',
                        'size' => 23
                    ])
                </div>

                <div>
                    <h3>Delete Account</h3>
                    <p>
                        Permanently remove your account.
                    </p>
                </div>
            </div>

            <div style="padding: 24px;">
                @include('profile.partials.delete-user-form')
            </div>

        </section>

    </div>

    <!-- INFORMATION SIDEBAR -->
    <aside class="form-aside">

        <span class="aside-icon">
            @include('components.icon', [
                'name' => 'shield',
                'size' => 23
            ])
        </span>

        <h3>Your account, your control.</h3>

        <p>
            Keep your account details accurate and
            your password secure. Profile changes
            are saved directly to your account.
        </p>

        <div class="aside-rule"></div>

        <span class="aside-caption">
            TFA8 · ACCOUNT MANAGEMENT
        </span>

    </aside>

</div>

@endsection

