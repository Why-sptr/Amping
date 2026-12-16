@extends('admins.layouts.app')

@section('content')
<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">QnA</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item active" aria-current="page">QnA</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto">
      <a href="{{ route('admin.qnas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add QnA
      </a>
    </div>
  </div>

  @if (session('success'))
    <div class="alert border-0 bg-light-success alert-dismissible fade show py-2" role="alert">
      <div class="d-flex align-items-center">
        <div class="fs-3 text-success"><i class="bi bi-check-circle-fill"></i></div>
        <div class="ms-3"><div class="text-success">{{ session('success') }}</div></div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="card">
    <div class="card-header"><h6 class="mb-0">QnA list</h6></div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th scope="col">Question</th>
              <th scope="col">Activity</th>
              <th scope="col">Answer</th>
              <th scope="col">Updated</th>
              <th scope="col" class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($qnas as $qna)
              <tr>
                <td class="fw-semibold">{{ $qna->question }}</td>
                <td>{{ $qna->activity->title ?? 'General' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($qna->answer, 100) }}</td>
                <td>{{ $qna->updated_at->format('d M Y') }}</td>
                <td>
                  <div class="d-flex justify-content-end gap-1">
                    <a href="{{ route('admin.qnas.show', $qna) }}" class="btn btn-sm btn-outline-info" aria-label="View QnA">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.qnas.edit', $qna) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit QnA">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteQna-{{ $qna->id }}"
                      aria-label="Delete QnA"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-secondary py-4">No QnA found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @foreach ($qnas as $qna)
        <div class="modal fade" id="deleteQna-{{ $qna->id }}" tabindex="-1" aria-labelledby="deleteQnaLabel-{{ $qna->id }}" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="deleteQnaLabel-{{ $qna->id }}">Delete QnA?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                Are you sure you want to delete <strong>{{ $qna->question }}</strong>? This action cannot be undone.
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.qnas.destroy', $qna) }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger">Delete</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      @endforeach

      {{ $qnas->links('pagination::bootstrap-5') }}
    </div>
  </div>
</main>
@endsection
