@extends('layouts.app')

@section('title', 'Sign In — InkAura Studio')

@push('styles')
<style>
    .ia-auth-page {
        min-height: calc(100vh - 84px);
        padding: 44px 16px;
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
        max-width: 440px;
        padding: 36px 34px;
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
        transform-style: preserve-3d;
        transition: transform .3s ease, border-color .3s ease;
    }
    .ia-auth-card:hover {
        transform: perspective(1000px) translateY(-4px);
        border-color: rgba(244, 206, 106, 0.72);
    }

    .ia-auth-logo-wrap { display: flex; justify-content: center; margin-bottom: 14px; }
    .ia-auth-logo {
        width: 74px; height: 74px; object-fit: cover; border-radius: 50%;
        border: 2px solid #E5B95C; box-shadow: 0 10px 26px rgba(229, 185, 92, 0.35);
    }
    .ia-auth-header { text-align: center; margin-bottom: 22px; }
    .ia-auth-eyebrow {
        display: inline-block; padding: 5px 14px; border-radius: 999px;
        background: rgba(15, 96, 70, 0.36); border: 1px solid rgba(229, 185, 92, 0.45);
        color: #F4CE6A; font-size: 10px; font-weight: 700; letter-spacing: 2.2px; text-transform: uppercase; margin-bottom: 8px;
    }
    .ia-auth-title { color: #FFFFFF; font-family: 'Cormorant Garamond', serif; font-size: 31px; font-weight: 700; }

    .ia-auth-label { display: block; margin-bottom: 6px; color: #E8DFCC; font-size: 12px; font-weight: 600; }
    .ia-auth-input-wrap { position: relative; margin-bottom: 15px; }
    .ia-auth-input {
        width: 100%; min-height: 44px; padding: 10px 14px;
        border: 1px solid rgba(229, 185, 92, 0.36); border-radius: 10px; outline: none;
        background: rgba(16, 26, 22, 0.92) !important; color: #FFFFFF !important; font-size: 13.5px;
    }
    .ia-auth-input::placeholder { color: rgba(232, 223, 204, 0.48); }
    .ia-auth-input:focus {
        border-color: #F4CE6A; background: rgba(12, 22, 18, 0.98) !important;
        box-shadow: 0 0 0 3px rgba(229, 185, 92, 0.20);
    }
    .ia-password-input { padding-right: 44px; }
    .ia-eye-toggle {
        width: 42px; height: 44px; position: absolute; top: 0; right: 0;
        display: grid; place-items: center; border: 0; background: transparent; color: #E5B95C; cursor: pointer;
    }
    .ia-auth-options { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 2px 0 20px; color: #D5CCB8; font-size: 12px; }
    .ia-auth-options a { color: #F4CE6A; font-weight: 600; }
    .ia-auth-submit {
        width: 100%; min-height: 46px; display: flex; align-items: center; justify-content: center; gap: 8px;
        border: 1px solid rgba(255, 232, 168, 0.65); border-radius: 999px;
        background: linear-gradient(135deg, #0D5E46 0%, #B88322 52%, #F6CF6B 100%);
        color: #FFFFFF; font-size: 13px; font-weight: 800; letter-spacing: .8px; text-transform: uppercase; cursor: pointer;
        box-shadow: 0 12px 30px rgba(217, 155, 38, 0.32); transition: transform .25s ease, box-shadow .25s ease;
    }
    .ia-auth-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 36px rgba(217, 155, 38, 0.48);
    }
    .ia-auth-footer { margin-top: 20px; text-align: center; color: #C9C0AE; font-size: 12.5px; }
    .ia-auth-footer a { color: #F4CE6A; font-weight: 700; }
    .ia-auth-alert { margin-bottom: 14px; padding: 10px 12px; border-radius: 10px; border: 1px solid rgba(229, 185, 92, .45); background: rgba(13, 62, 46, 0.55); color: #F9E6B3; font-size: 12px; }
    .ia-auth-alert.error { border-color: rgba(248, 113, 113, 0.6); background: rgba(127, 29, 29, 0.55); color: #FEE2E2; }
</style>
@endpush

@section('content')
<section class="ia-auth-page">
    <div class="ia-auth-card">
        <div class="ia-auth-logo-wrap">
            <img src="{{ asset('images/logo.jpeg') }}" alt="InkAura Studio" class="ia-auth-logo">
        </div>

        <div class="ia-auth-header">
            <div class="ia-auth-eyebrow">Welcome Back</div>
            <h1 class="ia-auth-title">Sign In to Your Account</h1>
        </div>

        @if(session('status'))
            <div class="ia-auth-alert">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="ia-auth-alert error">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="ia-auth-label" for="login_email">Email Address</label>
            <div class="ia-auth-input-wrap">
                <input class="ia-auth-input" id="login_email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
            </div>

            <label class="ia-auth-label" for="login_password">Password</label>
            <div class="ia-auth-input-wrap">
                <input class="ia-auth-input ia-password-input" id="login_password" type="password" name="password" placeholder="Enter your password" required>
                <button class="ia-eye-toggle" type="button" data-password-toggle="login_password" aria-label="Show password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>

            <div class="ia-auth-options">
                <label style="cursor:pointer;"><input type="checkbox" name="remember" value="1"> Remember me</label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="ia-auth-submit">
                Sign In <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <div class="ia-auth-footer">
            Don't have an account? <a href="{{ route('register') }}">Create an account</a>
            <div style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(229,185,92,0.2);display:flex;justify-content:center;gap:14px;flex-wrap:wrap;">
                <a href="{{ route('artist.register') }}"><i class="fa-solid fa-palette me-1"></i>Artist Portal</a>
            </div>
        </div>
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
