@extends('admins.layouts.app')

@section('content')
<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Blog details</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.blogs.index') }}">Blogs</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $blog->title }}</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto d-flex gap-2">
      <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">Back</a>
      <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      @if ($blog->thumbnail)
        <img src="{{ asset('storage/' . $blog->thumbnail) }}" alt="{{ $blog->title }} thumbnail" class="img-fluid rounded mb-4">
      @endif
      <h2>{{ $blog->title }}</h2>
      <p class="text-secondary">
        Category: {{ $blog->category->name }}
        <span class="mx-2">|</span>
        {{ $blog->updated_at->format('d M Y, H:i') }}
      </p>
      @if ($blog->tags->isNotEmpty())
        <p>
          @foreach ($blog->tags as $tag)
            <span class="badge bg-light text-dark">{{ $tag->name }}</span>
          @endforeach
        </p>
      @endif
      @if ($blog->excerpt)
        <p class="lead">{{ $blog->excerpt }}</p>
      @endif
      <hr>
      <div class="text-break">{!! $contentHtml !!}</div>
    </div>
  </div>
</main>
@endsection