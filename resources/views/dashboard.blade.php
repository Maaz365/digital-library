<x-app-layout>

    <x-slot name="header">
        <h2 class="h4 mb-0 fw-bold">
            <i class="fas fa-gauge-high me-2 text-dark"></i> Dashboard
        </h2>
    </x-slot>

    <div class="container py-4">

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success shadow-sm">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger shadow-sm">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- HERO SECTION -->
        <div class="p-4 p-md-5 bg-secondary mb-4 text-white rounded-4 shadow-lg">

            <h2 class="fw-bold mb-1">
                Welcome back, {{ auth()->user()->name }} <i class="fas fa-hand text-warning"></i>
            </h2>

            <p class="mb-0 opacity-75">
                Manage your books, categories, and explore your digital library dashboard.
            </p>

        </div>

        <!-- INACTIVE USER WARNING -->
        @if(auth()->user()->status === 'inactive')
            <div class="card border-warning shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="text-warning fw-bold">
                        <i class="fas fa-triangle-exclamation me-1"></i> Account Inactive
                    </h5>

                    <p class="text-muted mb-3">
                        Your account is inactive. Contact admin to restore access.
                    </p>

                    <form method="POST" action="{{ route('contact.admin') }}">
                        @csrf
                        <textarea name="message" class="form-control mb-3" rows="3"
                            placeholder="Explain your issue..."></textarea>

                        <button class="btn btn-danger w-100">
                            <i class="fas fa-paper-plane me-1"></i> Send Email
                        </button>
                    </form>

                </div>
            </div>
        @endif

        <!-- STATS -->
        <div class="row g-4 mb-4">

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Available Books</p>
                            <h3 class="fw-bold">{{ $availableBooks }}</h3>
                        </div>

                        <div class="icon-box bg-primary text-white">
                            <i class="fas fa-book"></i>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">My Books</p>
                            <h3 class="fw-bold">{{ $myBooks }}</h3>
                        </div>

                        <div class="icon-box bg-success text-white">
                            <i class="fas fa-upload"></i>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Categories</p>
                            <h3 class="fw-bold">{{ $totalCategories }}</h3>
                        </div>

                        <div class="icon-box bg-warning text-white">
                            <i class="fas fa-list"></i>
                        </div>

                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 stat-card">
                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">My Favorites</p>
                            <h3 class="fw-bold">{{ $myFavorites }}</h3>
                        </div>

                        <div class="icon-box bg-danger text-white">
                            <i class="fas fa-heart"></i>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- QUICK ACTIONS -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body py-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i> Quick Actions
                    </h5>
                </div>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('addbook') }}" class="btn btn-outline-primary rounded-pill px-3">
                        <i class="fas fa-plus me-1"></i> Upload Book
                    </a>

                    <a href="{{ route('brows.books') }}" class="btn btn-outline-success rounded-pill px-3">
                        <i class="fas fa-search me-1"></i> Browse Books
                    </a>

                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary rounded-pill px-3">
                        <i class="fas fa-user me-1"></i> Profile
                    </a>

                    <a href="{{ route('my.books') }}" class="btn btn-outline-dark rounded-pill px-3">
                        <i class="fas fa-book me-1"></i> My Books
                    </a>

                    <a href="{{ route('my.downloads') }}" class="btn btn-outline-info rounded-pill px-3">
                        <i class="fas fa-download me-1"></i> Downloads
                    </a>

                    <a href="{{ route('my.favorites') }}" class="btn btn-outline-danger rounded-pill px-3">
                        <i class="fas fa-heart me-1"></i> Favorites
                    </a>

                </div>

            </div>
        </div>

        <!-- CHART -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-chart-column me-1 text-primary"></i> Books Uploaded Per Month
            </div>
            <div class="card-body">
                <canvas id="booksChart" height="100"></canvas>
            </div>
        </div>

        <!-- RECENT TABLE -->
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white fw-bold">
                <i class="fas fa-clock me-1 text-primary"></i> Recent Uploads
            </div>

            <div class="card-body p-0 table-responsive">

                <table class="table table-hover mb-0 align-middle">

                    <thead class="table-light">
                        <tr>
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
                                <td class="fw-semibold">{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $book->category->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $book->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('books.showbook', $book->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No uploads yet
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

    <!-- STYLES -->
    <style>
        .stat-card {
            transition: 0.3s;
            border-radius: 16px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
    </style>

    <!-- CHART -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('booksChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months ?? []) !!},
                datasets: [{
                    label: 'Books',
                    data: {!! json_encode($booksPerMonth ?? []) !!},
                    backgroundColor: '#4f46e5'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>

</x-app-layout>