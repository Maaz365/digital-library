<x-app-layout>

  <x-slot name="header">
    <h2 class="h4 mb-0">
      <i class="fas fa-clock me-2"></i> Pending Books
    </h2>
  </x-slot>

  <div class="container py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0 fw-bold text-dark">
        <i class="fas fa-hourglass-half text-dark me-2"></i>
        Books Awaiting Approval
      </h4>
    </div>

    <!-- Alerts -->
    @if(session('status'))
      <div class="alert alert-success">
        <i class="fas fa-check-circle me-1"></i>
        {{ session('status') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- Card -->
    <div class="card shadow-sm border-0">

      <div class="card-header bg-secondary text-light">
        <i class="fas fa-hourglass me-2"></i> Pending Book Requests
      </div>

      <div class="card-body p-0 table-responsive">

        <table class="table table-hover align-middle mb-0">

          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Author</th>
              <th>Description</th>
              <th>Category</th>
              <th>Cover</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>

          <tbody>

            @forelse($books as $book)

              <tr>

                <!-- ID -->
                <td class="fw-bold text-muted">#{{ $book->id }}</td>

                <!-- Title -->
                <td class="fw-semibold text-dark">
                  {{ $book->title }}
                </td>

                <!-- Author (no icon as requested earlier) -->
                <td>
                  <span class="text-secondary">
                    {{ $book->author }}
                  </span>
                </td>

                <!-- Description -->
                <td style="max-width: 250px;">
                  <span class="text-muted small d-block text-truncate" title="{{ $book->description }}">
                    {{ Str::limit($book->description, 60, '...') }}
                  </span>
                </td>

                <!-- Category -->
                <td>
                  <span class="badge bg-secondary">
                    <i class="fas fa-tag me-1"></i>
                    {{ $book->category->name ?? 'N/A' }}
                  </span>
                </td>

                <!-- Cover -->
                <td>
                  <img src="{{ asset('storage/' . $book->cover_image) }}" class="rounded shadow-sm"
                    style="height: 70px; width: 55px; object-fit: cover;">
                </td>

                <!-- Actions -->
                <td class="text-center">
                  <!-- View -->
                  <a href="{{ route('admin.showbook', $book->id) }}" class="btn btn-sm btn-outline-primary me-1 mb-1">
                    <i class="fas fa-eye"></i>
                  </a>

                  <!-- Approve -->
                  <a href="{{ route('admin.approve.book', $book->id) }}" class="btn btn-sm btn-outline-success me-1 mb-1"
                    title="Approve Book">
                    <i class="fas fa-check"></i>
                  </a>

                  <!-- Reject -->
                  <a href="{{ route('admin.reject.book', $book->id) }}" onclick="return confirm('are you sure?')"
                    class="btn btn-sm btn-outline-danger mb-1" title="Reject Book">
                    <i class="fas fa-times"></i>
                  </a>
                </td>

              </tr>

            @empty

              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <i class="fas fa-inbox fa-2x mb-2"></i><br>
                  No pending books found
                </td>
              </tr>

            @endforelse

          </tbody>

        </table>

      </div>

    </div>
    {{-- pagination --}}
    <div class="mt-4 d-flex justify-content-center">
      {{ $books->links() }}
    </div>

  </div>

</x-app-layout>