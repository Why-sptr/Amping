@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
            <div class="bg-layer" style="background-image: url({{ asset('assets/images/background/page-title.jpg') }});"></div>
            <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-12.png') }});"></div>
            <div class="auto-container">
                <div class="content-box">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{ route('landing.home') }}">Home</a></li>
                        <li>Our Blog</li>
                    </ul>
                    <div class="title">
                        <h1>Our Blog</h1>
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


        <!-- sidebar-page-container -->
        <section class="sidebar-page-container">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="blog-classic-content">
                            <div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <div class="inner-box">
                                    <figure class="image-box"><a href="{{ route('landing.blog-details') }}"><img src="{{ asset('assets/images/news/news-4.jpg') }}" alt=""></a></figure>
                                    <div class="lower-content">
                                        <span class="post-date">20 oct, 2021</span>
                                        <ul class="post-info clearfix">
                                            <li><i class="far fa-user"></i><a href="{{ route('landing.blog-details') }}">by Admin</a></li>
                                            <li><i class="far fa-comments"></i><a href="{{ route('landing.blog-details') }}">2 Comments</a></li>
                                        </ul>
                                        <h3><a href="{{ route('landing.blog-details') }}">Get Ready for the Summer Camp</a></h3>
                                        <p>There are not many of passages of lorem ipsum available alteration in some form. Donec scelerisque dolor id nunc dictum, interdum gravida.</p>
                                        <div class="link">
                                            <a href="{{ route('landing.blog-details') }}">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <div class="inner-box">
                                    <figure class="image-box"><a href="{{ route('landing.blog-details') }}"><img src="{{ asset('assets/images/news/news-5.jpg') }}" alt=""></a></figure>
                                    <div class="lower-content">
                                        <span class="post-date">19 oct, 2021</span>
                                        <ul class="post-info clearfix">
                                            <li><i class="far fa-user"></i><a href="{{ route('landing.blog-details') }}">by Admin</a></li>
                                            <li><i class="far fa-comments"></i><a href="{{ route('landing.blog-details') }}">5 Comments</a></li>
                                        </ul>
                                        <h3><a href="{{ route('landing.blog-details') }}">Duis Laoreet Cursus Justo, sed ulis</a></h3>
                                        <p>There are not many of passages of lorem ipsum available alteration in some form. Donec scelerisque dolor id nunc dictum, interdum gravida.</p>
                                        <div class="link">
                                            <a href="{{ route('landing.blog-details') }}">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <div class="inner-box">
                                    <figure class="image-box"><a href="{{ route('landing.blog-details') }}"><img src="{{ asset('assets/images/news/news-6.jpg') }}" alt=""></a></figure>
                                    <div class="lower-content">
                                        <span class="post-date">15 oct, 2021</span>
                                        <ul class="post-info clearfix">
                                            <li><i class="far fa-user"></i><a href="{{ route('landing.blog-details') }}">by Admin</a></li>
                                            <li><i class="far fa-comments"></i><a href="{{ route('landing.blog-details') }}">0 Comments</a></li>
                                        </ul>
                                        <h3><a href="{{ route('landing.blog-details') }}">Morbi nec Finibus mi. Cras Risus</a></h3>
                                        <p>There are not many of passages of lorem ipsum available alteration in some form. Donec scelerisque dolor id nunc dictum, interdum gravida.</p>
                                        <div class="link">
                                            <a href="{{ route('landing.blog-details') }}">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <div class="inner-box">
                                    <figure class="image-box"><a href="{{ route('landing.blog-details') }}"><img src="{{ asset('assets/images/news/news-7.jpg') }}" alt=""></a></figure>
                                    <div class="lower-content">
                                        <span class="post-date">12 oct, 2021</span>
                                        <ul class="post-info clearfix">
                                            <li><i class="far fa-user"></i><a href="{{ route('landing.blog-details') }}">by Admin</a></li>
                                            <li><i class="far fa-comments"></i><a href="{{ route('landing.blog-details') }}">7 Comments</a></li>
                                        </ul>
                                        <h3><a href="{{ route('landing.blog-details') }}">Nulla Posuere tortor eu Erat Blandit</a></h3>
                                        <p>There are not many of passages of lorem ipsum available alteration in some form. Donec scelerisque dolor id nunc dictum, interdum gravida.</p>
                                        <div class="link">
                                            <a href="{{ route('landing.blog-details') }}">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="more-btn">
                                <a href="{{ route('landing.blog') }}" class="theme-btn btn-one">load more posts</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <div class="blog-sidebar">
                            <div class="search-widget">
                                <form action="blog.html" method="post" class="search-form">
                                    <div class="form-group">
                                        <input type="search" name="search-field" placeholder="Search" required>
                                        <button type="submit"><i class="fas fa-search"></i></button>
                                    </div>
                                </form>
                            </div>
                            <div class="sidebar-widget post-widget">
                                <div class="widget-title">
                                    <h4>Recent Posts</h4>
                                </div>
                                <div class="post-inner">
                                    <div class="post">
                                        <figure class="post-thumb"><a href="{{ route('landing.blog-details') }}"><img src="{{ asset('assets/images/news/post-1.jpg') }}" alt=""></a></figure>
                                        <div class="post-date"><i class="far fa-comments"></i><a href="{{ route('landing.blog-details') }}">2 Comments</a></div>
                                        <h6><a href="{{ route('landing.blog-details') }}">Integer tristique odio vitae lorem gra</a></h6>
                                    </div>
                                    <div class="post">
                                        <figure class="post-thumb"><a href="{{ route('landing.blog-details') }}"><img src="{{ asset('assets/images/news/post-2.jpg') }}" alt=""></a></figure>
                                        <div class="post-date"><i class="far fa-comments"></i><a href="{{ route('landing.blog-details') }}">5 Comments</a></div>
                                        <h6><a href="{{ route('landing.blog-details') }}">Get Ready for the Summer Camp</a></h6>
                                    </div>
                                    <div class="post">
                                        <figure class="post-thumb"><a href="{{ route('landing.blog-details') }}"><img src="{{ asset('assets/images/news/post-3.jpg') }}" alt=""></a></figure>
                                        <div class="post-date"><i class="far fa-comments"></i><a href="{{ route('landing.blog-details') }}">3 Comments</a></div>
                                        <h6><a href="{{ route('landing.blog-details') }}">Duis Laoreet Cursus Justo, sed ulis</a></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="sidebar-widget category-widget">
                                <div class="widget-title">
                                    <h4>Categories</h4>
                                </div>
                                <div class="widget-content">
                                    <ul class="category-list clearfix">
                                        <li><a href="{{ route('landing.blog-details') }}">Summer Camp</a></li>
                                        <li><a href="{{ route('landing.blog-details') }}">Holidays</a></li>
                                        <li><a href="{{ route('landing.blog-details') }}">Tours & Trips</a></li>
                                        <li><a href="{{ route('landing.blog-details') }}">Cottages</a></li>
                                        <li><a href="{{ route('landing.blog-details') }}">Family Time</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="sidebar-widget tags-widget">
                                <div class="widget-title">
                                    <h4>Popular Tags</h4>
                                </div>
                                <div class="widget-content">
                                    <ul class="tags-list clearfix">
                                        <li><a href="{{ route('landing.blog-details') }}">camping</a></li>
                                        <li><a href="{{ route('landing.blog-details') }}">Cottages</a></li>
                                        <li><a href="{{ route('landing.blog-details') }}">Holidays</a></li>
                                        <li><a href="{{ route('landing.blog-details') }}">summer camp</a></li>
                                        <li><a href="{{ route('landing.blog-details') }}">Family</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- sidebar-page-container end -->
@endsection
