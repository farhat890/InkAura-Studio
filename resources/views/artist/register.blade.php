@extends('layouts.app')

@section('title', 'Become an Artist - InkAura Studio')

@section('content')

<section style="padding: 100px 0 60px; border-bottom: 1px solid var(--gold-border);">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow">✦ JOIN OUR ARTIST COMMUNITY ✦</div>
            <h1 class="section-title">Turn Your <span class="gold-italic">Art Into a Collection</span></h1>
            <p class="section-subtitle mx-auto">
                Create your artist store and sell your handmade calligraphy through InkAura Studio.
            </p>
        </div>
    </div>
</section>

<section style="padding: 60px 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                
                @if(session('success'))
                <div style="background: rgba(74, 222, 128, 0.1); border: 1px solid #4ade80; color: #4ade80; padding: 20px; margin-bottom: 30px;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div style="background: rgba(248, 113, 113, 0.1); border: 1px solid #f87171; color: #f87171; padding: 20px; margin-bottom: 30px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('artist.store') }}" style="background: var(--bg-card); border: 1px solid var(--gold-border); padding: 50px;">
                    @csrf

                    <!-- Personal Info -->
                    <div style="margin-bottom: 40px;">
                        <h3 style="font-family: var(--font-display); color: var(--gold); font-size: 1.5rem; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid var(--gold-border);">
                            <span style="display: inline-block; width: 35px; height: 35px; background: var(--gold); color: var(--bg-primary); border-radius: 50%; text-align: center; line-height: 35px; font-size: 1rem; margin-right: 10px;">1</span>
                            PERSONAL INFORMATION
                        </h3>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label style="color: var(--text-secondary); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 10px; display: block;">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your full name"
                                       style="width: 100%; padding: 15px 18px; background: var(--bg-secondary); border: 1px solid var(--gold-border); color: var(--text-primary); outline: none;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label style="color: var(--text-secondary); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 10px; display: block;">Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="your@email.com"
                                       style="width: 100%; padding: 15px 18px; background: var(--bg-secondary); border: 1px solid var(--gold-border); color: var(--text-primary); outline: none;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label style="color: var(--text-secondary); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 10px; display: block;">Password *</label>
                                <input type="password" name="password" required placeholder="Min 8 characters"
                                       style="width: 100%; padding: 15px 18px; background: var(--bg-secondary); border: 1px solid var(--gold-border); color: var(--text-primary); outline: none;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label style="color: var(--text-secondary); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 10px; display: block;">Confirm Password *</label>
                                <input type="password" name="password_confirmation" required placeholder="Re-enter password"
                                       style="width: 100%; padding: 15px 18px; background: var(--bg-secondary); border: 1px solid var(--gold-border); color: var(--text-primary); outline: none;">
                            </div>
                        </div>
                    </div>

                    <!-- Artist Details -->
                    <div style="margin-bottom: 40px;">
                        <h3 style="font-family: var(--font-display); color: var(--gold); font-size: 1.5rem; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid var(--gold-border);">
                            <span style="display: inline-block; width: 35px; height: 35px; background: var(--gold); color: var(--bg-primary); border-radius: 50%; text-align: center; line-height: 35px; font-size: 1rem; margin-right: 10px;">2</span>
                            ARTIST DETAILS
                        </h3>

                        <div class="mb-4">
                            <label style="color: var(--text-secondary); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 10px; display: block;">Bio / About Yourself *</label>
                            <textarea name="bio" rows="5" required placeholder="Tell us about your calligraphy journey..."
                                      style="width: 100%; padding: 15px 18px; background: var(--bg-secondary); border: 1px solid var(--gold-border); color: var(--text-primary); outline: none; resize: none;">{{ old('bio') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label style="color: var(--text-secondary); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 10px; display: block;">Portfolio URL (Optional)</label>
                            <input type="url" name="portfolio_url" value="{{ old('portfolio_url') }}" placeholder="https://instagram.com/yourwork"
                                   style="width: 100%; padding: 15px 18px; background: var(--bg-secondary); border: 1px solid var(--gold-border); color: var(--text-primary); outline: none;">
                        </div>
                    </div>

                    <!-- Specialties -->
                    <div style="margin-bottom: 40px;">
                        <h3 style="font-family: var(--font-display); color: var(--gold); font-size: 1.5rem; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid var(--gold-border);">
                            <span style="display: inline-block; width: 35px; height: 35px; background: var(--gold); color: var(--bg-primary); border-radius: 50%; text-align: center; line-height: 35px; font-size: 1rem; margin-right: 10px;">3</span>
                            SELECT YOUR SPECIALTIES *
                        </h3>

                        <div class="row">
                            @foreach(['arabic' => 'Arabic Calligraphy', 'urdu' => 'Urdu Calligraphy', 'english' => 'English Calligraphy'] as $key => $label)
                            <div class="col-md-4 mb-3">
                                <label style="display: block; padding: 20px; background: var(--bg-secondary); border: 1px solid var(--gold-border); cursor: pointer; text-align: center;">
                                    <input type="checkbox" name="categories[]" value="{{ $key }}" style="margin-right: 10px; accent-color: var(--gold);">
                                    <span style="color: var(--text-primary);">{{ $label }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn-gold" style="padding: 20px 70px; font-size: 0.85rem; border: none; cursor: pointer;">
                            <i class="fas fa-palette"></i> CREATE ARTIST ACCOUNT
                        </button>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 25px;">
                            Already registered as an Artist?
                            <a href="{{ auth()->check() ? route('account.switch') : route('login') }}" style="color: var(--gold); font-weight: 700;">Artist Sign In</a>
                            <span style="margin: 0 8px;">•</span>
                            By registering, you agree to our <a href="#" style="color: var(--gold);">Artist Guidelines</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection