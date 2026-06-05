<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - Digital Library</title>

    <link rel="stylesheet" href="{{ asset('homestyle.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="/" class="logo">Digital<span>Library</span></a>

                <div class="nav-links">
                    <a href="{{ route('home') }}">Home</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Privacy Content -->
    <section class="about-section">
        <div class="container">

            <h2 class="section-title">Privacy Policy</h2>

            <div class="about-text">

                <p>
                    At Digital Library, we value your privacy and are committed
                    to protecting your personal information.
                </p>

                <p>
                    We only collect basic account information such as your name
                    and email address for authentication and improving user experience.
                </p>

                <p>
                    Uploaded books and materials remain the responsibility of
                    the users who upload them.
                </p>

                <p>
                    We do not sell or share your personal information with third parties.
                </p>

                <p>
                    By using Digital Library, you agree to our terms and policies.
                </p>

            </div>

        </div>
    </section>

</body>

</html>