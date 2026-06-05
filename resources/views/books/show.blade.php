<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Digital - Library</title>
  <link rel="stylesheet" href="{{asset('homestyle.css')}}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="shortcut icon" href="front_end/images/favicon.png" type="image/x-icon">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>

<body>
  <!-- Header -->
  <header>
    <div class="container">
      <nav class="navbar">
        <a href="/" class="logo">Digital<span>Library</span></a>
        <div class="nav-links">
          <a href="{{route('home')}}" class="active">Home</a>
          <a href="">Blog</a>
          <a href="">About</a>
          <a href="">Contact</a>
          @if (Route::has('login'))
            @auth
              <a href="{{route('dashboard')}}"
                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                Dashboard
              </a>
            @else
              <a href="{{route('login')}}">Login</a>
              <a href="{{route('register')}}">Register</a>
            @endauth

          @endif
        </div>
      </nav>
    </div>
  </header>

  <div class="container mt-3">
    {{-- Back Button --}}
    <div class="mb-4">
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
          <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="img-fluid rounded"
            style="max-height: 400px; object-fit: cover;">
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
                <strong>Language:</strong>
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

          {{-- Download Button (Only for Logged-in Users) --}}
          @auth
            <div class="d-flex align-items-center">
              <a href="{{ route('books.download', $book->id) }}" class="btn btn-success btn-sm mt-3 me-3">
                <i class="fas fa-download"></i> Download
              </a>

              <a href="{{ route('favorite.book', $book->id) }}" class="btn btn-warning mt-3 text-white btn-sm me-3">
                <i class="fas fa-heart {{ $isFavorite ? 'text-light' : 'text-danger' }}"></i>
                {{ $isFavorite ? 'Remove from Favorite' : 'Add to Favorite' }}
              </a>

              <a href="{{ asset('storage/' . $book->pdf_file) }}" target="_blank"
                class="btn btn-info btn-sm mt-3 text-white">
                <i class="fa-solid fa-book-open"></i> Read Book
              </a>
            </div>
          @endauth
        </div>

      </div>
    </div>
  </div>

</body>

</html>