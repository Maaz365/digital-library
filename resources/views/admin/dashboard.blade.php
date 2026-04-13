<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Admin Dashboard') }}
    </h2>
  </x-slot>

  <div class="container py-4">

    @if(auth()->user()->status === 'inactive')
      <div class="alert alert-warning text-center">
        Your account is inactive. Some features are restricted.
      </div>
    @endif

    <!-- Welcome Section -->
    <div class="mb-4">
      <h3 class="fw-bold">
        Welcome back, {{ auth()->user()->name }} 👋
      </h3>
      <p class="text-muted">
        Manage your books and explore the digital library.
      </p>
    </div>

    <!-- Notifications -->
    <div class="alert alert-info d-flex align-items-center" role="alert">
      <i class="fas fa-info-circle me-2"></i>
      You have {{ $pendingBooks }} books waiting for approval.
    </div>

    <!-- STATS CARDS -->
    {{-- total books --}}
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Total Books</p>
              <h3 class="fw-bold">{{ $totalBooks }}</h3>
            </div>
            <div class="text-primary fs-2">
              <i class="fas fa-book"></i>
            </div>
          </div>
        </div>
      </div>

      {{-- Total downloads --}}
      <div class="col-md-3">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Total Downloads</p>
              <h3 class="fw-bold">{{ $totalDownloads }}</h3>
            </div>
            <div class="text-info fs-2">
              <i class="fas fa-download"></i>
            </div>
          </div>
        </div>
      </div>

      {{-- total categories --}}
      <div class="col-md-3">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Total Categories</p>
              <h3 class="fw-bold">{{ $totalCategories }}</h3>
            </div>
            <div class="text-warning fs-2">
              <i class="fas fa-list"></i>
            </div>
          </div>
        </div>
      </div>

      {{-- pending books --}}
      <div class="col-md-3">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Pending Books</p>
              <h3 class="fw-bold">{{ $pendingBooks }}</h3>
            </div>
            <div class="text-danger fs-2">
              <i class="fas fa-clock"></i>
            </div>
          </div>
        </div>
      </div>


    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-4">
      <div class="col-md-12">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <p class="text-muted mb-2 fw-semibold">Quick Actions</p>
            <div class="d-flex flex-wrap gap-2">
              <a href="{{ route('addbook') }}" class="btn btn-outline-primary btn-sm my-1">
                <i class="fas fa-plus me-1"></i> Upload Book
              </a>
              <a href="{{ route('brows.books') }}" class="btn btn-outline-success btn-sm my-1">
                <i class="fas fa-search me-1"></i> Browse Books
              </a>
              <a href="{{ route('admin.allbooks') }}" class="btn btn-outline-dark btn-sm my-1">
                <i class="fas fa-book me-1"></i> All Books
              </a>
              <a href="{{ route('admin.allcategories') }}" class="btn btn-outline-info btn-sm my-1">
                <i class="fa-solid fa-layer-group me-1"></i> All Categories
              </a>
              <a href="{{ route('admin.users') }}" class="btn btn-outline-primary btn-sm my-1">
                <i class="fas fa-users me-1"></i> All Users
              </a>
              <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm my-1">
                <i class="fas fa-user me-1"></i> Profile
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Chart Section -->
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="card shadow-sm">
          <div class="card-header bg-white fw-semibold">
            Books Uploaded Per Month
          </div>
          <div class="card-body">
            <canvas id="booksChart" height="100"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Uploads Table -->
    <div class="card shadow-sm">
      <div class="card-header bg-white fw-semibold">
        My Recent Uploads
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>Title</th>
              <th>Author</th>
              <th>Category</th>
              <th>Uploaded At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentMyBooks as $book)
              <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->category->name ?? 'Uncategorized' }}</td>
                <td>{{ $book->created_at->format('d M Y') }}</td>
                <td>
                  <a href="{{ route('books.showbook', $book->id) }}" class="btn btn-outline-primary btn-sm">
                    View
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted">No uploads yet</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- Chart.js Script -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('booksChart').getContext('2d');
    const booksChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: {!! json_encode($months ?? []) !!},
        datasets: [{
          label: 'Books Uploaded',
          data: {!! json_encode($booksPerMonth ?? []) !!},
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
        },
        scales: {
          y: { beginAtZero: true, stepSize: 1 }
        }
      }
    });
  </script>

</x-app-layout>