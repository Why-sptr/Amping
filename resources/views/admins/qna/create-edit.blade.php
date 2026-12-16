@extends('admins.layouts.app')

@section('content')
@php($isEditing = isset($qna))

<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">{{ $isEditing ? 'Edit QnA' : 'Create QnA' }}</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.qnas.index') }}">QnA</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $isEditing ? 'Edit' : 'Create' }}</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto">
      <a href="{{ route('admin.qnas.index') }}" class="btn btn-outline-secondary">Back to QnA</a>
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
      <h6 class="mb-0">{{ $isEditing ? 'QnA details' : 'New QnA details' }}</h6>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ $isEditing ? route('admin.qnas.update', $qna) : route('admin.qnas.store') }}">
        @csrf
        @if ($isEditing)
          @method('PUT')
        @endif

        <div class="mb-3">
          <label for="question" class="form-label">Question</label>
          <input
            type="text"
            id="question"
            name="question"
            value="{{ old('question', $qna->question ?? '') }}"
            class="form-control @error('question') is-invalid @enderror"
            maxlength="255"
            required
          >
          @error('question')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="answer" class="form-label">Answer</label>
          <textarea
            id="answer"
            name="answer"
            rows="8"
            class="form-control @error('answer') is-invalid @enderror"
            required
          >{{ old('answer', $qna->answer ?? '') }}</textarea>
          @error('answer')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="activity_id" class="form-label">Activity (optional)</label>
          <select id="activity_id" name="activity_id" class="form-select @error('activity_id') is-invalid @enderror">
            <option value="">General / no activity</option>
            @foreach ($activities as $activity)
              <option value="{{ $activity->id }}" @selected(old('activity_id', $qna->activity_id ?? '') === $activity->id)>
                {{ $activity->title }}
              </option>
            @endforeach
          </select>
          @error('activity_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="d-flex gap-2 justify-content-end">
          <a href="{{ route('admin.qnas.index') }}" class="btn btn-light">Cancel</a>
          <button type="submit" class="btn btn-primary">{{ $isEditing ? 'Save changes' : 'Create QnA' }}</button>
        </div>
      </form>
    </div>
  </div>
</main>
@endsection