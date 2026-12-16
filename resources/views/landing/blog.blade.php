@extends('landing.layouts.app')

@section('content')
<section class="page-title centred">
    <div class="bg-layer" style="background-image: url({{ asset('assets/images/war.jpg') }});"></div>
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

<section class="sidebar-page-container">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                <div class="blog-classic-content">
                    @forelse ($blogs as $blog)
                        <div class="news-block-one wow fadeInUp animated" data-wow-delay="{{ ($loop->index % 2) * 200 }}ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <figure class="image-box">
                                    <a href="{{ route('landing.blog-details', $blog->slug) }}">
                                        <img src="{{ $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : asset('assets/images/news/news-4.jpg') }}" alt="{{ $blog->title }}">
                                    </a>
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
                                    <h3><a href="{{ route('landing.blog-details', $blog->slug) }}">{{ $blog->title }}</a></h3>
                                    <p>{{ \Illuminate\Support\Str::limit(trim($blog->excerpt ?: strip_tags($blog->content)), 180) }}</p>
                                    <div class="link">
                                        <a href="{{ route('landing.blog-details', $blog->slug) }}">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>No blog posts are available.</p>
                    @endforelse

                    {{ $blogs->links('pagination::bootstrap-5') }}
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                @include('landing.blog-sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
