@extends('admins.layouts.app')

@section('content')
@php($isEditing = isset($category))

<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">{{ $isEditing ? 'Edit category' : 'Create category' }}</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.blog-categories.index') }}">Blog categories</a></li>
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
      <form method="POST" action="{{ $isEditing ? route('admin.blog-categories.update', $category) : route('admin.blog-categories.store') }}">
        @csrf
        @if ($isEditing)
          @method('PUT')
        @endif

        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" maxlength="255" required>
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="slug" class="form-label">Slug</label>
          <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug ?? \Illuminate\Support\Str::slug(old('name', ''))) }}" class="form-control @error('slug') is-invalid @enderror" maxlength="255" required>
          @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-2 justify-content-end">
          <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-light">Cancel</a>
          <button type="submit" class="btn btn-primary">{{ $isEditing ? 'Save changes' : 'Create category' }}</button>
        </div>
      </form>
    </div>
  </div>
</main>
@endsection