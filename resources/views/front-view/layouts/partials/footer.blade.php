<footer class="footer-wrapper footer-layout1" data-bg-src="{{ asset('assets-front/img/bg/footer_bg_1.png') }}">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-6 col-xl-3">
                    <div class="widget footer-widget">
                        <div class="th-widget-about">
                            <div class="about-logo">
                                <a href="{{ route('home') }}"><img src="{{ asset('logo-admiral.png') }}" alt="Admiral"></a>
                            </div>
                            <p class="about-text">ADMIRAL is a reliable Indonesian brand focused on delivering innovative measurement solutions that meet international standards.</p>
                            <div class="th-social">
                                @if (!empty($contact?->facebook_url))
                                    <a href="{{ $contact->facebook_url }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                                @endif
                                @if (!empty($contact?->twitter_url))
                                    <a href="{{ $contact->twitter_url }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                                @endif
                                @if (!empty($contact?->linkedin_url))
                                    <a href="{{ $contact->linkedin_url }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                                @endif
                                @if (!empty($contact?->instagram_url))
                                    <a href="{{ $contact->instagram_url }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                                @endif
                                @if (!empty($contact?->whatsapp_url))
                                    <a href="{{ $contact->whatsapp_url }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-auto">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Quick Links</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about-us') }}">About Us</a></li>
                                <li><a href="{{ route('service') }}">Service</a></li>
                                <li><a href="{{ route('products') }}">Product</a></li>
                                <li><a href="{{ route('project') }}">Project</a></li>
                                <li><a href="{{ route('contact-us') }}">Contact us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">Contact Us</h3>
                        <div class="th-widget-about">
                            <h4 class="footer-info-title">Address Location</h4>
                            <p class="footer-info"><i class="fas fa-map-marker-alt"></i>{{ $contact->address }}</p>
                            <h4 class="footer-info-title">Phone Number</h4>
                            <p class="footer-info"><i class="fa-sharp fa-solid fa-phone"></i><a class="text-inherit" href="tel:{{ $contact->phone_href }}">{{ $contact->phone }}</a></p>
                            <h4 class="footer-info-title">Email Address</h4>
                            <p class="footer-info"><i class="fas fa-envelope"></i><a class="text-inherit" href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="widget footer-widget">
                        <h4 class="widget_title">Newsletter</h4>
                        <div class="newsletter-widget">
                            <p class="title md-10">Subscribe to our newsletter and get updates directly to your inbox.</p>
                            <div class="footer-search-contact mt-25">
                                <form>
                                    <input class="form-control" type="email" placeholder="Email Address">
                                </form>
                                <div class="footer-btn mt-10">
                                    <button type="submit" class="th-btn style1 btn-fw">Subscribe Now</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-wrap">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6">
                    <p class="copyright-text">Copyright 2025 <a href="{{ route('home') }}">Admiralinstrument</a>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-end d-none d-md-block">
                    <div class="footer-links">
                        <ul>
                            <li><a href="#">Terms & Condition</a></li>
                            <li><a href="#">Privacy & Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

</footer>
