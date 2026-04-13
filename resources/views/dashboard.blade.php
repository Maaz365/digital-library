<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">
            Dashboard
        </h2>
    </x-slot>

    <div class="container py-4">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(auth()->user()->status === 'inactive')
            <div class="card shadow-sm p-4">
                <div class="alert alert-warning">
                    Your account is inactive. Please contact admin via email.
                </div>
                <h5 class="mb-3 text-danger">Contact Admin</h5>
                <form method="POST" action="{{ route('contact.admin') }}">
                    @csrf
                    <textarea name="message" class="form-control mb-3" rows="4"
                        placeholder="Explain your issue..."></textarea>
                    <button class="btn btn-danger w-100">
                        Send Email
                    </button>
                </form>
            </div>
        @endif

        <!-- Welcome Section -->
        <div class="my-4">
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
            You have {{ $newBooksCount ?? 0 }} new books in your favorite categories!
        </div>

        <!-- Stats Cards -->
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

            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">My Uploaded Books</p>
                            <h3 class="fw-bold">{{ $myBooks }}</h3>
                        </div>
                        <div class="text-success fs-2">
                            <i class="fas fa-upload"></i>
                        </div>
                    </div>
                </div>
            </div>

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


        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2 fw-semibold">Quick Actions</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('addbook') }}" class="btn btn-primary btn-sm my-1">
                                <i class="fas fa-plus me-1"></i> Upload Book
                            </a>
                            <a href="{{ route('brows.books') }}" class="btn btn-success btn-sm my-1">
                                <i class="fas fa-search me-1"></i> Browse Books
                            </a>
                            <a href="{{ route('profile.edit') }}" class="btn btn-secondary btn-sm my-1 text-white">
                                <i class="fas fa-user me-1"></i> Profile
                            </a>
                            <a href="{{ route('my.books') }}" class="btn btn-dark btn-sm my-1">
                                <i class="fas fa-book me-1"></i> My Books
                            </a>
                            <a href="{{ route('my.downloads') }}" class="btn btn-info btn-sm my-1 text-white">
                                <i class="fas fa-download"></i> My Downloads
                            </a>
                            <a href="{{ route('my.favorites') }}" class="btn btn-danger btn-sm my-1 text-white">
                                <i class="fas fa-heart"></i> My Favorites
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
                                    <a href="{{ route('books.showbook', $book->id) }}"
                                        class="btn btn-outline-primary btn-sm">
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