<!-- main header -->
<header class="main-header header-style-two">
    <div class="header-lower">
        <div class="outer-box">
            <div class="logo-box">
                <figure class="logo"><a href="{{ route('landing.home') }}"><img
                            src="{{ asset('assets/images/logo-3.png') }}" alt=""></a>
                </figure>
                <ul class="social-links clearfix">
                    <li><a href="{{ route('landing.home') }}"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="{{ route('landing.home') }}"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="{{ route('landing.home') }}"><i class="fab fa-pinterest-p"></i></a></li>
                    <li><a href="{{ route('landing.home') }}"><i class="fab fa-instagram"></i></a></li>
                </ul>
            </div>
            <div class="menu-area">
                <!--Mobile Navigation Toggler-->
                <div class="mobile-nav-toggler">
                    <i class="icon-bar"></i>
                    <i class="icon-bar"></i>
                    <i class="icon-bar"></i>
                </div>
                <nav class="main-menu navbar-expand-md navbar-light">
                    <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                        <ul class="navigation clearfix">
                            <li class="current dropdown"><a href="{{ route('landing.home') }}">Home</a>
                            </li>
                            <li class="dropdown"><a href="{{ route('landing.activities') }}">Activities</a>
                                <ul>
                                    <li><a href="{{ route('landing.activities') }}">Activities</a></li>
                                    <li><a href="{{ route('landing.climbing') }}">Climbing</a></li>
                                </ul>
                            </li>
                            <li class="dropdown"><a href="{{ route('landing.about') }}">Pages</a>
                                <ul>
                                    <li><a href="{{ route('landing.about') }}">About Us</a></li>
                                    <li><a href="{{ route('landing.team') }}">Our Team</a></li>
                                    <li><a href="{{ route('landing.gallery') }}">Our Gallery</a></li>
                                </ul>
                            </li>
                            <li class="dropdown"><a href="{{ route('landing.blog') }}">Blog</a>
                            </li>
                            <li><a href="{{ route('landing.contact') }}">Contact</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
            <div class="menu-right-content">
                <div class="support-box">
                    <div class="icon"><i class="flaticon-chat"></i></div>
                    <span>Call Anytime</span>
                    <h5><a href="tel:12463330079">+1- ( 246 ) 333 - 0079</a></h5>
                </div>
            </div>
        </div>
    </div>

    <!--sticky Header-->
    <div class="sticky-header">
        <div class="outer-box">
            <div class="menu-area">
                <nav class="main-menu clearfix">
                    <!--Keep This Empty / Menu will come through Javascript-->
                </nav>
            </div>
            <div class="menu-right-content">
                <div class="support-box">
                    <div class="icon"><i class="flaticon-chat"></i></div>
                    <span>Call Anytime</span>
                    <h5><a href="tel:12463330079">+1- ( 246 ) 333 - 0079</a></h5>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- main-header end -->

<!-- Mobile Menu  -->
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><i class="fas fa-times"></i></div>

    <nav class="menu-box">
        <div class="nav-logo"><a href="{{ route('landing.home') }}"><img src="{{ asset('assets/images/logo-2.png') }}"
                    alt="" title=""></a></div>
        <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
        <div class="contact-info">
            <h4>Contact Info</h4>
            <ul>
                <li>Chicago 12, Melborne City, USA</li>
                <li><a href="tel:+8801682648101">+88 01682648101</a></li>
                <li><a href="mailto:info@example.com">info@example.com</a></li>
            </ul>
        </div>
        <div class="social-links">
            <ul class="clearfix">
                <li><a href="{{ route('landing.home') }}"><span class="fab fa-twitter"></span></a></li>
                <li><a href="{{ route('landing.home') }}"><span class="fab fa-facebook-square"></span></a></li>
                <li><a href="{{ route('landing.home') }}"><span class="fab fa-pinterest-p"></span></a></li>
                <li><a href="{{ route('landing.home') }}"><span class="fab fa-instagram"></span></a></li>
                <li><a href="{{ route('landing.home') }}"><span class="fab fa-youtube"></span></a></li>
            </ul>
        </div>
    </nav>
</div><!-- End Mobile Menu -->