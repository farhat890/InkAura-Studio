
<section class="ia-delete-account space-y-6">
    <header>
        <h2 class="text-lg font-medium">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please download any information you wish to retain.') }}
        </p>
    </header>

    {{-- Send OTP --}}
    <form method="POST" action="{{ route('profile.delete-otp.send') }}">
        @csrf

        <button type="submit" class="ia-gold-button">
            Send Email Verification Code
        </button>
    </form>

    @if (session('delete_otp_sent'))
        <p class="ia-success-message">
            {{ session('delete_otp_sent') }}
        </p>
    @endif

    @if (session('delete_otp_verified'))
        <p class="ia-success-message">
            {{ session('delete_otp_verified') }}
        </p>
    @endif

    @if ($errors->userDeletion->has('deleteOtp'))
        <p class="ia-error-message">
            {{ $errors->userDeletion->first('deleteOtp') }}
        </p>
    @endif

    {{-- Verify OTP --}}
    <div class="ia-otp-box">
        <h3>Verify Your Email</h3>

        <p>
            Enter the 6-digit verification code sent to your registered email.
        </p>

        <form method="POST" action="{{ route('profile.delete-otp.verify') }}">
            @csrf

            <label for="delete_account_otp">Email Verification Code</label>

            <input
                id="delete_account_otp"
                type="text"
                name="otp"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                minlength="6"
                placeholder="Enter 6-digit OTP"
                required
            >

            @if ($errors->userDeletion->has('otp'))
                <p class="ia-error-message">
                    {{ $errors->userDeletion->first('otp') }}
                </p>
            @endif

            <button type="submit" class="ia-gold-button">
                Verify OTP
            </button>
        </form>
    </div>

    {{-- Delete account after OTP verification --}}
    <div class="ia-delete-confirm-box">
        <h3>Confirm Account Deletion</h3>

        <p>
            After email verification, enter your current password to permanently delete your account.
        </p>

        <form
            method="POST"
            action="{{ route('profile.destroy') }}"
            onsubmit="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.');"
        >
            @csrf
            @method('DELETE')

            <label for="delete_account_password">
                Current Password
            </label>

            <input
                id="delete_account_password"
                type="password"
                name="password"
                autocomplete="current-password"
                placeholder="Enter your current password"
                required
            >

            @if ($errors->userDeletion->has('password'))
                <p class="ia-error-message">
                    {{ $errors->userDeletion->first('password') }}
                </p>
            @endif

            <button type="submit" class="ia-gold-button">
                Delete Account
            </button>
        </form>
    </div>
</section>

<style>
    .ia-delete-account {
        color: #f8f5ee;
    }

    .ia-delete-account h2 {
        color: #e5c77f !important;
    }

    .ia-delete-account h3 {
        margin-bottom: 10px;
        color: #e5c77f;
        font-size: 19px;
        font-weight: 500;
    }

    .ia-delete-account header p,
    .ia-delete-account .ia-otp-box > p,
    .ia-delete-account .ia-delete-confirm-box > p {
        color: #aaa7a0 !important;
        line-height: 1.8;
    }

    .ia-delete-account .ia-gold-button {
        display: inline-block;
        margin-top: 14px;
        padding: 12px 24px;
        border: 1px solid #c9a961;
        border-radius: 0;
        background: #c9a961 !important;
        color: #111114 !important;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .ia-delete-account .ia-gold-button:hover {
        background: #e5c77f !important;
        border-color: #e5c77f;
        color: #000 !important;
    }

    .ia-delete-account .ia-otp-box,
    .ia-delete-account .ia-delete-confirm-box {
        margin-top: 22px;
        padding: 22px;
        border: 1px solid rgba(201, 169, 97, .35);
        background: #111114;
    }

    .ia-delete-account label {
        display: block;
        margin-top: 15px;
        margin-bottom: 8px;
        color: #d5d0c6 !important;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .ia-delete-account input[type="text"],
    .ia-delete-account input[type="password"] {
        display: block;
        width: 100%;
        max-width: 450px;
        min-height: 46px;
        padding: 11px 13px;
        border: 1px solid rgba(201, 169, 97, .4);
        border-radius: 0;
        outline: none;
        background: #0b0b0d !important;
        color: #f8f5ee !important;
    }

    .ia-delete-account input:focus {
        border-color: #c9a961;
        box-shadow: 0 0 0 2px rgba(201, 169, 97, .12);
    }

    .ia-delete-account input::placeholder {
        color: #77736c;
    }

    .ia-delete-account .ia-success-message {
        margin-top: 12px;
        color: #8acb8f;
        font-size: 13px;
    }

    .ia-delete-account .ia-error-message {
        margin-top: 8px;
        color: #e4a0a0;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .ia-delete-account .ia-otp-box,
        .ia-delete-account .ia-delete-confirm-box {
            padding: 16px;
        }

        .ia-delete-account .ia-gold-button {
            width: 100%;
        }
    }
</style>