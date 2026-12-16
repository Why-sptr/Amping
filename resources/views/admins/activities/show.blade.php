@extends('admins.layouts.app')

@section('content')
<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Activity details</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.activities.index') }}">Activities</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $activity->title }}</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto d-flex gap-2">
      <a href="{{ route('admin.activities.index') }}" class="btn btn-outline-secondary">Back</a>
      <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-primary">
        <i class="bi bi-pencil me-1"></i> Edit
      </a>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h6 class="mb-0">Activity information</h6>
    </div>
    <div class="card-body">
      <dl class="row mb-0">
        <dt class="col-sm-3">Title</dt>
        <dd class="col-sm-9">{{ $activity->title }}</dd>

        <dt class="col-sm-3">Icon</dt>
        <dd class="col-sm-9">
          <i class="{{ $activity->icon }} me-2" aria-hidden="true"></i>{{ $activity->icon }}
        </dd>

        <dt class="col-sm-3">Description</dt>
        <dd class="col-sm-9 text-break">{{ $activity->description }}</dd>

        <dt class="col-sm-3">Created</dt>
        <dd class="col-sm-9">{{ $activity->created_at->format('d M Y, H:i') }}</dd>

        <dt class="col-sm-3">Last updated</dt>
        <dd class="col-sm-9">{{ $activity->updated_at->format('d M Y, H:i') }}</dd>
      </dl>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h6 class="mb-0">Activity images</h6>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <h6>Banner image</h6>
          <img
            src="{{ asset('storage/' . $activity->banner_image) }}"
            alt="{{ $activity->title }} banner"
            class="img-fluid rounded"
          >
        </div>
        <div class="col-md-6">
          <h6>Activity image</h6>
          <img
            src="{{ asset('storage/' . $activity->image) }}"
            alt="{{ $activity->title }}"
            class="img-fluid rounded"
          >
        </div>
      </div>
    </div>
  </div>
</main>
@endsection