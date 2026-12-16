@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
            <div class="bg-layer" style="background-image: url({{ asset('assets/images/background/page-title.jpg') }});"></div>
            <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-12.png') }});"></div>
            <div class="auto-container">
                <div class="content-box">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{ route('landing.home') }}">Home</a></li>
                        <li>Our Team</li>
                    </ul>
                    <div class="title">
                        <h1>Our Team</h1>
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


        <!-- team-page-section -->
        <section class="team-page-section centred">
            <div class="auto-container">
                <div class="sec-title">
                    <span class="sub-title">What’s Happening</span>
                    <h2>Meet Our Team</h2>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-6 col-sm-12 team-block">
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
                    <div class="col-lg-4 col-md-6 col-sm-12 team-block">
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
                    <div class="col-lg-4 col-md-6 col-sm-12 team-block">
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
                    <div class="col-lg-4 col-md-6 col-sm-12 team-block">
                        <div class="team-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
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
                    <div class="col-lg-4 col-md-6 col-sm-12 team-block">
                        <div class="team-block-one wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><img src="{{ asset('assets/images/team/team-5.jpg') }}" alt=""></figure>
                                    <ul class="social-links clearfix">
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-pinterest-p"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-instagram"></i></a></li>
                                    </ul>
                                </div>
                                <div class="lower-content">
                                    <h3><a href="{{ route('landing.about') }}">Sarah Albert</a></h3>
                                    <span class="designation">Director</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 team-block">
                        <div class="team-block-one wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><img src="{{ asset('assets/images/team/team-6.jpg') }}" alt=""></figure>
                                    <ul class="social-links clearfix">
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-pinterest-p"></i></a></li>
                                        <li><a href="{{ route('landing.about') }}"><i class="fab fa-instagram"></i></a></li>
                                    </ul>
                                </div>
                                <div class="lower-content">
                                    <h3><a href="{{ route('landing.about') }}">David Cooper</a></h3>
                                    <span class="designation">Director</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- team-page-section end -->
@endsection
