<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        /* Maroon Text Override */
        .text-maroon {
            color: #78013f !important;
        }

        /* Navbar Styling */
        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .hero-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            max-width: 1000px;
            width: 100%;
            display: flex;
            min-height: 500px;
        }

        /* Left Side: Image Area */
        .hero-image {
            background-color: #fdfdfd;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
        }

        /* Right Side: Content Area */
        .hero-content {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
        }

        .hero-content h1 {
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        .hero-content p {
            color: #666;
            margin-bottom: 30px;
        }

        /* Maroon Buttons */
        .btn-maroon {
            background-color: #78013f;
            color: white !important;
            border: none;
            transition: 0.3s;
        }

        .btn-maroon:hover {
            background-color: #5a012f;
            transform: translateY(-2px);
        }

        .btn-custom-primary {
            background-color: #78013f;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-custom-primary:hover {
            background-color: #5a012f;
            color: white;
            transform: translateY(-2px);
        }

        .btn-custom-outline {
            border: 2px solid #78013f;
            padding: 10px 30px;
            border-radius: 50px;
            color: #78013f;
            font-weight: 600;
            margin-left: 10px;
            transition: 0.3s;
        }

        .btn-custom-outline:hover {
            background-color: #5a012f;
            color: white;
            border-color: #5a012f;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-container {
                flex-direction: column;
            }
            .hero-image {
                padding: 20px;
            }
            .hero-content {
                padding: 40px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold text-maroon" href="{{ url('/') }}">STUDENT MS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle btn btn-light px-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Hi, {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-maroon ms-lg-3 px-4 rounded-pill" href="{{ route('register') }}">Join Free</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="hero-container">
            <div class="hero-image d-none d-md-flex"> 
                <img src="https://illustrations.popsy.co/white/studying.svg" alt="A student sitting at a desk with an open book and graduation cap nearby, surrounded by educational elements like a pencil and apple, conveying a sense of academic achievement and learning in a calm, bright environment">
            </div>

            <div class="hero-content">
                <h1>Manage Your <br><span class="text-maroon">Education</span> Effortlessly</h1>
                <p class="lead">Manage your students easily with Laravel Breeze authentication.</p>

                <div class="actions">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-custom-primary shadow">Get Started</a>
                        <a href="{{ route('register') }}" class="btn btn-custom-outline">Register Now</a>
                    @else
                        <div class="alert alert-light border-0 shadow-sm p-3 mb-4">
                            You are logged in as <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <a href="{{ route('dashboard') }}" class="btn btn-custom-primary shadow">Go to Dashboard</a>
                    @endguest
                </div>

                <div class="mt-5 text-muted small">
                    © {{ date('Y') }} Student Management System. All rights reserved.
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
