@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
            <div class="bg-layer" style="background-image: url({{ asset('assets/images/background/page-title.jpg') }});"></div>
            <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-12.png') }});"></div>
            <div class="auto-container">
                <div class="content-box">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{ route('landing.home') }}">Home</a></li>
                        <li>Activities</li>
                        <li>Climbing</li>
                    </ul>
                    <div class="title">
                        <h1>Climbing</h1>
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


        <!-- activities-details -->
        <section class="activities-details">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <div class="activities-sidebar">
                            <div class="sidebar-widget category-widget">
                                <ul class="category-list clearfix">
                                    <li><a href="{{ route('landing.climbing') }}" class="current">Climbing</a></li>
                                    <li><a href="adventure.html">Adventure</a></li>
                                    <li><a href="camping.html">Camping</a></li>
                                    <li><a href="diving.html">Diving</a></li>
                                    <li><a href="parachute.html">Parachute</a></li>
                                    <li><a href="throwing.html">Throwing</a></li>
                                </ul>
                            </div>
                            <div class="sidebar-widget support-widget">
                                <div class="inner-box centred" style="background-image: url({{ asset('assets/images/resource/sidebar-1.jpg') }});">
                                    <div class="icon-box"><i class="flaticon-phone-call"></i></div>
                                    <span>Contact with <br />us for Cmaping</span>
                                    <h3><a href="tel:+12463330079">+1- ( 246 ) 333 - 0079</a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="activities-details-content">
                            <div class="content-one centred">
                                <div class="image-box"><img src="{{ asset('assets/images/resource/activities-7.jpg') }}" alt=""></div>
                                <div class="lower-box">
                                    <div class="icon-box">
                                        <div class="shape" style="background-image: url({{ asset('assets/images/shape/shape-6.png') }});"></div>
                                        <i class="flaticon-climbing"></i>
                                    </div>
                                    <h2>Climbing</h2>
                                    <div class="text">
                                        <p>Lorem ipsum is simply free text used by copytyping refreshing. Neque porro est qui dolorem ipsum quia quaed inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Aelltes port lacus quis enim var sed efficitur turpis gilla sed sit amet finibus eros. Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the ndustry standard dummy.</p>
                                        <p>It has survived not only five centuries. Lorem Ipsum is simply dummy text of the new design printng and type setting Ipsum take a look at our round. When an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="content-two">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 image-column">
                                        <figure class="image-box"><img src="{{ asset('assets/images/resource/activities-13.jpg') }}" alt=""></figure>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 text-column">
                                        <div class="text-inner">
                                            <h2>Services Benefits</h2>
                                            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.</p>
                                            <ul class="list-style-one clearfix">
                                                <li>Refresing to get such a personal touch.</li>
                                                <li>Duis aute irure dolor in in voluptate.</li>
                                                <li>Velit esse cillum eu fugiat pariatur.</li>
                                                <li>Duis aute irure dolor in in voluptate.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-three">
                                <ul class="accordion-box">
                                    <li class="accordion block active-block">
                                        <div class="acc-btn active">
                                            <div class="icon-outer"></div>
                                            <h5>Interdum et malesuada fames ac ante ipsum</h5>
                                        </div>
                                        <div class="acc-content current">
                                            <div class="text">
                                                <p>Suspendisse finibus urna mauris, vitae consequat quam vel. Vestibulum leo ligula, vit commodo nisl Sed luctus venenatis pellentesque.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="accordion block">
                                        <div class="acc-btn">
                                            <div class="icon-outer"></div>
                                            <h5>Maecenas condimentum sollicitudin ligula,</h5>
                                        </div>
                                        <div class="acc-content">
                                            <div class="text">
                                                <p>Suspendisse finibus urna mauris, vitae consequat quam vel. Vestibulum leo ligula, vit commodo nisl Sed luctus venenatis pellentesque.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="accordion block">
                                        <div class="acc-btn">
                                            <div class="icon-outer"></div>
                                            <h5>Duis rhoncus orci ut metus rhoncus</h5>
                                        </div>
                                        <div class="acc-content">
                                            <div class="text">
                                                <p>Suspendisse finibus urna mauris, vitae consequat quam vel. Vestibulum leo ligula, vit commodo nisl Sed luctus venenatis pellentesque.</p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- activities-details end -->
@endsection
