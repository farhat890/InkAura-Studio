@extends('layouts.app')

@section('title', 'Verify Your Email — InkAura Studio')

@section('content')
@php
    $verifyUser = auth()->user();
    $verifyEmail = $verifyUser->email ?? session('otp_email') ?? '';
@endphp

<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-7 col-lg-5">
            <div class="p-4 p-md-5"
                 style="border-radius:20px;border:1px solid rgba(229,185,92,0.44);background:radial-gradient(circle at 15% 0%,rgba(16,110,80,0.28),transparent 55%),rgba(9,14,12,0.92);backdrop-filter:blur(20px);box-shadow:0 30px 75px rgba(0,0,0,0.65);color:#F7F1E3;">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="InkAura Studio"
                         style="width:74px;height:74px;border-radius:50%;object-fit:cover;border:2px solid #E5B95C;box-shadow:0 10px 26px rgba(229,185,92,0.35);margin:0 auto 14px;">
                    <div class="section-eyebrow mb-1" style="color:#F4CE6A;">Email Verification</div>
                    <h2 class="section-title mb-2" style="font-size:2rem;color:#FFFFFF;">Verify Your <span class="gold-italic" style="color:#E7BE67;">Account</span></h2>
                    @if($verifyEmail)
                        <p class="small mb-0" style="color:#D8D1C2;">
                            Account: <strong style="color:#F4CE6A;">{{ $verifyEmail }}</strong>
                        </p>
                    @endif
                </div>

                @if (session('status') === 'verification-link-sent' || session('status') === 'verification-code-sent')
                    <div class="alert small py-2 mb-3 text-center" style="background:rgba(13,94,70,0.45);border:1px solid rgba(110,231,183,0.45);color:#D1FAE5;">
                        A 6-digit verification code has been sent to <strong>{{ $verifyEmail }}</strong>. Check your Gmail Inbox or Spam folder.
                    </div>
                @elseif (session('status') === 'verification-local-code')
                    <div class="alert small py-2 mb-3 text-center" style="background:rgba(146,64,14,0.45);border:1px solid rgba(251,191,36,0.45);color:#FEF3C7;">
                        Could not reach Gmail SMTP right now. Please try Resend OTP Code or switch accounts below.
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert small py-2 mb-3 text-center" style="background:rgba(127,29,29,0.55);border:1px solid rgba(248,113,113,0.55);color:#FEE2E2;">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('otp.verify.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="otp" class="form-label d-block text-center fw-semibold small text-uppercase" style="letter-spacing:1.8px;color:#F4CE6A;">
                            Enter 6-Digit Verification Code
                        </label>
                        <input id="otp" type="text" name="otp" required autofocus maxlength="6"
                               autocomplete="one-time-code" inputmode="numeric" placeholder="------"
                               class="form-control text-center fw-bold"
                               style="font-size:1.5rem;letter-spacing:10px;padding:12px;background:rgba(16,26,22,0.94);color:#F4CE6A;border:1.5px solid rgba(229,185,92,0.48);border-radius:12px;">
                    </div>

                    <button type="submit" class="btn-gold w-100 py-3">
                        <i class="fa-solid fa-circle-check"></i> Verify Account Now
                    </button>
                </form>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3" style="border-top:1px solid rgba(229,185,92,0.22);">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm"
                                style="border-radius:999px;background:rgba(15,96,70,0.48);border:1px solid rgba(229,185,92,0.45);color:#F8E7BA;font-weight:600;padding:7px 14px;">
                            <i class="fa-solid fa-rotate-right me-1"></i> Resend OTP Code
                        </button>
                    </form>

                    <a href="{{ route('account.switch') }}" class="btn btn-sm"
                       style="border-radius:999px;background:linear-gradient(135deg,#991B1B,#D97706);border:1px solid rgba(255,255,255,0.25);color:#FFFFFF;font-weight:700;padding:7px 14px;">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Switch Account
                    </a>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="small" style="color:#E7BE67;text-decoration:underline;">
                        ← Back to Homepage
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
