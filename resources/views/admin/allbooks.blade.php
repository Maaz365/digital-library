<x-app-layout>

    <x-slot name="header">
        <h2 class="h4 mb-0">
            <i class="fas fa-books me-2"></i> All Uploaded Books
        </h2>
    </x-slot>

    <div class="container py-4">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 text-dark fw-bold">
                <i class="fas fa-layer-group me-2 text-primary"></i> Books Management
            </h4>
            <a href="{{ route('admin.addbook') }}" class="btn btn-secondary btn-sm px-5"><i class="fas fa-plus me-1"></i> Add New Book</a>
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

            <div class="card-header bg-dark text-white">
                <i class="fas fa-table me-2"></i> Book Records
            </div>

            <div class="card-body p-0 table-responsive">

                <!-- SEARCH + FILTER BAR -->
                <div class="p-3 border-bottom bg-light">

                    <div class="row g-2">

                        <!-- Search -->
                        <div class="col-md-6">
                            <input type="text" id="searchInput" class="form-control"
                                placeholder="🔍 Search by title, author, category...">
                        </div>

                        <!-- Category Filter -->
                        <div class="col-md-3">
                            <select id="categoryFilter" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($book->pluck('category.name')->unique() as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Reset -->
                        <div class="col-md-3">
                            <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                        </div>

                    </div>

                </div>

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

                        @forelse($book as $books)

                            <tr class="book-row" data-title="{{ strtolower($books->title) }}"
                                data-author="{{ strtolower($books->author) }}"
                                data-category="{{ strtolower($books->category->name ?? '') }}">

                                <!-- ID -->
                                <td class="fw-bold text-muted">#{{ $books->id }}</td>

                                <!-- Title -->
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $books->title }}
                                    </div>
                                </td>

                                <!-- Author (NO ICON as requested) -->
                                <td>
                                    <span class="text-secondary">
                                        <strong>{{ $books->author }}</strong>
                                    </span>
                                </td>

                                <!-- Description (FIXED WIDTH + CLEAN LOOK) -->
                                <td style="max-width: 250px;">
                                    <span class="text-muted small d-block text-truncate" title="{{ $books->description }}">
                                        {{ Str::limit($books->description, 50, '...') }}
                                    </span>
                                </td>

                                <!-- Category -->
                                <td>
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-tag me-1"></i>
                                        {{ $books->category->name ?? 'N/A' }}
                                    </span>
                                </td>

                                <!-- Image -->
                                <td>
                                    <img src="{{ asset('storage/' . $books->cover_image) }}" class="rounded shadow-sm"
                                        style="height: 70px; width: 55px; object-fit: cover;">
                                </td>

                                <!-- Actions -->
                                <td class="d-flex align-items-center justify-content-center"
                                                style="height: 100px">
                                    <a href="{{ route('admin.showbook', $books->id) }}"
                                        class="btn btn-sm btn-outline-primary mb-1 me-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.editbook', $books->id) }}"
                                        class="btn btn-sm btn-outline-warning mb-1 me-1">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.destroybook', $books->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Are you sure you want to delete this book?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-2"></i><br>
                                    No books found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>
        </div>
        
        {{-- pagination --}}
        <div class="mt-4">
            {{ $book->links() }}
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const rows = document.querySelectorAll('.book-row');

        function filterTable() {
            let search = searchInput.value.toLowerCase();
            let category = categoryFilter.value.toLowerCase();

            rows.forEach(row => {

                let title = row.dataset.title;
                let author = row.dataset.author;
                let cat = row.dataset.category;

                let matchSearch =
                    title.includes(search) ||
                    author.includes(search) ||
                    cat.includes(search);

                let matchCategory =
                    category === "" || cat === category;

                if (matchSearch && matchCategory) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        }

        searchInput.addEventListener('input', filterTable);
        categoryFilter.addEventListener('change', filterTable);

        function resetFilters() {
            searchInput.value = "";
            categoryFilter.value = "";
            filterTable();
        }
    </script>

</x-app-layout>