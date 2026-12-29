@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')

    <div class="ia-profile-page">

        <div class="container">

            {{-- =====================================================
                 PAGE INTRO
            ====================================================== --}}

            <div class="ia-profile-intro">

                <span class="ia-profile-eyebrow">
                    INKAURA STUDIO
                </span>

                <h1>
                    Profile <span>Settings</span>
                </h1>

                <p>
                    Manage your personal information, profile picture
                    and account security.
                </p>

            </div>


            {{-- =====================================================
                 PROFILE INFORMATION
            ====================================================== --}}

            <div class="ia-profile-card">

                @include(
                    'profile.partials.update-profile-information-form'
                )

            </div>


            {{-- =====================================================
                 PASSWORD
            ====================================================== --}}

            <div class="ia-profile-card">

                @include(
                    'profile.partials.update-password-form'
                )

            </div>


            {{-- =====================================================
                 DELETE ACCOUNT
            ====================================================== --}}

            <div class="ia-profile-card ia-profile-danger-card">

                @include(
                    'profile.partials.delete-user-form'
                )

            </div>

        </div>

    </div>


    {{-- =============================================================
         PROFILE SETTINGS STYLES
         Existing InkAura colors/design are intentionally preserved.
    ============================================================= --}}

    <style>

        .ia-profile-page {
            padding: 55px 0 90px;
            min-height: 75vh;
        }

        .ia-profile-intro {
            max-width: 800px;
            margin: 0 auto 38px;
            text-align: center;
        }

        .ia-profile-eyebrow {
            color: #c9a961;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 4px;
        }

        .ia-profile-intro h1 {
            margin: 8px 0 7px;
            color: #f8f5ee;
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(42px, 5vw, 64px);
            font-weight: 500;
            line-height: 1;
        }

        .ia-profile-intro h1 span {
            color: #e5c77f;
            font-style: italic;
        }

        .ia-profile-intro p {
            max-width: 600px;
            margin: 0 auto;
            color: #aaa7a0;
            font-size: 13px;
            line-height: 1.8;
        }

        .ia-profile-card {
            max-width: 950px;
            margin: 0 auto 25px;
            padding: 32px;
            background: rgba(17,17,20,.92);
            border: 1px solid rgba(201,169,97,.22);
            box-shadow: 0 24px 70px rgba(0,0,0,.28);
        }

        .ia-profile-card section {
            color: #f8f5ee;
        }

        .ia-profile-card h2 {
            color: #f8f5ee !important;
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 500;
        }

        .ia-profile-card header p {
            color: #aaa7a0 !important;
            font-size: 13px;
            line-height: 1.7;
        }

        .ia-profile-card label {
            color: #d5d0c6 !important;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .ia-profile-card input[type="text"],
        .ia-profile-card input[type="email"],
        .ia-profile-card input[type="password"],
        .ia-profile-card input[type="file"] {
            width: 100%;
            min-height: 46px;
            padding: 10px 13px;
            border: 1px solid rgba(201,169,97,.25);
            border-radius: 0;
            outline: none;
            background: #111114;
            color: #f8f5ee;
            font-size: 13px;
            transition:
                border-color .25s ease,
                box-shadow .25s ease;
        }

        .ia-profile-card input:focus {
            border-color: #c9a961;
            box-shadow: 0 0 0 2px rgba(201,169,97,.08);
        }

        .ia-profile-card input::placeholder {
            color: #77736c;
        }

        .ia-profile-card button[type="submit"],
        .ia-profile-card .bg-gray-800 {
            border-radius: 0;
        }

        .ia-profile-card .text-gray-600,
        .ia-profile-card .text-gray-800,
        .ia-profile-card .text-gray-900 {
            color: #aaa7a0 !important;
        }

        .ia-profile-card .text-green-600 {
            color: #8acb8f !important;
        }

        .ia-profile-card .text-red-600 {
            color: #dc8d8d !important;
        }

        .ia-profile-card .underline {
            color: #c9a961 !important;
        }

        .ia-profile-danger-card {
            border-color: rgba(180,85,85,.22);
        }

        .ia-profile-danger-card h2 {
            color: #e4a0a0 !important;
        }

        .ia-profile-danger-card header p {
            color: #aaa7a0 !important;
        }

        @media (max-width: 767px) {

            .ia-profile-page {
                padding: 35px 0 60px;
            }

            .ia-profile-card {
                padding: 22px 18px;
            }

            .ia-profile-intro {
                margin-bottom: 28px;
            }

        }

    </style>

@endsection