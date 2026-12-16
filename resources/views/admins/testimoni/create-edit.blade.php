@extends('admins.layouts.app')

@section('content')
@php($isEditing = isset($testimoni))

<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">{{ $isEditing ? 'Edit testimonial' : 'Create testimonial' }}</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.testimonis.index') }}">Testimonials</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $isEditing ? 'Edit' : 'Create' }}</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto">
      <a href="{{ route('admin.testimonis.index') }}" class="btn btn-outline-secondary">Back to testimonials</a>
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
      <h6 class="mb-0">{{ $isEditing ? 'Testimonial details' : 'New testimonial details' }}</h6>
    </div>
    <div class="card-body">
      <form
        method="POST"
        action="{{ $isEditing ? route('admin.testimonis.update', $testimoni) : route('admin.testimonis.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($isEditing)
          @method('PUT')
        @endif

        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $testimoni->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            maxlength="255"
            required
          >
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="position" class="form-label">Position</label>
          <input
            type="text"
            id="position"
            name="position"
            value="{{ old('position', $testimoni->position ?? '') }}"
            class="form-control @error('position') is-invalid @enderror"
            maxlength="255"
            required
          >
          @error('position')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="message" class="form-label">Message</label>
          <textarea
            id="message"
            name="message"
            rows="6"
            class="form-control @error('message') is-invalid @enderror"
            required
          >{{ old('message', $testimoni->message ?? '') }}</textarea>
          @error('message')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="avatar" class="form-label">Avatar</label>
          <input
            type="file"
            id="avatar"
            name="avatar"
            class="form-control @error('avatar') is-invalid @enderror"
            accept="image/jpeg,image/png,image/webp"
            @required(!$isEditing)
          >
          <div class="form-text">JPG, PNG, or WEBP; maximum 2 MB.</div>
          @error('avatar')
            <div class="invalid-feedback d-block">{{ $message }}</div>
          @enderror
          @if ($isEditing)
            <div class="mt-3">
              <p class="mb-2">Current avatar</p>
              <img src="{{ asset('storage/' . $testimoni->avatar) }}" alt="{{ $testimoni->name }}" width="120" height="120" class="rounded-circle object-fit-cover">
            </div>
          @endif
        </div>

        <div class="d-flex gap-2 justify-content-end">
          <a href="{{ route('admin.testimonis.index') }}" class="btn btn-light">Cancel</a>
          <button type="submit" class="btn btn-primary">{{ $isEditing ? 'Save changes' : 'Create testimonial' }}</button>
        </div>
      </form>
    </div>
  </div>
</main>
@endsection