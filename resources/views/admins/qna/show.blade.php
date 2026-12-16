@extends('admins.layouts.app')

@section('content')
<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">QnA details</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.qnas.index') }}">QnA</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $qna->question }}</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto d-flex gap-2">
      <a href="{{ route('admin.qnas.index') }}" class="btn btn-outline-secondary">Back</a>
      <a href="{{ route('admin.qnas.edit', $qna) }}" class="btn btn-primary">
        <i class="bi bi-pencil me-1"></i> Edit
      </a>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h6 class="mb-0">QnA information</h6></div>
    <div class="card-body">
      <dl class="row mb-0">
        <dt class="col-sm-3">Question</dt>
        <dd class="col-sm-9">{{ $qna->question }}</dd>

        <dt class="col-sm-3">Activity</dt>
        <dd class="col-sm-9">{{ $qna->activity->title ?? 'General' }}</dd>

        <dt class="col-sm-3">Answer</dt>
        <dd class="col-sm-9 text-break">{!! nl2br(e($qna->answer)) !!}</dd>

        <dt class="col-sm-3">Created</dt>
        <dd class="col-sm-9">{{ $qna->created_at->format('d M Y, H:i') }}</dd>

        <dt class="col-sm-3">Last updated</dt>
        <dd class="col-sm-9">{{ $qna->updated_at->format('d M Y, H:i') }}</dd>
      </dl>
    </div>
  </div>
</main>
@endsection