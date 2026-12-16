<div class="blog-sidebar">
    <div class="search-widget">
        <form action="{{ route('landing.blog') }}" method="get" class="search-form">
            <div class="form-group">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
    </div>

    @if ($recentBlogs->isNotEmpty())
        <div class="sidebar-widget post-widget">
            <div class="widget-title">
                <h4>Recent Posts</h4>
            </div>
            <div class="post-inner">
                @foreach ($recentBlogs as $recentBlog)
                    <div class="post">
                        <figure class="post-thumb">
                            <a href="{{ route('landing.blog-details', $recentBlog->slug) }}">
                                <img src="{{ $recentBlog->thumbnail ? asset('storage/' . $recentBlog->thumbnail) : asset('assets/images/news/post-1.jpg') }}" alt="{{ $recentBlog->title }}">
                            </a>
                        </figure>
                        <div class="post-date">
                            <i class="far fa-calendar"></i>
                            {{ $recentBlog->created_at->format('d M, Y') }}
                        </div>
                        <h6><a href="{{ route('landing.blog-details', $recentBlog->slug) }}">{{ $recentBlog->title }}</a></h6>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($categories->isNotEmpty())
        <div class="sidebar-widget category-widget">
            <div class="widget-title">
                <h4>Categories</h4>
            </div>
            <div class="widget-content">
                <ul class="category-list clearfix">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('landing.blog', ['category' => $category->slug]) }}">
                                {{ $category->name }} <span>({{ $category->blogs_count }})</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if ($popularTags->isNotEmpty())
        <div class="sidebar-widget tags-widget">
            <div class="widget-title">
                <h4>Popular Tags</h4>
            </div>
            <div class="widget-content">
                <ul class="tags-list clearfix">
                    @foreach ($popularTags as $tag)
                        <li><a href="{{ route('landing.blog', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
