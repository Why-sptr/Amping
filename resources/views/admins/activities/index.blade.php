@extends('admins.layouts.app')

@section('content')
<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Activities</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
          <li class="breadcrumb-item active" aria-current="page">Activities</li>
        </ol>
      </nav>
    </div>
    <div class="ms-auto">
      <a href="{{ route('admin.activities.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add activity
      </a>
    </div>
  </div>

  @if (session('success'))
    <div class="alert border-0 bg-light-success alert-dismissible fade show py-2" role="alert">
      <div class="d-flex align-items-center">
        <div class="fs-3 text-success"><i class="bi bi-check-circle-fill"></i></div>
        <div class="ms-3">
          <div class="text-success">{{ session('success') }}</div>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="card">
    <div class="card-header">
      <h6 class="mb-0">Activity list</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th scope="col">Activity</th>
              <th scope="col">Banner</th>
              <th scope="col">Image</th>
              <th scope="col">Description</th>
              <th scope="col">Updated</th>
              <th scope="col" class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($activities as $activity)
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <i class="{{ $activity->icon }} fs-4 text-primary" aria-hidden="true"></i>
                    <div>
                      <div class="fw-semibold">{{ $activity->title }}</div>
                      <small class="text-secondary">{{ $activity->id }}</small>
                    </div>
                  </div>
                </td>
                <td>
                  <img
                    src="{{ asset('storage/' . $activity->banner_image) }}"
                    alt="{{ $activity->title }} banner"
                    width="80"
                    height="50"
                    class="rounded object-fit-cover"
                  >
                </td>
                <td>
                  <img
                    src="{{ asset('storage/' . $activity->image) }}"
                    alt="{{ $activity->title }}"
                    width="60"
                    height="50"
                    class="rounded object-fit-cover"
                  >
                </td>
                <td>{{ \Illuminate\Support\Str::limit($activity->description, 90) }}</td>
                <td>{{ $activity->updated_at->format('d M Y') }}</td>
                <td>
                  <div class="d-flex justify-content-end gap-1">
                    <a href="{{ route('admin.activities.show', $activity) }}" class="btn btn-sm btn-outline-info" aria-label="View activity">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit activity">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteActivity-{{ $activity->id }}"
                      aria-label="Delete activity"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-secondary py-4">No activities found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @foreach ($activities as $activity)
        <div class="modal fade" id="deleteActivity-{{ $activity->id }}" tabindex="-1" aria-labelledby="deleteActivityLabel-{{ $activity->id }}" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="deleteActivityLabel-{{ $activity->id }}">Delete activity?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                Are you sure you want to delete <strong>{{ $activity->title }}</strong>? This action cannot be undone.
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger">Delete</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      @endforeach

      {{ $activities->links('pagination::bootstrap-5') }}
    </div>
  </div>
</main>
@endsection