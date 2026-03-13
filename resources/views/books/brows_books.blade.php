<x-app-layout>
  <x-slot name="header">
    <h2 class="h4 mb-0">
      Brows All Books
    </h2>
  </x-slot>

  <div class="library-page">
    <div class="container py-4">
      <!-- search -->
      <div class="books-letter">
        <h3>Find Your Favorite Book</h3>
        <p>Discover books by title and author and find your next great read in seconds.</p>

        <form class="books-letter-form" action="{{ route('brows.books') }}" method="GET">
          <input type="search" name="query" placeholder="Search by title, author or category" required>
          <button type="submit">Search</button>
        </form>
      </div>

      <!-- Browse Books -->
      <h2 class="section-title">
        {{ isset($q) ? 'Search Results for: ' . $q : 'Browse Books' }}
      </h2>

      <div class="featured-posts">

        @forelse ($books as $book)
          <div class="post-card">
            <div class="post-image">
              <img
                src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('img/default-book.png') }}">
            </div>

            <div class="post-content" style="">
              <h3 class="book-title">{{ $book->title }}</h3>
              <p class="book-author">Author: {{ $book->author }}</p>
              <p class="book-category p-0">
                Category: {{ $book->category->name ?? 'Uncategorized' }}
              </p>

              <a href="{{ route('books.show', $book->id) }}" class="btn-read">
                View Details
              </a>

            </div>
          </div>
        @empty
          <p style="text-align:center; font-weight:bold; font-size: 20px;">
            No books found 😢
          </p>
        @endforelse

      </div>


      <!-- Categories -->
      {{-- <h2 class="section-title">Browse By Categories</h2>
      <div class="categories">
        <a href="/" class="category-tag all-cat">
          All
        </a>
        @foreach ($categories as $category)
        <a href="{{ route('category.show', $category->id) }}" class="category-tag">
          {{ $category->name }}
        </a>
        @endforeach
      </div> --}}

    </div>
  </div>
</x-app-layout>