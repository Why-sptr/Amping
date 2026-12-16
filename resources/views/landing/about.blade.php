@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
            <div class="bg-layer" style="background-image: url({{ asset('assets/images/background/page-title.jpg') }});"></div>
            <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-12.png') }});"></div>
            <div class="auto-container">
                <div class="content-box">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{ route('landing.home') }}">Home</a></li>
                        <li>About Us</li>
                    </ul>
                    <div class="title">
                        <h1>About Us</h1>
                    </div>
                </div>
            </div>
            <div class="media-partner">
                <ul class="media-links clearfix">
                    <li><h6>Follow on social media</h6></li>
                    <li><a href="{{ route('landing.home') }}"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="{{ route('landing.home') }}"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="{{ route('landing.home') }}"><i class="fab fa-pinterest-p"></i></a></li>
                    <li><a href="{{ route('landing.home') }}"><i class="fab fa-instagram"></i></a></li>
                </ul>
            </div>
        </section>
        <!-- End Page Title -->


        <!-- about-style-three -->
        <section class="about-style-three">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image_block_three">
                            <div class="image-box">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 single-image">
                                        <figure class="image"><img src="{{ asset('assets/images/resource/about-3.jpg') }}" alt=""></figure>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 single-image">
                                        <figure class="image"><img src="{{ asset('assets/images/resource/about-4.jpg') }}" alt=""></figure>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_five">
                            <div class="content-box">
                                <div class="sec-title">
                                    <span class="sub-title">About Us</span>
                                    <h2>Know About Our Camping</h2>
                                </div>
                                <div class="text">
                                    <h3>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</h3>
                                    <p>Proin est lacus, sagittis lobortis iaculis eget, iaculis nec purus. Cras faucibus fringilla orci in sollicitudin. Donec eget tincidunt arcu, ut ultricies velit.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-style-three end -->


        <!-- video-section -->
        <section class="video-section">
            <div class="bg-layer parallax-bg" data-parallax='{"y": 100}' style="background-image: url({{ asset('assets/images/background/video-bg.jpg') }});"></div>
            <div class="auto-container">
                <div class="inner-box">
                    <div class="sec-title light">
                        <span class="sub-title">Cmapning That’s Right For You</span>
                        <h2>Get Now Memorable Wonderful Outdoor Experiences</h2>
                    </div>
                    <div class="video-btn">
                        <a href="https://www.youtube.com/watch?v=nfP5N9Yc72A&amp;t=28s" class="lightbox-image" data-caption="" style="background-image: url({{ asset('assets/images/shape/shape-7.png') }});"><i class="fas fa-play"></i></a>
                    </div>
                </div>
            </div>
        </section>
        <!-- video-section end -->


        <!-- testimonial-style-two -->
        <section class="testimonial-style-two about-page">
            <div class="bg-layer" style="background-image: url({{ asset('assets/images/background/testimonial-bg.jpg') }});"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-12 col-sm-12 title-column">
                        <div class="sec-title">
                            <span class="sub-title">What’s Happening</span>
                            <h2>What They Say About Camp!</h2>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 col-sm-12 inner-column">
                        <div class="inner-content">
                            <div class="two-item-carousel owl-carousel owl-theme owl-nav-none">
                                <div class="testimonial-content">
                                    <div class="text">
                                        <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                    </div>
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('assets/images/resource/testimonial-2.jpg') }}" alt=""></figure>
                                        <span class="name">Kevin Martin</span>
                                        <span class="designation">Kevin Martin</span>
                                    </div>
                                </div>
                                <div class="testimonial-content">
                                    <div class="text">
                                        <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                    </div>
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('assets/images/resource/testimonial-3.jpg') }}" alt=""></figure>
                                        <span class="name">Jessica Brown</span>
                                        <span class="designation">Kevin Martin</span>
                                    </div>
                                </div>
                                <div class="testimonial-content">
                                    <div class="text">
                                        <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                    </div>
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('assets/images/resource/testimonial-2.jpg') }}" alt=""></figure>
                                        <span class="name">Kevin Martin</span>
                                        <span class="designation">Kevin Martin</span>
                                    </div>
                                </div>
                                <div class="testimonial-content">
                                    <div class="text">
                                        <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                    </div>
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('assets/images/resource/testimonial-3.jpg') }}" alt=""></figure>
                                        <span class="name">Jessica Brown</span>
                                        <span class="designation">Kevin Martin</span>
                                    </div>
                                </div>
                                <div class="testimonial-content">
                                    <div class="text">
                                        <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                    </div>
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('assets/images/resource/testimonial-2.jpg') }}" alt=""></figure>
                                        <span class="name">Kevin Martin</span>
                                        <span class="designation">Kevin Martin</span>
                                    </div>
                                </div>
                                <div class="testimonial-content">
                                    <div class="text">
                                        <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                    </div>
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('assets/images/resource/testimonial-3.jpg') }}" alt=""></figure>
                                        <span class="name">Jessica Brown</span>
                                        <span class="designation">Kevin Martin</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- testimonial-style-two end -->


        <!-- cta-section -->
        <section class="cta-section">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="text">
                        <h2>Join Annual Summer Camp</h2>
                    </div>
                    <div class="btn-box">
                        <a href="{{ route('landing.contact') }}" class="theme-btn btn-one">contact us</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- cta-section end -->


        <!-- team-section -->
        <section class="team-section sec-pad centred">
            <div class="auto-container">
                <div class="sec-title">
                    <span class="sub-title">What’s Happening</span>
                    <h2>Meet Our Team</h2>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 team-block">
                        <div class="team-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><img src="{{ asset('assets/images/team/team-1.jpg') }}" alt=""></figure>
                                    <ul class="social-links clearfix">
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-pinterest-p"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-instagram"></i></a></li>
                                    </ul>
                                </div>
                                <div class="lower-content">
                                    <h3><a href="{{ route('landing.about') }}">Jessica Brown</a></h3>
                                    <span class="designation">Director</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 team-block">
                        <div class="team-block-one wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><img src="{{ asset('assets/images/team/team-2.jpg') }}" alt=""></figure>
                                    <ul class="social-links clearfix">
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-pinterest-p"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-instagram"></i></a></li>
                                    </ul>
                                </div>
                                <div class="lower-content">
                                    <h3><a href="{{ route('landing.about') }}">Mike Hardson</a></h3>
                                    <span class="designation">Director</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 team-block">
                        <div class="team-block-one wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><img src="{{ asset('assets/images/team/team-3.jpg') }}" alt=""></figure>
                                    <ul class="social-links clearfix">
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-pinterest-p"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-instagram"></i></a></li>
                                    </ul>
                                </div>
                                <div class="lower-content">
                                    <h3><a href="{{ route('landing.about') }}">Christine Eve</a></h3>
                                    <span class="designation">Director</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 team-block">
                        <div class="team-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><img src="{{ asset('assets/images/team/team-4.jpg') }}" alt=""></figure>
                                    <ul class="social-links clearfix">
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-pinterest-p"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-instagram"></i></a></li>
                                    </ul>
                                </div>
                                <div class="lower-content">
                                    <h3><a href="{{ route('landing.about') }}">Kevin Smith</a></h3>
                                    <span class="designation">Director</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- team-section end -->


        <!-- client-section -->
        <section class="client-section">
            <div class="auto-container">
                <div class="title-text centred">
                    <span>Meet the partners</span>
                </div>
                <div class="five-item-carousel owl-carousel owl-theme owl-nav-none owl-dots-none">
                    <figure class="clients-logo"><a href="{{ route('landing.home') }}"><img src="{{ asset('assets/images/clients/clients-1.png') }}" alt=""></a></figure>
                    <figure class="clients-logo"><a href="{{ route('landing.home') }}"><img src="{{ asset('assets/images/clients/clients-2.png') }}" alt=""></a></figure>
                    <figure class="clients-logo"><a href="{{ route('landing.home') }}"><img src="{{ asset('assets/images/clients/clients-3.png') }}" alt=""></a></figure>
                    <figure class="clients-logo"><a href="{{ route('landing.home') }}"><img src="{{ asset('assets/images/clients/clients-4.png') }}" alt=""></a></figure>
                    <figure class="clients-logo"><a href="{{ route('landing.home') }}"><img src="{{ asset('assets/images/clients/clients-5.png') }}" alt=""></a></figure>
                </div>
            </div>
        </section>
        <!-- client-section end -->
@endsection
