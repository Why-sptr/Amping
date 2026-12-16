@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
    <div class="bg-layer" style="background-image: url('{{ asset('storage/' . $activity->banner_image) }}');"></div>
    <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-12.png') }});"></div>
    <div class="auto-container">
        <div class="content-box">
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('landing.home') }}">Home</a></li>
                <li><a href="{{ route('landing.activities') }}">Activities</a></li>
                <li>{{ $activity->title }}</li>
            </ul>
            <div class="title">
                <h1>{{ $activity->title }}</h1>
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

<section class="activities-details">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                <div class="activities-sidebar">
                    <div class="sidebar-widget category-widget">
                        <ul class="category-list clearfix">
                            <li><a href="{{ route('landing.activities') }}">All Activities</a></li>
                            <li><a href="{{ route('landing.activities.show', $activity) }}" class="current">{{ $activity->title }}</a></li>
                            @foreach ($otherActivities as $otherActivity)
                                <li>
                                    <a href="{{ route('landing.activities.show', $otherActivity) }}">{{ $otherActivity->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="sidebar-widget support-widget">
                        <div class="inner-box centred" style="background-image: url({{ asset('assets/images/resource/sidebar-1.jpg') }});">
                            <div class="icon-box"><i class="flaticon-phone-call"></i></div>
                            <span>Contact with <br />us for Camping</span>
                            <h3><a href="{{ route('landing.contact') }}">Contact us</a></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                <div class="activities-details-content">
                    <div class="content-one centred">
                        <div class="image-box">
                            <img src="{{ asset('storage/' . $activity->banner_image) }}" alt="{{ $activity->title }}">
                        </div>
                        <div class="lower-box">
                            <div class="icon-box">
                                <div class="shape" style="background-image: url({{ asset('assets/images/shape/shape-6.png') }});"></div>
                                <i class="{{ $activity->icon }}" aria-hidden="true"></i>
                            </div>
                            <h2>{{ $activity->title }}</h2>
                            <div class="text">
                                <p>{!! nl2br(e($activity->description)) !!}</p>
                            </div>
                        </div>
                    </div>

                    <div class="content-two">
                        <div class="row clearfix">
                            <div class="col-lg-6 col-md-6 col-sm-12 image-column">
                                <figure class="image-box">
                                    <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}">
                                </figure>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 text-column">
                                <div class="text-inner">
                                    <h2>Interested in {{ $activity->title }}?</h2>
                                    <p>Contact us to learn more about this activity and plan your visit.</p>
                                    <div class="link">
                                        <a href="{{ route('landing.contact') }}">Contact us</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($activity->qnas->isNotEmpty())
                        <div class="content-three">
                            <ul class="accordion-box">
                                @foreach ($activity->qnas as $qna)
                                    <li class="accordion block {{ $loop->first ? 'active-block' : '' }}">
                                        <div class="acc-btn {{ $loop->first ? 'active' : '' }}">
                                            <div class="icon-outer"></div>
                                            <h5>{{ $qna->question }}</h5>
                                        </div>
                                        <div class="acc-content {{ $loop->first ? 'current' : '' }}">
                                            <div class="text">
                                                <p>{!! nl2br(e($qna->answer)) !!}</p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
