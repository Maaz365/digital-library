<x-app-layout>

  <x-slot name="header">
    <div class="d-flex align-items-center justify-content-between">
      <h2 class="h4 mb-0 fw-bold text-dark">
        <i class="fas fa-chart-line me-2 text-primary"></i> Admin Dashboard
      </h2>
    </div>
  </x-slot>

  <div class="container py-4">

    {{-- Inactive Warning --}}
    @if(auth()->user()->status === 'inactive')
      <div class="alert alert-warning shadow-sm border-0 rounded-3 text-center">
        <i class="fas fa-exclamation-triangle me-2"></i>
        Your account is inactive. Some features are restricted.
      </div>
    @endif

    {{-- Welcome Section --}}
    <div class="mb-4">
      <h3 class="fw-bold mb-1">
        👋 Welcome back, {{ auth()->user()->name }}
      </h3>
      <p class="text-muted mb-0">
        Here’s what’s happening in your system today.
      </p>
    </div>

    {{-- Notification --}}
    <div class="alert alert-info shadow-sm border-0 d-flex align-items-center rounded-3">
      <i class="fas fa-bell me-2"></i>
      You have <strong class="mx-1">{{ $pendingBooks }}</strong> books waiting for approval.
    </div>

    {{-- STATS CARDS --}}
    <div class="row g-4 mb-4">

      {{-- Total Books --}}
      <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body d-flex justify-content-between align-items-center p-4">
            <div>
              <p class="text-muted mb-1">Total Books</p>
              <h3 class="fw-bold mb-0">{{ $totalBooks }}</h3>
            </div>
            <div class="bg-primary bg-opacity-10 p-3 rounded-3">
              <i class="fas fa-book text-primary fs-3"></i>
            </div>
          </div>
        </div>
      </div>

      {{-- Downloads --}}
      <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body d-flex justify-content-between align-items-center p-4">
            <div>
              <p class="text-muted mb-1">Downloads</p>
              <h3 class="fw-bold mb-0">{{ $totalDownloads }}</h3>
            </div>
            <div class="bg-info bg-opacity-10 p-3 rounded-3">
              <i class="fas fa-download text-info fs-3"></i>
            </div>
          </div>
        </div>
      </div>

      {{-- Categories --}}
      <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body d-flex justify-content-between align-items-center p-4">
            <div>
              <p class="text-muted mb-1">Categories</p>
              <h3 class="fw-bold mb-0">{{ $totalCategories }}</h3>
            </div>
            <div class="bg-warning bg-opacity-10 p-3 rounded-3">
              <i class="fas fa-layer-group text-warning fs-3"></i>
            </div>
          </div>
        </div>
      </div>

      {{-- Pending --}}
      <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body d-flex justify-content-between align-items-center p-4">
            <div>
              <p class="text-muted mb-1">Pending</p>
              <h3 class="fw-bold mb-0">{{ $pendingBooks }}</h3>
            </div>
            <div class="bg-danger bg-opacity-10 p-3 rounded-3">
              <i class="fas fa-clock text-danger fs-3"></i>
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- QUICK ACTIONS --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
      <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold mb-0">
            <i class="fas fa-bolt text-warning me-2"></i> Quick Actions
          </h5>
        </div>

        <div class="d-flex flex-wrap gap-2">

          <a href="{{ route('admin.addbook') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="fas fa-plus me-1"></i> Upload Book
          </a>

          <a href="{{ route('brows.books') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
            <i class="fas fa-search me-1"></i> Browse Books
          </a>

          <a href="{{ route('admin.allbooks') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            <i class="fas fa-book me-1"></i> All Books
          </a>

          <a href="{{ route('admin.allcategories') }}" class="btn btn-outline-info btn-sm rounded-pill px-3">
            <i class="fas fa-layer-group me-1"></i> All Categories
          </a>

          <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-users me-1"></i> All Users
          </a>

        </div>
      </div>
    </div>

    {{-- CHART --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-3">
          <i class="fas fa-chart-bar text-primary me-2"></i> Books Analytics
        </h5>
        <canvas id="booksChart" height="100"></canvas>
      </div>
    </div>

    {{-- RECENT TABLE --}}
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body p-0">

        <div class="p-4 border-bottom">
          <h5 class="fw-bold mb-0">
            <i class="fas fa-history text-secondary me-2"></i> Recent Uploads
          </h5>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              @forelse($recentMyBooks as $book)
                <tr>
                  <td class="fw-bold">{{ $book->id }}</td>
                  <td class="fw-bold">{{ $book->title }}</td>
                  <td class="text-muted">{{ $book->author }}</td>
                  <td>
                    <span class="badge bg-secondary">
                      {{ $book->category->name ?? 'N/A' }}
                    </span>
                  </td>
                  <td class="text-muted">
                    {{ $book->created_at->format('d M Y') }}
                  </td>
                  <td>
                    <a href="{{ route('books.showbook', $book->id) }}" class="btn btn-sm btn-outline-primary">
                      <i class="fas fa-eye"></i>
                    </a>
                  </td>
                </tr>

              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">
                    No uploads yet
                  </td>
                </tr>

              @endforelse
            </tbody>

          </table>
        </div>

      </div>
    </div>

  </div>

  {{-- Chart --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('booksChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: {!! json_encode($months ?? []) !!},
        datasets: [{
          label: 'Books',
          data: {!! json_encode($booksPerMonth ?? []) !!},
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        }
      }
    });
  </script>

</x-app-layout>