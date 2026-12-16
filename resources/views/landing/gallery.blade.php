@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
            <div class="bg-layer" style="background-image: url({{ asset('assets/images/gallerysport.jpg') }});"></div>
            <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-12.png') }});"></div>
            <div class="auto-container">
                <div class="content-box">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{ route('landing.home') }}">Home</a></li>
                        <li>Our Gallery</li>
                    </ul>
                    <div class="title">
                        <h1>Our Gallery</h1>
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


        <!-- gallery-page-section -->
        <section class="gallery-page-section">
            <div class="auto-container">
                <div class="row clearfix">
                    @forelse ($galleries as $gallery)
                        <div class="col-lg-4 col-md-6 col-sm-12 gallery-block">
                            <div class="gallery-block-two">
                                <div class="inner-box">
                                    <figure class="image">
                                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="Camp gallery photo">
                                    </figure>
                                    <div class="view-btn">
                                        <a href="{{ asset('storage/' . $gallery->image) }}" class="lightbox-image" data-fancybox="gallery">
                                            <i class="flaticon-plus"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-secondary">No gallery images are available.</p>
                        </div>
                    @endforelse
                </div>
                {{ $galleries->links('pagination::bootstrap-5') }}
            </div>
        </section>
        <!-- gallery-page-section end -->
@endsection
