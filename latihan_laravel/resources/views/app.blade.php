<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kopi Senja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap');

        body { background-color: #fdfbf7; color: #4a3b32; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding: 0; }
        
        /* NAVBAR STYLE */
        .navbar { background-color: #553c2a !important; padding: 20px 0; border: none; }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: #ffffff !important; font-style: italic; }
        .nav-link { color: #ffffff !important; font-size: 1.2rem; font-weight: 500; margin-left: 20px; }
        .nav-link:hover { text-decoration: underline; text-underline-offset: 8px; }
        
        /* HERO FULL SCREEN BACKGROUND */
        /* HERO BACKGROUND ADJUSTMENT */
        .hero-full-width { 
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1600&auto=format&fit=crop'); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 65vh; /* Mengurangi tinggi layar dari 80vh ke 65vh agar gambar tidak terlalu besar */
            width: 100%;
            margin: 0;
            padding: 0;
        }
        

        .serif-title { font-family: 'Playfair Display', serif; color: #ffffff; }
        .btn-coffee { background-color: #553c2a; color: white !important; border: none; padding: 12px 30px; border-radius: 4px; font-weight: 600; }
        .card-custom { background: #ffffff; border: 1px solid #ede8e0; border-radius: 8px; padding: 30px; }
        .form-control { background-color: #faf8f5; border: 1px solid #dcd6cd; padding: 12px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Kopi Senja</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div>
        @yield('content')
    </div>

    <footer class="text-center py-4 text-muted" style="background-color: #faf6f0; border-top: 1px solid #ede8e0; margin-top: 0;">
        <small>&copy; 2026 Kopi Senja Space. All rights reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>