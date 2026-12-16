@extends('admins.layouts.app')

@section('content')
@php($isEditing = isset($gallery))

<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">{{ $isEditing ? 'Edit gallery image' : 'Add gallery image' }}</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.galleries.index') }}">Gallery</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $isEditing ? 'Edit' : 'Create' }}</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto">
      <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Back to gallery</a>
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
    <div class="card-header">
      <h6 class="mb-0">{{ $isEditing ? 'Gallery image details' : 'New gallery image' }}</h6>
    </div>
    <div class="card-body">
      <form
        method="POST"
        action="{{ $isEditing ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($isEditing)
          @method('PUT')
        @endif

        <div class="mb-3">
          <label for="image" class="form-label">Image</label>
          <input
            type="file"
            id="image"
            name="image"
            class="form-control @error('image') is-invalid @enderror"
            accept="image/jpeg,image/png,image/webp"
            @required(!$isEditing)
          >
          <div class="form-text">JPG, PNG, or WEBP; maximum 2 MB. Leave empty to keep the current image.</div>
          @error('image')
            <div class="invalid-feedback d-block">{{ $message }}</div>
          @enderror
        </div>

        @if ($isEditing)
          <div class="mb-3">
            <p class="mb-2">Current image</p>
            <img src="{{ asset('storage/' . $gallery->image) }}" alt="Current gallery image" class="img-fluid rounded" style="max-height: 320px;">
          </div>
        @endif

        <div class="d-flex gap-2 justify-content-end">
          <a href="{{ route('admin.galleries.index') }}" class="btn btn-light">Cancel</a>
          <button type="submit" class="btn btn-primary">
            {{ $isEditing ? 'Save changes' : 'Add image' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</main>
@endsection
