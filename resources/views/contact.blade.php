<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Contact Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    {{-- custom contact css --}}
    <link rel="stylesheet" href="contact.css">
</head>

<body>

    <div class="container">
        <div class="card">

            <h2>Contact Admin</h2>
            <p>Your account is inactive. Send a message to admin via EMAIL activate it.</p>

            <!-- Success -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error -->
            @error('message')
                <div class="alert alert-error">
                    {{ $message }}
                </div>
            @enderror

            <!-- User Info -->
            <div class="user-info">
                <strong>Name:</strong> {{ auth()->user()->name }} <br>
                <strong>Email:</strong> {{ auth()->user()->email }}
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('contact.admin') }}">
                @csrf

                <textarea name="message" placeholder="Write your message to admin..." required></textarea>

                <br><br>

                <button type="submit" class="btn">Send Message</button>
            </form>

            <!-- Logout -->
            <div class="logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button>Logout</button>
                </form>
            </div>

        </div>
    </div>

</body>

</html>