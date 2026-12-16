@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
            <div class="bg-layer" style="background-image: url({{ asset('assets/images/nature.jpg') }});"></div>
            <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-12.png') }});"></div>
            <div class="auto-container">
                <div class="content-box">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{ route('landing.home') }}">Home</a></li>
                        <li>Activities</li>
                    </ul>
                    <div class="title">
                        <h1>Activities</h1>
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


        <!-- activities-page-section -->
        <section class="activities-page-section sec-pad centred">
            <div class="auto-container">
                <div class="row clearfix">
                    @forelse ($activities as $activity)
                        <div class="col-lg-4 col-md-6 col-sm-12 activities-block">
                            <div class="activities-block-one wow fadeInUp animated" data-wow-delay="{{ ($loop->index % 3) * 200 }}ms" data-wow-duration="1500ms">
                                <div class="inner-box">
                                    <div class="image-box">
                                        <a href="{{ route('landing.activities.show', $activity) }}">
                                            <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}">
                                        </a>
                                    </div>
                                    <div class="lower-content">
                                        <div class="icon-box">
                                            <div class="shape" style="background-image: url({{ asset('assets/images/shape/shape-5.png') }});"></div>
                                            <div class="overlay-shape" style="background-image: url({{ asset('assets/images/shape/shape-6.png') }});"></div>
                                            <i class="{{ $activity->icon }}" aria-hidden="true"></i>
                                        </div>
                                        <h3><a href="{{ route('landing.activities.show', $activity) }}">{{ $activity->title }}</a></h3>
                                        <p>{{ \Illuminate\Support\Str::limit(trim($activity->description), 120) }}</p>
                                        <div class="link">
                                            <a href="{{ route('landing.activities.show', $activity) }}">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-secondary">No activities are available right now.</p>
                        </div>
                    @endforelse
                </div>
                {{ $activities->links('pagination::bootstrap-5') }}
            </div>
        </section>
        <!-- activities-page-section end -->
@endsection
