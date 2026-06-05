<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Digital - Library</title>
  <link rel="stylesheet" href="{{asset('homestyle.css')}}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="shortcut icon" href="front_end/images/favicon.png" type="image/x-icon">
  {{-- custom contact css --}}
  <link rel="stylesheet" href="about-us.css">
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
          <a href="#about">About</a>
          <a href="#contact">Contact</a>
          <a href="#faq">FAQ</a>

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

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      @auth
        <h1>Welcome back, {{ Auth::user()->name ?? 'User' }}!</h1>
        <p>Revisit your favorite titles, and discover new insights from the materials you’ve collected. Easily upload your
          own documents, notes, and resources to keep everything organized in one convenient place, making it simple to
          read, manage, and access your content anytime.</p>
      @endauth

      @guest
        <h1>Welcome to Digital Library</h1>
        <p>Browse hundreds of academic books for free. <br>
          Create an account to upload, bookmark, and download materials.</p>
        <a href="{{ route('login') }}" class="btn btn-primary btn btn-primary">Login to Explore</a>
      @endguest

    </div>
  </section>

  <!-- search -->
  <div class="container">

    <div class="books-letter">
      <h3>Find Your Favorite Book</h3>
      <p>Discover books by title and author and find your next great read in seconds.</p>

      <form class="books-letter-form" action="{{ route('books.search') }}" method="GET">
        <input type="search" name="query" placeholder="Search by title, author or category" required>
        <button id="results" type="submit">Search</button>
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
            <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : 'public/img/default-book.png' }}">
          </div>

          <div class="post-content" style="">
            <h3 class="book-title">{{ $book->title }}</h3>
            <p class="book-author">Author: {{ $book->author }}</p>
            <p class="book-category">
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
    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
      {{ $books->links() }}
    </div>

    <!-- Categories -->
    <h2 class="section-title">Browse By Categories</h2>
    <div class="categories">
      <a href="/" class="category-tag all-cat">
        All
      </a>
      @foreach ($categories as $category)
        <a href="{{ route('category.show', $category->id) }}" class="category-tag">
          {{ $category->name }}
        </a>
      @endforeach
    </div>
  </div>

  <!-- About Section -->
  <section id="about" class="about-section">
    <div class="container">
      <h2 class="section-title">About Us</h2>
      <div class="about-content">
        <div class="about-text">
          <h2>{{ $about->title }}</h2>

          <p>{{ $about->description1 }}</p>

          <p id="moreText" style="display: none;">
            {{ $about->description2 }}
          </p>

          <button id="toggleBtn" class="btn-read p-2">
            Learn More
          </button>
        </div>

        <div class="about-image">
          <img src="{{ asset('storage/' . $about->image) }}" alt="About">
        </div>
      </div>
    </div>
  </section>


  <!-- Contact Section -->
  <section id="contact" class="contact-section">
    <div class="container">

      <h2 class="section-title">{{ $contact->title ?? 'Contact Us' }}</h2>

      <!-- SUCCESS MESSAGE -->
      @if(session('success'))
        <div class="alert alert-success mt-3">
          <i class="fa-solid fa-circle-check me-1"></i>
          {{ session('success') }}
        </div>
      @endif

      <!-- ERROR MESSAGE -->
      @if($errors->any())
        <div class="alert alert-danger mt-3">
          <ul class="mb-0">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="contact-wrapper">

        <!-- INFO -->
        <div class="contact-info">
          <h3>{{ $contact->heading ?? '' }}</h3>

          <p>{{ $contact->description ?? '' }}</p>

          <p><strong>Email:</strong> {{ $contact->email ?? '' }}</p>
          <p><strong>Phone:</strong> {{ $contact->phone ?? '' }}</p>
        </div>

        <!-- FORM -->
        <form class="contact-form" action="{{ route('contact.send') }}" method="POST">
          @csrf

          <input type="text" name="name" placeholder="Your Name" required>
          <input type="email" name="email" placeholder="Your Email" required>
          <textarea name="message" rows="5" placeholder="Your Message" required></textarea>

          <button type="submit">Send Message</button>
        </form>

      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="faq-section" id="faq">
    <div class="container">

      <h2 class="section-title">Frequently Asked Questions</h2>

      <div class="faq-container">

        <div class="faq-item">
          <button class="faq-question">
            How can I download books?
            <i class="fas fa-chevron-down"></i>
          </button>

          <div class="faq-answer">
            <p>
              Create an account, log in, and open the book details page.
              From there you can download available books instantly.
            </p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            Is Digital Library free to use?
            <i class="fas fa-chevron-down"></i>
          </button>

          <div class="faq-answer">
            <p>
              Yes, Digital Library is completely free for students and readers.
            </p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            Can I upload my own books?
            <i class="fas fa-chevron-down"></i>
          </button>

          <div class="faq-answer">
            <p>
              Yes. Registered users can upload educational materials,
              notes, and books directly from their dashboard.
            </p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            How do I search for books?
            <i class="fas fa-chevron-down"></i>
          </button>

          <div class="faq-answer">
            <p>
              Use the search bar on the homepage to search by title,
              author, or category.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <h3 style="font-size: 22px; font-weight: bold;">About <span class="logo">Digital<span>Library</span></a></h3>
          <p>{{ $about->description1 }}</p>
          <div class="social-links">
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-github"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
        <div class="footer-column">
          <h3>Quick Links</h3>
          <ul class="footer-links">
            <li><a href="/">Home</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="{{ route('privacy') }}">Privacy & Policy</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h3>Categories</h3>

          <ul class="footer-links">
            @foreach ($categories as $index => $category)
              <li class="category-item {{ $index >= 4 ? 'd-none extra-category' : '' }}">
                <a href="{{ route('category.show', $category->id) }}">
                  {{ $category->name }}
                </a>
              </li>
            @endforeach
          </ul>

          @if(count($categories) > 4)
            <button id="toggleCategories" class="btn btn-sm ">More</button>
          @endif
        </div>
      </div>
      <div class="copyright">
        <p>&copy; 2025 DigitalLibrary. All rights reserved. Built with Maaz Niazi.</p>
      </div>
    </div>
  </footer>

  <script>
    const btn = document.getElementById('toggleBtn');
    const moreText = document.getElementById('moreText');

    btn.addEventListener('click', function () {
      if (moreText.style.display === 'none') {
        moreText.style.display = 'block';
        btn.innerText = 'Show Less';
      } else {
        moreText.style.display = 'none';
        btn.innerText = 'Learn More';
      }
    });

  </script>
  {{-- more button of categories in footer --}}
  <script>
    document.getElementById('toggleCategories')?.addEventListener('click', function () {
      let hiddenItems = document.querySelectorAll('.extra-category');

      hiddenItems.forEach(item => {
        item.classList.toggle('d-none');
      });

      // Change button text
      this.textContent = this.textContent === 'More' ? 'Less' : 'More';
    });
  </script>

  {{-- load in the results position after searching --}}
  <script>
    window.onload = function () {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.has('query')) {
        document.getElementById('results').scrollIntoView({
          behavior: 'smooth'
        });
      }
    };
  </script>

  {{-- faq system --}}
  <script>
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
      const question = item.querySelector('.faq-question');

      question.addEventListener('click', () => {

        faqItems.forEach(faq => {
          if (faq !== item) {
            faq.classList.remove('active');
          }
        });

        item.classList.toggle('active');
      });
    });
  </script>

</body>

</html>