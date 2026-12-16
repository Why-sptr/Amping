@extends('admins.layouts.app')

@section('content')
@php($isEditing = isset($activity))

<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">{{ $isEditing ? 'Edit Activity' : 'Create Activity' }}</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.activities.index') }}">Activities</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $isEditing ? 'Edit' : 'Create' }}</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto">
      <a href="{{ route('admin.activities.index') }}" class="btn btn-outline-secondary">Back to activities</a>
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

  <div class="row">
    <div class="col-12">
      <form
        method="POST"
        action="{{ $isEditing ? route('admin.activities.update', $activity) : route('admin.activities.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($isEditing)
          @method('PUT')
        @endif

        <div class="card">
          <div class="card-header">
            <h6 class="mb-0">{{ $isEditing ? 'Activity details' : 'New activity details' }}</h6>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="title" class="form-label">Title</label>
              <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $activity->title ?? '') }}"
                class="form-control @error('title') is-invalid @enderror"
                maxlength="255"
                required
              >
              @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="icon" class="form-label">Icon class</label>
              <input
                type="text"
                id="icon"
                name="icon"
                value="{{ old('icon', $activity->icon ?? '') }}"
                class="form-control @error('icon') is-invalid @enderror"
                maxlength="255"
                placeholder="Example: bi bi-tree"
                required
              >
              @error('icon')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea
                id="description"
                name="description"
                rows="6"
                class="form-control @error('description') is-invalid @enderror"
                required
              >{{ old('description', $activity->description ?? '') }}</textarea>
              @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="banner_image" class="form-label">Banner image</label>
                <input
                  type="file"
                  id="banner_image"
                  name="banner_image"
                  class="form-control @error('banner_image') is-invalid @enderror"
                  accept="image/jpeg,image/png,image/webp"
                  @required(!$isEditing)
                >
                <div class="form-text">JPG, PNG, or WEBP; maximum 2 MB.</div>
                @error('banner_image')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6 mb-3">
                <label for="image" class="form-label">Activity image</label>
                <input
                  type="file"
                  id="image"
                  name="image"
                  class="form-control @error('image') is-invalid @enderror"
                  accept="image/jpeg,image/png,image/webp"
                  @required(!$isEditing)
                >
                <div class="form-text">JPG, PNG, or WEBP; maximum 2 MB.</div>
                @error('image')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
              <a href="{{ route('admin.activities.index') }}" class="btn btn-light">Cancel</a>
              <button type="submit" class="btn btn-primary">
                {{ $isEditing ? 'Save changes' : 'Create activity' }}
              </button>
            </div>
          </div>
        </div>
      </form>

      @if ($isEditing)
        <div class="card">
          <div class="card-header">
            <h6 class="mb-0">Current images</h6>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <p class="mb-2">Banner image</p>
                <img
                  src="{{ asset('storage/' . $activity->banner_image) }}"
                  alt="{{ $activity->title }} banner"
                  class="img-fluid rounded"
                >
              </div>
              <div class="col-md-6">
                <p class="mb-2">Activity image</p>
                <img
                  src="{{ asset('storage/' . $activity->image) }}"
                  alt="{{ $activity->title }}"
                  class="img-fluid rounded"
                >
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</main>
@endsection