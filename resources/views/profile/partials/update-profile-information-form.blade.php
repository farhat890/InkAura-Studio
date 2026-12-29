<section>

    <header>

        <div class="d-flex align-items-start gap-3">

            <div
                style="
                    width:44px;
                    height:44px;
                    flex:0 0 44px;
                    display:grid;
                    place-items:center;
                    border:1px solid rgba(201,169,97,.25);
                    color:#c9a961;
                    background:rgba(201,169,97,.05);
                "
            >
                <i class="fa-regular fa-user"></i>
            </div>

            <div>

                <h2 class="text-lg font-medium">
                    {{ __('Profile Information') }}
                </h2>

                <p class="mt-1 text-sm">
                    {{ __("Update your name, username, email address and profile picture.") }}
                </p>

            </div>

        </div>

    </header>


    {{-- =============================================================
         EMAIL VERIFICATION
    ============================================================= --}}

    <form
        id="send-verification"
        method="post"
        action="{{ route('verification.send') }}"
    >
        @csrf
    </form>


    {{-- =============================================================
         PROFILE UPDATE
    ============================================================= --}}

    <form
        method="post"
        action="{{ route('profile.update') }}"
        enctype="multipart/form-data"
        class="mt-6 space-y-6"
    >

        @csrf
        @method('patch')


        {{-- =========================================================
             PROFILE PICTURE
        ========================================================== --}}

        <div>

            <label
                for="avatar"
                class="block text-sm font-medium"
            >
                {{ __('Profile Picture') }}
            </label>

            <div
                class="d-flex align-items-center gap-3 mt-3"
                style="flex-wrap:wrap;"
            >

                @if ($user->avatar)

                    <img
                        id="profile-avatar-preview"
                        src="{{ asset('storage/' . $user->avatar) }}"
                        alt="{{ $user->name }}"
                        style="
                            width:86px;
                            height:86px;
                            object-fit:cover;
                            border-radius:50%;
                            border:1px solid #c9a961;
                        "
                    >

                @else

                    <div
                        id="profile-avatar-placeholder"
                        style="
                            width:86px;
                            height:86px;
                            display:grid;
                            place-items:center;
                            border-radius:50%;
                            border:1px solid #c9a961;
                            background:#111114;
                            color:#e5c77f;
                            font-family:'Cormorant Garamond',serif;
                            font-size:32px;
                        "
                    >
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                @endif


                <div>

                    <input
                        id="avatar"
                        name="avatar"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <p
                        class="mt-2 mb-0"
                        style="
                            color:#77736c;
                            font-size:11px;
                        "
                    >
                        JPG, JPEG, PNG or WEBP. Maximum size: 4 MB.
                    </p>

                    <x-input-error
                        class="mt-2"
                        :messages="$errors->get('avatar')"
                    />

                </div>

            </div>

        </div>


        {{-- =========================================================
             NAME
        ========================================================== --}}

        <div>

            <x-input-label
                for="name"
                :value="__('Full Name')"
            />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('name')"
            />

        </div>


        {{-- =========================================================
             USERNAME
        ========================================================== --}}

        <div>

            <x-input-label
                for="username"
                :value="__('Username')"
            />

            <div
                class="d-flex align-items-center mt-1"
                style="
                    border:1px solid rgba(201,169,97,.25);
                    background:#111114;
                "
            >

                <span
                    style="
                        padding-left:13px;
                        color:#c9a961;
                        font-weight:600;
                    "
                >
                    @
                </span>

                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username', $user->username) }}"
                    autocomplete="username"
                    placeholder="username"
                    style="
                        width:100%;
                        min-height:44px;
                        padding:10px 13px 10px 5px;
                        border:0;
                        outline:0;
                        background:transparent;
                        color:#f8f5ee;
                    "
                >

            </div>

            <p
                class="mt-2 mb-0"
                style="
                    color:#77736c;
                    font-size:11px;
                "
            >
                3–30 characters. Letters, numbers, dashes and underscores.
            </p>

            <x-input-error
                class="mt-2"
                :messages="$errors->get('username')"
            />

        </div>


        {{-- =========================================================
             EMAIL
        ========================================================== --}}

        <div>

            <x-input-label
                for="email"
                :value="__('Email')"
            />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('email')"
            />


            @if (
                $user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail
                && ! $user->hasVerifiedEmail()
            )

                <div>

                    <p
                        class="text-sm mt-2"
                        style="color:#aaa7a0;"
                    >

                        {{ __('Your email address is unverified.') }}

                        <button
                            form="send-verification"
                            class="underline text-sm"
                            style="
                                color:#c9a961;
                                background:transparent;
                                border:0;
                                padding:0;
                            "
                        >
                            {{ __('Click here to re-send the verification email.') }}
                        </button>

                    </p>


                    @if (session('status') === 'verification-link-sent')

                        <p
                            class="mt-2 font-medium text-sm"
                            style="color:#8acb8f;"
                        >
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>

                    @endif

                </div>

            @endif

        </div>


        {{-- =========================================================
             SAVE PROFILE
        ========================================================== --}}

        <div class="d-flex align-items-center gap-3">

            <button
                type="submit"
                class="ia-gold-action-button"
            >
                <i class="fa-solid fa-floppy-disk me-2"></i>
                {{ __('Save Profile') }}
            </button>


            @if (session('status') === 'profile-updated')

                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm mb-0"
                    style="color:#8acb8f;"
                >
                    <i class="fa-solid fa-circle-check me-1"></i>
                    {{ __('Profile saved successfully.') }}
                </p>

            @endif

        </div>

    </form>


    {{-- =============================================================
         APPEARANCE
    ============================================================= --}}

    <div
        class="mt-5 pt-4"
        style="
            border-top:1px solid rgba(201,169,97,.18);
        "
    >

        <div class="d-flex align-items-start gap-3">

            <div
                style="
                    width:44px;
                    height:44px;
                    flex:0 0 44px;
                    display:grid;
                    place-items:center;
                    border:1px solid rgba(201,169,97,.25);
                    color:#c9a961;
                    background:rgba(201,169,97,.05);
                "
            >
                <i class="fa-solid fa-display"></i>
            </div>

            <div>

                <h3
                    style="
                        margin:0;
                        color:#f8f5ee;
                        font-family:'Cormorant Garamond',serif;
                        font-size:24px;
                    "
                >
                    Appearance
                </h3>

                <p
                    class="mt-1"
                    style="
                        color:#aaa7a0;
                        font-size:13px;
                    "
                >
                    Choose your preferred website theme.
                </p>

            </div>

        </div>


        <form
            method="post"
            action="{{ route('profile.appearance.update') }}"
            class="mt-4"
        >

            @csrf
            @method('patch')


            <div class="row g-3">

                {{-- DARK --}}

                <div class="col-md-6">

                    <label
                        style="
                            display:block;
                            cursor:pointer;
                            border:1px solid
                                {{ ($user->theme ?? 'dark') === 'dark'
                                    ? '#c9a961'
                                    : 'rgba(201,169,97,.22)' }};
                            background:#111114;
                            padding:18px;
                        "
                    >

                        <div class="d-flex align-items-center gap-3">

                            <input
                                type="radio"
                                name="theme"
                                value="dark"
                                {{ ($user->theme ?? 'dark') === 'dark'
                                    ? 'checked'
                                    : '' }}
                            >

                            <div>

                                <strong
                                    style="
                                        display:block;
                                        color:#f8f5ee;
                                    "
                                >
                                    Dark
                                </strong>

                                <span
                                    style="
                                        color:#aaa7a0;
                                        font-size:11px;
                                    "
                                >
                                    InkAura signature appearance
                                </span>

                            </div>

                        </div>

                    </label>

                </div>


                {{-- LIGHT --}}

                <div class="col-md-6">

                    <label
                        style="
                            display:block;
                            cursor:pointer;
                            border:1px solid
                                {{ ($user->theme ?? 'dark') === 'light'
                                    ? '#c9a961'
                                    : 'rgba(201,169,97,.22)' }};
                            background:#f4f1e9;
                            padding:18px;
                        "
                    >

                        <div class="d-flex align-items-center gap-3">

                            <input
                                type="radio"
                                name="theme"
                                value="light"
                                {{ ($user->theme ?? 'dark') === 'light'
                                    ? 'checked'
                                    : '' }}
                            >

                            <div>

                                <strong
                                    style="
                                        display:block;
                                        color:#171717;
                                    "
                                >
                                    Light
                                </strong>

                                <span
                                    style="
                                        color:#6d675d;
                                        font-size:11px;
                                    "
                                >
                                    Bright appearance
                                </span>

                            </div>

                        </div>

                    </label>

                </div>

            </div>


            <div class="mt-3">

                <button
                    type="submit"
                    class="ia-gold-button"
                >
                    <i class="fa-solid fa-palette"></i>
                    Apply Theme
                </button>

            </div>


            @if (session('status') === 'appearance-updated')

                <p
                    class="mt-3 mb-0"
                    style="color:#8acb8f;font-size:13px;"
                >
                    <i class="fa-solid fa-circle-check me-1"></i>
                    Appearance preference saved.
                </p>

            @endif

        </form>

    </div>


    {{-- =============================================================
         AVATAR PREVIEW
    ============================================================= --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const avatarInput =
                document.getElementById('avatar');

            if (!avatarInput) {
                return;
            }

            avatarInput.addEventListener('change', function () {

                const file = this.files && this.files[0];

                if (!file) {
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {

                    alert(
                        'Please select a JPG, JPEG, PNG or WEBP image.'
                    );

                    this.value = '';

                    return;
                }

                if (file.size > 4 * 1024 * 1024) {

                    alert(
                        'Profile picture must be smaller than 4 MB.'
                    );

                    this.value = '';

                    return;
                }

                const imageUrl =
                    URL.createObjectURL(file);

                const currentImage =
                    document.getElementById(
                        'profile-avatar-preview'
                    );

                if (currentImage) {

                    currentImage.src = imageUrl;

                    return;
                }

                const placeholder =
                    document.getElementById(
                        'profile-avatar-placeholder'
                    );

                if (!placeholder) {
                    return;
                }

                const image =
                    document.createElement('img');

                image.id =
                    'profile-avatar-preview';

                image.src =
                    imageUrl;

                image.alt =
                    'Profile picture';

                image.style.width =
                    '86px';

                image.style.height =
                    '86px';

                image.style.objectFit =
                    'cover';

                image.style.borderRadius =
                    '50%';

                image.style.border =
                    '1px solid #c9a961';

                placeholder.replaceWith(image);

            });

        });

    </script>


    {{-- =============================================================
         GOLD ACTION BUTTON
    ============================================================= --}}

    <style>

        .ia-gold-action-button {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-height:44px;
            padding:10px 22px;
            border:1px solid #c9a961;
            border-radius:3px;
            background:linear-gradient(
                135deg,
                #f0d99a,
                #c9a961
            );
            color:#111114 !important;
            font-size:13px;
            font-weight:700;
            letter-spacing:.2px;
            text-decoration:none;
            cursor:pointer;
            box-shadow:none;
            transition:
                background .25s ease,
                color .25s ease,
                transform .25s ease,
                box-shadow .25s ease;
        }

        .ia-gold-action-button:hover {
            background:linear-gradient(
                135deg,
                #f5dfa7,
                #d4b96d
            );
            color:#000 !important;
            transform:translateY(-1px);
            box-shadow:0 8px 22px rgba(201,169,97,.18);
        }

        .ia-gold-action-button:focus {
            outline:none;
            color:#000 !important;
            box-shadow:
                0 0 0 2px rgba(201,169,97,.18);
        }

    </style>

</section>