
<footer>
    <div class="container">
        <div class="row">

            <!-- Brand -->
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="footer-brand">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="InkAura Studio">
                    <div>
                        <div class="footer-brand-name">InkAura</div>
                        <div class="footer-brand-tagline">Spirit of the Pen</div>
                    </div>
                </div>

                <p class="footer-description">
                    The ultimate destination for premium handmade Islamic calligraphy. We blend centuries-old spirituality with modern luxury design.
                </p>

                <div class="footer-social">
                    <a href="https://wa.me/923156246607" title="WhatsApp" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-5">
                <h5 class="footer-title">Shop</h5>
                <a href="{{ route('shop.index') }}" class="footer-link">All Products</a>
                <a href="{{ route('shop.index') }}?language=arabic" class="footer-link">Arabic</a>
                <a href="{{ route('shop.index') }}?language=urdu" class="footer-link">Urdu</a>
                <a href="{{ route('shop.index') }}?language=english" class="footer-link">English</a>
                <a href="{{ route('artists.index') }}" class="footer-link">Artists</a>
            </div>

            <!-- Services -->
            <div class="col-lg-2 col-md-6 mb-5">
                <h5 class="footer-title">Services</h5>
                <a href="{{ route('ai.studio') }}" class="footer-link">AI Studio</a>
                <a href="{{ route('ar.preview') }}" class="footer-link">Wall Preview</a>
                <a href="{{ route('artist.register') }}" class="footer-link">Become an Artist</a>
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="footer-link">Admin Portal</a>
                @else
                    <a href="{{ route('pages.about') }}" class="footer-link">Our Story</a>
                @endif
                <a href="{{ route('pages.faq') }}" class="footer-link">FAQ</a>
            </div>

            <!-- Contact -->
            <div class="col-lg-4 col-md-6 mb-5">
                <h5 class="footer-title">Get in Touch</h5>

                <div class="footer-contact">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>Dera Ghazi Khan, Punjab, Pakistan</div>
                </div>

                <div class="footer-contact">
                    <i class="fas fa-phone"></i>
                    <div>
                        <a href="tel:03156246607">
                            03156246607
                        </a>
                    </div>
                </div>

                <div class="footer-contact">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <a href="mailto:romfarcalliart@gmail.com">
                            romfarcalliart@gmail.com
                        </a>
                    </div>
                </div>

                <div class="footer-contact">
                    <i class="fas fa-clock"></i>
                    <div>Mon-Sat, 10 AM - 7 PM</div>
                </div>

                <div class="footer-newsletter mt-4">
                    <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 12px;">
                        Subscribe for updates
                    </p>

                    <form>
                        @csrf
                        <input type="email" placeholder="Your email">
                        <button type="submit">SUBSCRIBE</button>
                    </form>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <div class="footer-copyright">
                © 2026 INKAURA STUDIO. ALL RIGHTS RESERVED.
            </div>

            <div class="footer-legal-links">
                <a href="#">PRIVACY POLICY</a>
                <a href="#">TERMS OF SERVICE</a>
                <a href="#">SHIPPING</a>
                <a href="#">RETURNS</a>
            </div>
        </div>
    </div>
</footer>
