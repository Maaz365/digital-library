<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Book Details') }}
    </h2>
  </x-slot>

  <div class="container mt-3">
    {{-- Back Button --}}
    <div class="mb-2">
      <a href="{{ url()->previous() }}" class="btn btn-secondary">
        ← Back
      </a>
    </div>

    <div class="card shadow p-4">
      @if(session('status'))
        <div class="alert alert-success">
          {{ session('status') }}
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
      <div class="row align-items-center">

        {{-- Left Side - Image --}}
        <div class="col-md-5 text-center">
          <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->cover_image }}"
            class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
        </div>

        {{-- Right Side - Details --}}
        <div class="col-md-7">
          <h2 class="mb-3 h2">{{ $book->title }}</h2>

          <div class="row">
            <div class="col-md-6">
              <p class="mb-2">
                <strong>Author:</strong> {{ $book->author }}
              </p>
            </div>

            <div class="col-md-6">
              <p class="mb-2">
                <strong>Co_Authors:</strong>
                @foreach($book->coAuthors as $coAuthor)
                  <span class="badge bg-secondary">
                    {{ $coAuthor->name }}
                  </span>
                @endforeach
              </p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <p class="mb-2">
                <strong>ISBN:</strong> {{ $book->isbn }}
              </p>
            </div>
            <div class="col-md-6">
              <p class="mb-2">
                <strong>Category:</strong> {{ $book->category->name }}
              </p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <p class="mb-2">
                <strong>Language:</strong> {{ $book->language->name ?? 'N/A' }}
              </p>
            </div>
            <div class="col-md-6">
              <p class="mb-2">
                <strong>Edition:</strong> {{ $book->edition }}
              </p>
            </div>
          </div>

          <hr>

          <h5>Description</h5>
          <p class="text-muted">
            {{ $book->description }}
          </p>

          {{-- Download & Favorite Button (Only for Logged-in Users) --}}
          @auth
              <div class="d-flex align-items-center"></div>
              <a href="{{ route('books.download', $book->id) }}" class="btn btn-success mt-3">
                <i class="fas fa-download"></i> Download
              </a>

              <a href="{{ route('favorite.book', $book->id) }}" class="btn btn-warning mt-3 text-white">
                <i class="fas fa-heart {{ $isFavorite ? 'text-light' : 'text-danger' }}"></i>
                {{ $isFavorite ? 'Remove from Favorite' : 'Add to Favorite' }}
              </a>

              <a href="{{ asset('storage/' . $book->pdf_file) }}" target="_blank" class="btn btn-info mt-3 text-white">
                <i class="fa-solid fa-book-open"></i> Read Book
              </a>
            </div>
          @endauth
      </div>

    </div>
  </div>

</x-app-layout>