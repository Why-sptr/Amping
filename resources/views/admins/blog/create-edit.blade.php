@extends('admins.layouts.app')

@section('content')
@php
  $isEditing = isset($blog);
  $selectedTags = old('tags', $isEditing ? $blog->tags->pluck('id')->all() : []);
  $selectedTags = is_array($selectedTags) ? $selectedTags : [];
  $editorContent = old('content', $contentHtml ?? '');
  $editorContent = is_string($editorContent) ? $editorContent : '';
@endphp

<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">{{ $isEditing ? 'Edit blog' : 'Create blog' }}</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.blogs.index') }}">Blogs</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $isEditing ? 'Edit' : 'Create' }}</li>
        </ol>
      </nav>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert border-0 bg-light-danger alert-dismissible fade show py-2" role="alert">
      <div class="d-flex align-items-center">
        <div class="fs-3 text-danger"><i class="bi bi-x-circle-fill"></i></div>
        <div class="ms-3">
          <div class="text-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form
        method="POST"
        action="{{ $isEditing ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($isEditing)
          @method('PUT')
        @endif

        <div class="mb-3">
          <label for="title" class="form-label">Title</label>
          <input type="text" id="title" name="title" value="{{ old('title', $blog->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" maxlength="255" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="slug" class="form-label">Slug</label>
          <input type="text" id="slug" name="slug" value="{{ old('slug', $blog->slug ?? \Illuminate\Support\Str::slug(old('title', ''))) }}" class="form-control @error('slug') is-invalid @enderror" maxlength="255" required>
          @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="category_id" class="form-label">Category</label>
          <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Select a category</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id', $blog->category_id ?? '') === $category->id)>{{ $category->name }}</option>
            @endforeach
          </select>
          @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          @if ($categories->isEmpty())
            <div class="form-text">Create a category before adding a blog.</div>
          @endif
        </div>

        <div class="mb-3">
          <label for="excerpt" class="form-label">Excerpt</label>
          <textarea id="excerpt" name="excerpt" rows="3" class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
          @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="blog-content-editor" class="form-label">Content</label>
          <div class="btn-toolbar gap-1 mb-2" role="toolbar" aria-label="Content formatting">
            <div class="btn-group btn-group-sm" role="group" aria-label="Text formatting">
              <button type="button" class="btn btn-outline-secondary" data-command="bold" aria-label="Bold"><strong>B</strong></button>
              <button type="button" class="btn btn-outline-secondary" data-command="italic" aria-label="Italic"><em>I</em></button>
              <button type="button" class="btn btn-outline-secondary" data-command="underline" aria-label="Underline"><u>U</u></button>
              <button type="button" class="btn btn-outline-secondary" data-command="strikeThrough" aria-label="Strikethrough"><s>S</s></button>
            </div>
            <div class="btn-group btn-group-sm" role="group" aria-label="Block formatting">
              <button type="button" class="btn btn-outline-secondary" data-command="formatBlock" data-value="h2">Heading</button>
              <button type="button" class="btn btn-outline-secondary" data-command="formatBlock" data-value="blockquote">Quote</button>
              <button type="button" class="btn btn-outline-secondary" data-command="insertOrderedList">Numbered list</button>
              <button type="button" class="btn btn-outline-secondary" data-command="insertUnorderedList">Bullet list</button>
            </div>
            <div class="btn-group btn-group-sm" role="group" aria-label="Other formatting">
              <button type="button" class="btn btn-outline-secondary" data-command="createLink">Link</button>
              <button type="button" class="btn btn-outline-secondary" data-command="removeFormat">Clear format</button>
            </div>
          </div>
          <div id="blog-content-editor" class="form-control" contenteditable="true" role="textbox" aria-multiline="true" style="min-height: 280px;">{!! $editorContent !!}</div>
          <textarea id="content" name="content" class="d-none @error('content') is-invalid @enderror">{{ $editorContent }}</textarea>
          @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="tags" class="form-label">Tags</label>
          <select id="tags" name="tags[]" class="multiple-select form-control @error('tags') is-invalid @enderror" data-placeholder="Select tags" multiple>
            @foreach ($tags as $tag)
              <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTags, true))>{{ $tag->name }}</option>
            @endforeach
          </select>
          <div class="form-text">Select one or more tags.</div>
          @error('tags')<div class="invalid-feedback">{{ $message }}</div>@enderror
          @error('tags.*')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="thumbnail" class="form-label">Thumbnail</label>
          <input type="file" id="thumbnail" name="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
          <div class="form-text">JPG, PNG, or WEBP; maximum 2 MB. Optional.</div>
          @error('thumbnail')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          @if ($isEditing && $blog->thumbnail)
            <img src="{{ asset('storage/' . $blog->thumbnail) }}" alt="{{ $blog->title }} thumbnail" width="160" class="rounded mt-3">
          @endif
        </div>

        <div class="d-flex gap-2 justify-content-end">
          <a href="{{ route('admin.blogs.index') }}" class="btn btn-light">Cancel</a>
          <button type="submit" class="btn btn-primary">{{ $isEditing ? 'Save changes' : 'Create blog' }}</button>
        </div>
      </form>
    </div>
  </div>
</main>
@endsection