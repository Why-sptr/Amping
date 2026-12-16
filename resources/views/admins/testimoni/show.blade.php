@extends('admins.layouts.app')

@section('content')
<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Testimonial details</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.testimonis.index') }}">Testimonials</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $testimoni->name }}</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto d-flex gap-2">
      <a href="{{ route('admin.testimonis.index') }}" class="btn btn-outline-secondary">Back</a>
      <a href="{{ route('admin.testimonis.edit', $testimoni) }}" class="btn btn-primary">
        <i class="bi bi-pencil me-1"></i> Edit
      </a>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h6 class="mb-0">Testimonial information</h6></div>
    <div class="card-body">
      <div class="d-flex align-items-center gap-3 mb-4">
        <img src="{{ asset('storage/' . $testimoni->avatar) }}" alt="{{ $testimoni->name }}" width="96" height="96" class="rounded-circle object-fit-cover">
        <div>
          <h4 class="mb-1">{{ $testimoni->name }}</h4>
          <p class="text-secondary mb-0">{{ $testimoni->position }}</p>
        </div>
      </div>
      <dl class="row mb-0">
        <dt class="col-sm-3">Message</dt>
        <dd class="col-sm-9 text-break">{{ $testimoni->message }}</dd>

        <dt class="col-sm-3">Created</dt>
        <dd class="col-sm-9">{{ $testimoni->created_at->format('d M Y, H:i') }}</dd>

        <dt class="col-sm-3">Last updated</dt>
        <dd class="col-sm-9">{{ $testimoni->updated_at->format('d M Y, H:i') }}</dd>
      </dl>
    </div>
  </div>
</main>
@endsection