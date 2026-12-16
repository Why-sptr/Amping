@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
    <div class="bg-layer" style="background-image: url('{{ $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : asset('assets/images/background/page-title.jpg') }}');"></div>
    <div class="pattern-layer" style="background-image: url({{ asset('assets/images/shape/shape-12.png') }});"></div>
    <div class="auto-container">
        <div class="content-box">
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('landing.home') }}">Home</a></li>
                <li><a href="{{ route('landing.blog') }}">Our Blog</a></li>
                <li>{{ $blog->title }}</li>
            </ul>
            <div class="title">
                <h1>{{ $blog->title }}</h1>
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

<section class="sidebar-page-container">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                <div class="blog-details-content">
                    <div class="news-block-one">
                        <div class="inner-box">
                            <figure class="image-box">
                                <img src="{{ $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : asset('assets/images/news/news-4.jpg') }}" alt="{{ $blog->title }}">
                            </figure>
                            <div class="lower-content">
                                <span class="post-date">{{ $blog->created_at->format('d M, Y') }}</span>
                                <ul class="post-info clearfix">
                                    @if ($blog->category)
                                        <li>
                                            <i class="far fa-folder"></i>
                                            <a href="{{ route('landing.blog', ['category' => $blog->category->slug]) }}">{{ $blog->category->name }}</a>
                                        </li>
                                    @endif
                                </ul>
                                <h3>{{ $blog->title }}</h3>
                                <div class="text">
                                    {!! $contentHtml !!}
                                </div>
                                @if ($blog->tags->isNotEmpty())
                                    <div class="post-share-option clearfix">
                                        <ul class="post-tags clearfix pull-left">
                                            <li><h4>Tags</h4></li>
                                            @foreach ($blog->tags as $tag)
                                                <li><a href="{{ route('landing.blog', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a></li>
                                            @endforeach
                                        </ul>
                                        <ul class="social-links clearfix pull-right">
                                            <li><a href="{{ route('landing.blog-details', $blog->slug) }}"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="{{ route('landing.blog-details', $blog->slug) }}"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="{{ route('landing.blog-details', $blog->slug) }}"><i class="fab fa-pinterest-p"></i></a></li>
                                            <li><a href="{{ route('landing.blog-details', $blog->slug) }}"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                @include('landing.blog-sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
