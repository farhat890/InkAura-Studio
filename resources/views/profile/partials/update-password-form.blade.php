
<section class="ia-update-password">
    <header>
        <h2 class="text-lg font-medium">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="POST"
          action="{{ route('password.update') }}"
          class="mt-6 space-y-6">

        @csrf
        @method('PUT')

        {{-- Current Password --}}
        <div>
            <x-input-label
                for="update_password_current_password"
                :value="__('Current Password')"
            />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="current-password"
                required
            />

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>

        {{-- New Password --}}
        <div>
            <x-input-label
                for="update_password_password"
                :value="__('New Password')"
            />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
                required
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />
        </div>

        {{-- Confirm Password --}}
        <div>
            <x-input-label
                for="update_password_password_confirmation"
                :value="__('Confirm Password')"
            />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
                required
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        {{-- Save Button --}}
        <div class="ia-password-actions">

            <button type="submit" class="ia-gold-save-button">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <p class="ia-password-success">
                    {{ __('Password updated successfully.') }}
                </p>
            @endif

        </div>
    </form>
</section>

<style>
    .ia-update-password {
        color: #f8f5ee;
    }

    .ia-update-password h2 {
        color: #e5c77f !important;
        font-family: 'Cormorant Garamond', serif;
        font-size: 28px;
        font-weight: 500;
    }

    .ia-update-password header p {
        color: #aaa7a0 !important;
        font-size: 13px;
        line-height: 1.8;
    }

    .ia-update-password label {
        display: block;
        margin-bottom: 8px;
        color: #d5d0c6 !important;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .ia-update-password input[type="password"] {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 10px 13px;
        border: 1px solid rgba(201, 169, 97, .35);
        border-radius: 0;
        outline: none;
        background: #111114 !important;
        color: #f8f5ee !important;
        font-size: 13px;
        box-shadow: none;
        transition: border-color .2s ease;
    }

    .ia-update-password input[type="password"]:focus {
        border-color: #c9a961;
        box-shadow: 0 0 0 2px rgba(201, 169, 97, .1);
    }

    .ia-update-password input::placeholder {
        color: #77736c;
    }

    .ia-password-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    .ia-update-password .ia-gold-save-button {
        display: inline-block;
        min-width: 100px;
        padding: 12px 28px;
        border: 1px solid #c9a961 !important;
        border-radius: 0 !important;
        background: #c9a961 !important;
        color: #111114 !important;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: none !important;
        transition: background .2s ease, border-color .2s ease;
    }

    .ia-update-password .ia-gold-save-button:hover {
        background: #e5c77f !important;
        border-color: #e5c77f !important;
        color: #000 !important;
    }

    .ia-password-success {
        color: #8acb8f !important;
        font-size: 13px;
    }

    .ia-update-password .text-red-600 {
        color: #e4a0a0 !important;
    }

    @media (max-width: 600px) {
        .ia-password-actions {
            align-items: flex-start;
        }

        .ia-update-password .ia-gold-save-button {
            width: 100%;
        }
    }
</style>
