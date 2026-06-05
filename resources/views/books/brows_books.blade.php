<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0 fw-bold">
                <i class="fas fa-book-open text-primary me-2"></i> Browse Books
            </h2>
        </div>
    </x-slot>

    <div class="container py-4">

        {{-- HERO SEARCH --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <h4 class="fw-bold mb-1">📚 Find Your Next Book</h4>
                <p class="text-muted mb-3">
                    Search by title, author or category instantly.
                </p>

                <form action="{{ route('brows.books') }}" method="GET">
                    <div class="input-group input-group-lg">

                        <input type="text"
                               name="query"
                               class="form-control"
                               placeholder="Search books, authors, categories..."
                               value="{{ $q ?? '' }}">

                        <button class="btn btn-primary px-4">
                            <i class="fas fa-search me-1"></i> Search
                        </button>

                    </div>
                </form>

            </div>
        </div>

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="fw-bold mb-0 text-dark">
                {{ isset($q) ? "Results for: \"$q\"" : "All Books" }}
            </h5>

            <span class="text-muted small">
                {{ count($books) }} books found
            </span>

        </div>

        {{-- BOOK GRID --}}
        <div class="row g-4">

            @forelse($books as $book)

                <div class="col-md-3">

                    <div class="card border-0 shadow-sm h-100 rounded-4 book-card">

                        {{-- IMAGE --}}
                        <div class="position-relative">

                            <img src="{{ $book->cover_image
                                ? asset('storage/' . $book->cover_image)
                                : asset('img/default-book.png') }}"
                                class="card-img-top rounded-top-4"
                                style="height: 220px; object-fit: cover;">

                            {{-- CATEGORY BADGE --}}
                            <span class="position-absolute top-0 start-0 m-2 badge bg-dark">
                                {{ $book->category->name ?? 'Uncategorized' }}
                            </span>

                        </div>

                        {{-- BODY --}}
                        <div class="card-body d-flex flex-column">

                            <h6 class="fw-bold mb-1 text-truncate">
                                {{ $book->title }}
                            </h6>

                            <p class="text-muted small mb-1">
                                {{ $book->author }}
                            </p>

                            <p class="text-muted small flex-grow-1">
                                {{ Str::limit($book->description, 80) }}
                            </p>

                            <a href="{{ route('books.showbook', $book->id) }}"
                               class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-auto">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <div class="text-muted">
                        <i class="fas fa-book fa-3x mb-3"></i>
                        <h5>No books found</h5>
                        <p>Try adjusting your search keywords</p>
                    </div>

                </div>

            @endforelse

        </div>

    </div>

    {{-- HOVER STYLE --}}
    <style>
        .book-card {
            transition: 0.2s ease-in-out;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
    </style>

</x-app-layout>