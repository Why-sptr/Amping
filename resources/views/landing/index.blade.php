@extends('landing.layouts.app')

@section('content')
    <!-- banner-section -->
    <section class="banner-section style-two">
        <div class="pattern-layer-2" style="background-image: url({{ asset('assets/images/shape/shape-10.png') }});"></div>
        <div class="banner-carousel owl-theme owl-carousel owl-dots-none">
            <div class="slide-item">
                <div class="image-layer" style="background-image:url({{ asset('assets/images/banner/banner-1.jpg') }})">
                </div>
                <div class="auto-container">
                    <div class="content-box">
                        <span>Join the Summer Adventure</span>
                        <h2>Ready For a <br />Summer Camp</h2>
                        <div class="btn-box">
                            <a href="index.html" class="theme-btn btn-one">Discover More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="slide-item style-two">
                <div class="image-layer" style="background-image:url({{ asset('assets/images/banner/banner-2.jpg') }})">
                </div>
                <div class="auto-container">
                    <div class="content-box">
                        <span>Join the Summer Adventure</span>
                        <h2>Ready For a <br />Summer Camp</h2>
                        <div class="btn-box">
                            <a href="index.html" class="theme-btn btn-one">Discover More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner-section end -->


    <!-- client-section -->
    <section class="client-section alternat-2">
        <div class="auto-container">
            <div class="five-item-carousel owl-carousel owl-theme owl-nav-none owl-dots-none">
                <figure class="clients-logo"><a href="index.html"><img
                            src="{{ asset('assets/images/clients/clients-1.png') }}" alt=""></a></figure>
                <figure class="clients-logo"><a href="index.html"><img
                            src="{{ asset('assets/images/clients/clients-2.png') }}" alt=""></a></figure>
                <figure class="clients-logo"><a href="index.html"><img
                            src="{{ asset('assets/images/clients/clients-3.png') }}" alt=""></a></figure>
                <figure class="clients-logo"><a href="index.html"><img
                            src="{{ asset('assets/images/clients/clients-4.png') }}" alt=""></a></figure>
                <figure class="clients-logo"><a href="index.html"><img
                            src="{{ asset('assets/images/clients/clients-5.png') }}" alt=""></a></figure>
            </div>
        </div>
    </section>
    <!-- client-section end -->


    <!-- feature-section -->
    <section class="feature-section">
        <div class="bg-layer parallax-bg" data-parallax='{"y": 100}'
            style="background-image: url({{ asset('assets/images/background/feature-bg.jpg') }});"></div>
        <div class="auto-container">
            <div class="inner-content wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="flaticon-cottage"></i></div>
                                <h5>Private Cottages</h5>
                                <p>Lorem ipsum dolor sit am adipi we help you ensure everyone.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="flaticon-tent-1"></i></div>
                                <h5>Tents on Rent</h5>
                                <p>Lorem ipsum dolor sit am adipi we help you ensure everyone.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="flaticon-military"></i></div>
                                <h5>Summer Camp</h5>
                                <p>Lorem ipsum dolor sit am adipi we help you ensure everyone.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="flaticon-fire"></i></div>
                                <h5>Wood Fire</h5>
                                <p>Lorem ipsum dolor sit am adipi we help you ensure everyone.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lower-text centred">
                <span>Mauris vehicula, mi sed lobortis semper, nisi magna</span>
                <h3><a href="tel:12463330079">+1- ( 246 ) 333 - 0079</a></h3>
            </div>
        </div>
    </section>
    <!-- feature-section end -->


    <!-- about-style-two -->
    <section class="about-style-two">
        <div class="auto-container">
            <div class="row clearfix">
                <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                    <div class="image_block_two">
                        <div class="image-box">
                            <div class="shape">
                                <div class="shape-1"></div>
                                <div class="shape-2"></div>
                            </div>
                            <figure class="image"><img src="{{ asset('assets/images/resource/about-2.jpg') }}" alt="">
                            </figure>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                    <div class="content_block_three">
                        <div class="content-box">
                            <div class="sec-title">
                                <span class="sub-title">Our Introductions</span>
                                <h2>We’re Experienced Camp Organizer</h2>
                            </div>
                            <div class="text">
                                <p>There are many variations of passages of is but the majority have suffered alteration in
                                    some form, by injected humou or randomised words even slightly believable.</p>
                            </div>
                            <div class="inner-box">
                                <div class="inner">
                                    <div class="icon-box"><i class="flaticon-camping"></i></div>
                                    <span>Join Our <br />Camping Tour</span>
                                </div>
                                <ul class="list-style-one clearfix">
                                    <li>Making this the first true internet</li>
                                    <li>Lorem Ipsum is not simply text</li>
                                    <li>If you are going to a passage</li>
                                </ul>
                                <div class="author-box clearfix">
                                    <figure class="author-thumb"><img
                                            src="{{ asset('assets/images/resource/author-1.jpg') }}" alt=""></figure>
                                    <figure class="signature"><img src="{{ asset('assets/images/icons/signature-1.png') }}"
                                            alt=""></figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-style-two end -->


    <!-- video-section -->
    <section class="video-section">
        <div class="bg-layer parallax-bg" data-parallax='{"y": 100}'
            style="background-image: url({{ asset('assets/images/background/video-bg.jpg') }});"></div>
        <div class="auto-container">
            <div class="inner-box">
                <div class="sec-title light">
                    <span class="sub-title">Cmapning That’s Right For You</span>
                    <h2>Get Now Memorable Wonderful Outdoor Experiences</h2>
                </div>
                <div class="video-btn">
                    <a href="https://www.youtube.com/watch?v=nfP5N9Yc72A&amp;t=28s" class="lightbox-image" data-caption=""
                        style="background-image: url({{ asset('assets/images/shape/shape-7.png') }});"><i
                            class="fas fa-play"></i></a>
                </div>
            </div>
        </div>
    </section>
    <!-- video-section end -->


    <!-- feature-style-two -->
    <section class="feature-style-two centred">
        <div class="auto-container">
            <div class="row clearfix">
                <div class="col-lg-4 col-md-6 col-sm-12 feature-block">
                    <div class="feature-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><img src="{{ asset('assets/images/resource/feature-1.jpg') }}" alt="">
                            </figure>
                            <div class="lower-content">
                                <h3><a href="index-2.html">Tent Camp</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 feature-block">
                    <div class="feature-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><img src="{{ asset('assets/images/resource/feature-2.jpg') }}" alt="">
                            </figure>
                            <div class="lower-content">
                                <h3><a href="index-2.html">Wild Camp</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 feature-block">
                    <div class="feature-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><img src="{{ asset('assets/images/resource/feature-3.jpg') }}" alt="">
                            </figure>
                            <div class="lower-content">
                                <h3><a href="index-2.html">Family Camp</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- feature-style-two end -->


    <!-- gallery-style-two -->
    <section class="gallery-style-two">
        <div class="outer-container">
            <div class="gallery-carousel owl-carousel owl-theme owl-nav-none owl-dots-none">
                <div class="gallery-block-two">
                    <div class="inner-box">
                        <figure class="image"><img src="{{ asset('assets/images/gallery/gallery-5.jpg') }}" alt=""></figure>
                        <div class="view-btn"><a href="{{ asset('assets/images/gallery/gallery-5.jpg') }}"
                                class="lightbox-image" data-fancybox="gallery"><i class="flaticon-plus"></i></a></div>
                    </div>
                </div>
                <div class="gallery-block-two">
                    <div class="inner-box">
                        <figure class="image"><img src="{{ asset('assets/images/gallery/gallery-6.jpg') }}" alt=""></figure>
                        <div class="view-btn"><a href="{{ asset('assets/images/gallery/gallery-6.jpg') }}"
                                class="lightbox-image" data-fancybox="gallery"><i class="flaticon-plus"></i></a></div>
                    </div>
                </div>
                <div class="gallery-block-two">
                    <div class="inner-box">
                        <figure class="image"><img src="{{ asset('assets/images/gallery/gallery-7.jpg') }}" alt=""></figure>
                        <div class="view-btn"><a href="{{ asset('assets/images/gallery/gallery-7.jpg') }}"
                                class="lightbox-image" data-fancybox="gallery"><i class="flaticon-plus"></i></a></div>
                    </div>
                </div>
                <div class="gallery-block-two">
                    <div class="inner-box">
                        <figure class="image"><img src="{{ asset('assets/images/gallery/gallery-8.jpg') }}" alt=""></figure>
                        <div class="view-btn"><a href="{{ asset('assets/images/gallery/gallery-8.jpg') }}"
                                class="lightbox-image" data-fancybox="gallery"><i class="flaticon-plus"></i></a></div>
                    </div>
                </div>
                <div class="gallery-block-two">
                    <div class="inner-box">
                        <figure class="image"><img src="{{ asset('assets/images/gallery/gallery-9.jpg') }}" alt=""></figure>
                        <div class="view-btn"><a href="{{ asset('assets/images/gallery/gallery-9.jpg') }}"
                                class="lightbox-image" data-fancybox="gallery"><i class="flaticon-plus"></i></a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- gallery-style-two end -->


    <!-- testimonial-style-two -->
    <section class="testimonial-style-two">
        <div class="bg-layer" style="background-image: url({{ asset('assets/images/background/testimonial-bg.jpg') }});">
        </div>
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
                                    <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod
                                        tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                                <div class="author-box">
                                    <figure class="author-thumb"><img
                                            src="{{ asset('assets/images/resource/testimonial-2.jpg') }}" alt=""></figure>
                                    <span class="name">Kevin Martin</span>
                                    <span class="designation">Kevin Martin</span>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <div class="text">
                                    <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod
                                        tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                                <div class="author-box">
                                    <figure class="author-thumb"><img
                                            src="{{ asset('assets/images/resource/testimonial-3.jpg') }}" alt=""></figure>
                                    <span class="name">Jessica Brown</span>
                                    <span class="designation">Kevin Martin</span>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <div class="text">
                                    <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod
                                        tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                                <div class="author-box">
                                    <figure class="author-thumb"><img
                                            src="{{ asset('assets/images/resource/testimonial-2.jpg') }}" alt=""></figure>
                                    <span class="name">Kevin Martin</span>
                                    <span class="designation">Kevin Martin</span>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <div class="text">
                                    <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod
                                        tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                                <div class="author-box">
                                    <figure class="author-thumb"><img
                                            src="{{ asset('assets/images/resource/testimonial-3.jpg') }}" alt=""></figure>
                                    <span class="name">Jessica Brown</span>
                                    <span class="designation">Kevin Martin</span>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <div class="text">
                                    <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod
                                        tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                                <div class="author-box">
                                    <figure class="author-thumb"><img
                                            src="{{ asset('assets/images/resource/testimonial-2.jpg') }}" alt=""></figure>
                                    <span class="name">Kevin Martin</span>
                                    <span class="designation">Kevin Martin</span>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <div class="text">
                                    <p>Lorem ipsum is simply free text dolor sit amet, nott adipisicing elit sed do eiusmod
                                        tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                                <div class="author-box">
                                    <figure class="author-thumb"><img
                                            src="{{ asset('assets/images/resource/testimonial-3.jpg') }}" alt=""></figure>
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


    <!-- weare-section -->
    <section class="weare-section bg-color-2">
        <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-11.png') }});"></div>
        <div class="auto-container">
            <div class="row clearfix">
                <div class="col-lg-6 col-md-12 col-sm-12 title-column">
                    <div class="sec-title">
                        <span class="sub-title">Get to Know Us</span>
                        <h2>We’re the Best Summer Camping</h2>
                        <p>Lorem ipsum is simply free text available in the market dolor sit amet, consectetur notted
                            adipisicing elit sed do. Suspendisse finibus urna mauris, quam vel.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                    <div class="content_block_four">
                        <div class="content-box">
                            <figure class="image"><img src="{{ asset('assets/images/resource/weare-1.jpg') }}" alt="">
                            </figure>
                            <div class="row clearfix">
                                <div class="col-lg-6 col-md-6 col-sm-12 progress-column">
                                    <div class="progress-inner">
                                        <div class="progress-box">
                                            <div class="piechart" data-fg-color="#ff6f29" data-value=".90"></div>
                                            <span class="count-text">90%</span>
                                        </div>
                                        <div class="text">
                                            <h4>People Satisfied</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 progress-column">
                                    <div class="progress-inner">
                                        <div class="progress-box">
                                            <div class="piechart" data-fg-color="#ffbf37" data-value=".50"></div>
                                            <span class="count-text">50%</span>
                                        </div>
                                        <div class="text">
                                            <h4>Tours Completed</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- weare-section end -->


    <!-- news-section -->
    <section class="news-section sec-pad">
        <div class="auto-container">
            <div class="sec-title centred">
                <span class="sub-title">What’s Happening</span>
                <h2>News & Articles</h2>
            </div>
            <div class="row clearfix">
                <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                    <div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="blog-details.html"><img
                                        src="{{ asset('assets/images/news/news-1.jpg') }}" alt=""></a></figure>
                            <div class="lower-content">
                                <span class="post-date">20 oct, 2021</span>
                                <ul class="post-info clearfix">
                                    <li><i class="far fa-user"></i><a href="blog-details.html">by Admin</a></li>
                                    <li><i class="far fa-comments"></i><a href="blog-details.html">2 Comments</a></li>
                                </ul>
                                <h3><a href="blog-details.html">Get Ready for the Summer Camp</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                    <div class="news-block-one wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="blog-details.html"><img
                                        src="{{ asset('assets/images/news/news-2.jpg') }}" alt=""></a></figure>
                            <div class="lower-content">
                                <span class="post-date">19 oct, 2021</span>
                                <ul class="post-info clearfix">
                                    <li><i class="far fa-user"></i><a href="blog-details.html">by Admin</a></li>
                                    <li><i class="far fa-comments"></i><a href="blog-details.html">5 Comments</a></li>
                                </ul>
                                <h3><a href="blog-details.html">Duis Laoreet Cursus Justo, sed</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                    <div class="news-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="blog-details.html"><img
                                        src="{{ asset('assets/images/news/news-3.jpg') }}" alt=""></a></figure>
                            <div class="lower-content">
                                <span class="post-date">18 oct, 2021</span>
                                <ul class="post-info clearfix">
                                    <li><i class="far fa-user"></i><a href="blog-details.html">by Admin</a></li>
                                    <li><i class="far fa-comments"></i><a href="blog-details.html">4 Comments</a></li>
                                </ul>
                                <h3><a href="blog-details.html">Morbi nec Finibus mi Cras Risus</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- news-section end -->


    <!-- cta-section -->
    <section class="cta-section">
        <div class="auto-container">
            <div class="inner-container">
                <div class="text">
                    <h2>Join Annual Summer Camp</h2>
                </div>
                <div class="btn-box">
                    <a href="contact.html" class="theme-btn btn-one">contact us</a>
                </div>
            </div>
        </div>
    </section>
    <!-- cta-section end -->


    <!-- google-map-section -->
    <section class="google-map-section">
        <div class="shape" style="background-image: url({{ asset('assets/images/shape/shape-9.png') }});"></div>
        <div class="map-inner">
            <div class="google-map" id="contact-google-map" data-map-lat="40.712776" data-map-lng="-74.005974"
                data-icon-path="{{ asset('assets/images/icons/map-marker.png') }}"
                data-map-title="Brooklyn, New York, United Kingdom" data-map-zoom="12" data-markers='{
                            "marker-1": [40.712776, -74.005974, "<h4>Branch Office</h4><p>77/99 New York</p>","{{ asset('assets/images/icons/map-marker.png') }}"]
                        }'>

            </div>
        </div>
    </section>
    <!-- google-map-section end -->
@endsection