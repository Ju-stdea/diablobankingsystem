<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BankingApp - Modern Online Banking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9fafc;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        header {
            background-color: #ffffff;
            padding: 1.2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e5e5;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: bold;
            color: #0d6efd;
        }

        nav a {
            margin-left: 2rem;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #0d6efd;
        }

        .hero {
            background: url('https://images.unsplash.com/photo-1605902711622-cfb43c4437d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') center/cover no-repeat;
            color: #fff;
            padding: 6rem 2rem;
            text-align: center;
            position: relative;
        }

        .hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            margin: auto;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: bold;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: #ddd;
        }

        .hero .btn {
            padding: 0.9rem 1.8rem;
            font-size: 1rem;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            margin: 0 0.5rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-primary {
            background-color: #0d6efd;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .btn-secondary {
            background-color: transparent;
            border: 2px solid #fff;
            color: #fff;
        }

        .btn-secondary:hover {
            background-color: #ffffff22;
        }

        footer {
            text-align: center;
            padding: 2rem 1rem;
            background-color: #f1f3f5;
            color: #777;
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            nav a {
                margin-left: 1rem;
                font-size: 0.95rem;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">BankingApp</div>
        <nav>
            <a href="#">Home</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to Modern Banking</h1>
            <p>Manage your finances securely, efficiently, and with ease. Join thousands of users who trust BankingApp for their everyday banking needs.</p>
            <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
            <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        &copy; {{ date('Y') }} BankingApp. All rights reserved. | Built for simplicity and security.
    </footer>

</body>
</html>
