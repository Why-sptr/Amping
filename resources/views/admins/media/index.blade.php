@extends('admins.layouts.app')

@section('content')
<main class="page-content">
  <div class="page-breadcrumb d-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Media</div>
    <div class="ps-3"><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0">
      <li class="breadcrumb-item"><a href="{{ route('admins.index') }}"><i class="bi bi-house"></i></a></li>
      <li class="breadcrumb-item active" aria-current="page">Media</li>
    </ol></nav></div>
    <div class="ms-auto"><a href="{{ route('admin.media.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add media</a></div>
  </div>
  @if (session('success'))
    <div class="alert border-0 bg-light-success alert-dismissible fade show py-2" role="alert"><div class="d-flex align-items-center"><div class="fs-3 text-success"><i class="bi bi-check-circle-fill"></i></div><div class="ms-3"><div class="text-success">{{ session('success') }}</div></div></div><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
  @endif
  <div class="card"><div class="card-header"><h6 class="mb-0">Media list</h6></div><div class="card-body">
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th scope="col">Image</th><th scope="col">Name</th><th scope="col">Updated</th><th scope="col" class="text-end">Actions</th></tr></thead>
      <tbody>
        @forelse ($mediaItems as $mediaItem)
          <tr><td><img src="{{ asset('storage/' . $mediaItem->image) }}" alt="{{ $mediaItem->name }}" width="80" height="56" class="rounded object-fit-cover"></td><td>{{ $mediaItem->name }}</td><td>{{ $mediaItem->updated_at->format('d M Y') }}</td><td><div class="d-flex justify-content-end gap-1"><a href="{{ route('admin.media.edit', $mediaItem) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit media"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteMedia-{{ $mediaItem->id }}" aria-label="Delete media"><i class="bi bi-trash"></i></button></div></td></tr>
        @empty
          <tr><td colspan="4" class="text-center text-secondary py-4">No media found.</td></tr>
        @endforelse
      </tbody>
    </table></div>
    @foreach ($mediaItems as $mediaItem)
      <div class="modal fade" id="deleteMedia-{{ $mediaItem->id }}" tabindex="-1" aria-labelledby="deleteMediaLabel-{{ $mediaItem->id }}" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="deleteMediaLabel-{{ $mediaItem->id }}">Delete media?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">Are you sure you want to delete <strong>{{ $mediaItem->name }}</strong>? This action cannot be undone.</div>
        <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><form method="POST" action="{{ route('admin.media.destroy', $mediaItem) }}">@csrf @method('DELETE')<button type="submit" class="btn btn-danger">Delete</button></form></div>
      </div></div></div>
    @endforeach
    {{ $mediaItems->links('pagination::bootstrap-5') }}
  </div></div>
</main>
@endsection
