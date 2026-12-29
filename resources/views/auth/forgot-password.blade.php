@extends('layouts.app')

@section('title', 'Forgot Password | InkAura Studio')

@section('content')
<section style="min-height: 80vh; display: grid; place-items: center; padding: 48px 16px;">
    <div style="width: min(460px, 100%); background: rgba(9, 17, 14, 0.92); backdrop-filter: blur(20px); border: 1px solid rgba(229, 185, 92, 0.36); border-radius: 20px; padding: 36px 30px; box-shadow: 0 28px 65px rgba(0, 0, 0, 0.62);">
        <div class="text-center mb-4">
            <span style="display: inline-block; padding: 6px 14px; border-radius: 999px; background: rgba(229, 185, 92, 0.14); border: 1px solid rgba(229, 185, 92, 0.45); color: #F7D782; font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                Password Recovery
            </span>
            <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 700; color: #FFFFFF; margin: 12px 0 6px;">Forgot Password</h1>
            <p style="color: #D4CCBC; font-size: 13.5px; margin: 0;">Enter your email address and we will send you a password reset link.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success py-2" style="font-size: 13px;">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger py-2" style="font-size: 13px;">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label" style="color: #FCE9B2; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; font-weight: 700;">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control" placeholder="name@gmail.com">
            </div>

            <button type="submit" class="btn-gold w-100 py-3">
                <i class="fas fa-envelope me-1"></i> Email Password Reset Link
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" style="color: #F4CE6A; font-size: 13px; font-weight: 600;">Back to Sign In</a>
        </div>
    </div>
</section>
@endsection
