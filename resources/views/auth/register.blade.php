@extends('layouts.app')

@section('title', session('otp_email') ? 'Verify Email — InkAura Studio' : 'Create Account — InkAura Studio')

@push('styles')
<style>
    .ia-auth-page {
        min-height: calc(100vh - 84px);
        padding: 40px 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        background: transparent;
    }
    .ia-auth-card {
        position: relative;
        z-index: 3;
        width: 100%;
        max-width: 450px;
        padding: 34px 34px;
        border: 1px solid rgba(229, 185, 92, 0.44);
        border-radius: 20px;
        background:
            radial-gradient(circle at 18% 0%, rgba(16, 110, 80, 0.28), transparent 55%),
            radial-gradient(circle at 88% 95%, rgba(217, 155, 38, 0.20), transparent 50%),
            rgba(9, 14, 12, 0.90);
        box-shadow: 0 30px 75px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(255, 255, 255, 0.05) inset;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        color: #F7F1E3;
        transition: transform .3s ease, border-color .3s ease;
    }
    .ia-auth-card:hover {
        transform: perspective(1000px) translateY(-4px);
        border-color: rgba(244, 206, 106, 0.72);
    }

    .ia-auth-logo-wrap { display: flex; justify-content: center; margin-bottom: 12px; }
    .ia-auth-logo { width: 70px; height: 70px; object-fit: cover; border-radius: 50%; border: 2px solid #E5B95C; box-shadow: 0 10px 26px rgba(229, 185, 92, 0.35); }
    .ia-auth-header { text-align: center; margin-bottom: 18px; }
    .ia-auth-eyebrow {
        display: inline-block; padding: 5px 14px; border-radius: 999px;
        background: rgba(15, 96, 70, 0.36); border: 1px solid rgba(229, 185, 92, 0.45);
        color: #F4CE6A; font-size: 10px; font-weight: 700; letter-spacing: 2.2px; text-transform: uppercase; margin-bottom: 8px;
    }
    .ia-auth-title { color: #FFFFFF; font-family: 'Cormorant Garamond', serif; font-size: 29px; font-weight: 700; }

    .ia-auth-label { display: block; margin-bottom: 5px; color: #E8DFCC; font-size: 12px; font-weight: 600; }
    .ia-auth-input-wrap { position: relative; margin-bottom: 13px; }
    .ia-auth-input {
        width: 100%; min-height: 42px; padding: 9px 13px;
        border: 1px solid rgba(229, 185, 92, 0.36); border-radius: 10px; outline: none;
        background: rgba(16, 26, 22, 0.92) !important; color: #FFFFFF !important; font-size: 13.5px;
    }
    .ia-auth-input::placeholder { color: rgba(232, 223, 204, 0.48); }
    .ia-auth-input:focus {
        border-color: #F4CE6A; background: rgba(12, 22, 18, 0.98) !important;
        box-shadow: 0 0 0 3px rgba(229, 185, 92, 0.20);
    }
    .ia-otp-input { letter-spacing: 10px; font-size: 18px; font-weight: 700; text-align: center; color: #F4CE6A !important; }
    .ia-password-input { padding-right: 42px; }
    .ia-eye-toggle {
        width: 40px; height: 42px; position: absolute; top: 0; right: 0;
        display: grid; place-items: center; border: 0; background: transparent; color: #E5B95C; cursor: pointer;
    }
    .ia-auth-submit {
        width: 100%; min-height: 46px; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 8px;
        border: 1px solid rgba(255, 232, 168, 0.65); border-radius: 999px;
        background: linear-gradient(135deg, #0D5E46 0%, #B88322 52%, #F6CF6B 100%);
        color: #FFFFFF; font-size: 13px; font-weight: 800; letter-spacing: .8px; text-transform: uppercase; cursor: pointer;
        box-shadow: 0 12px 30px rgba(217, 155, 38, 0.32); transition: transform .25s ease, box-shadow .25s ease;
    }
    .ia-auth-submit:hover { transform: translateY(-2px); box-shadow: 0 16px 36px rgba(217, 155, 38, 0.48); }
    .ia-auth-footer { margin-top: 18px; text-align: center; color: #C9C0AE; font-size: 12.5px; }
    .ia-auth-footer a, .ia-auth-footer button { color: #F4CE6A; font-weight: 700; background: none; border: none; cursor: pointer; }
    .ia-auth-alert { margin-bottom: 12px; padding: 10px 12px; border-radius: 10px; border: 1px solid rgba(229, 185, 92, .45); background: rgba(13, 62, 46, 0.55); color: #F9E6B3; font-size: 12px; }
    .ia-auth-alert.error { border-color: rgba(248, 113, 113, 0.6); background: rgba(127, 29, 29, 0.55); color: #FEE2E2; }
</style>
@endpush

@section('content')
<section class="ia-auth-page">
    <div class="ia-auth-card">
        <div class="ia-auth-logo-wrap">
            <img src="{{ asset('images/logo.jpeg') }}" alt="InkAura Studio" class="ia-auth-logo">
        </div>

        @if(session('otp_email') && !auth()->check())
            <div class="ia-auth-header">
                <div class="ia-auth-eyebrow">Verification Required</div>
                <h1 class="ia-auth-title">Enter Verification Code</h1>
            </div>
            @if(session('status'))<div class="ia-auth-alert">{{ session('status') }}</div>@endif
            @if($errors->any())
                <div class="ia-auth-alert error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            @endif
            <p style="color:#D8D1C2;font-size:12.5px;text-align:center;margin-bottom:14px;">
                A 6-digit code was sent to <strong style="color:#F4CE6A;">{{ session('otp_email') }}</strong>
            </p>
            <form method="POST" action="{{ route('otp.verify.submit') }}">
                @csrf
                <label class="ia-auth-label text-center" for="otp">6-Digit OTP</label>
                <div class="ia-auth-input-wrap">
                    <input class="ia-auth-input ia-otp-input" id="otp" type="text" name="otp" maxlength="6" placeholder="------" required autofocus autocomplete="off">
                </div>
                <button type="submit" class="ia-auth-submit">Verify Account <i class="fa-solid fa-check"></i></button>
            </form>
            <div class="ia-auth-footer">
                <a href="{{ route('account.switch') }}">Cancel / Use Different Account</a>
            </div>
        @else
            <div class="ia-auth-header">
                <div class="ia-auth-eyebrow">Join InkAura Studio</div>
                <h1 class="ia-auth-title">Create an Account</h1>
            </div>
            @if(session('status'))<div class="ia-auth-alert">{{ session('status') }}</div>@endif
            @if($errors->any())
                <div class="ia-auth-alert error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            @endif
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <label class="ia-auth-label" for="name">Full Name</label>
                <div class="ia-auth-input-wrap">
                    <input class="ia-auth-input" id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Your Full Name" required autofocus>
                </div>

                <label class="ia-auth-label" for="email">Email Address</label>
                <div class="ia-auth-input-wrap">
                    <input class="ia-auth-input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                </div>

                <label class="ia-auth-label" for="password">Password</label>
                <div class="ia-auth-input-wrap">
                    <input class="ia-auth-input ia-password-input" id="password" type="password" name="password" placeholder="Create password" required>
                    <button class="ia-eye-toggle" type="button" data-password-toggle="password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                </div>

                <label class="ia-auth-label" for="password_confirmation">Confirm Password</label>
                <div class="ia-auth-input-wrap">
                    <input class="ia-auth-input ia-password-input" id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm password" required>
                    <button class="ia-eye-toggle" type="button" data-password-toggle="password_confirmation" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                </div>

                <button type="submit" class="ia-auth-submit">Register &amp; Send Code <i class="fa-solid fa-paper-plane"></i></button>
            </form>
            <div class="ia-auth-footer">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('click', function (event) {
    const toggle = event.target.closest('[data-password-toggle]');
    if (!toggle) return;
    const input = document.getElementById(toggle.getAttribute('data-password-toggle'));
    if (!input) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    const icon = toggle.querySelector('i');
    if (icon) { icon.classList.toggle('fa-eye', !show); icon.classList.toggle('fa-eye-slash', show); }
});
</script>
@endpush
