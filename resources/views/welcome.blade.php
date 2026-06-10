<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            color: white;
        }

        .feature-card {
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .stats-card {
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .navbar-brand {
            font-weight: 700;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="/">
            Expense Management
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#features">
                        Features
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">
                        Contact
                    </a>
                </li>

            </ul>

            <div class="d-flex">

                @auth

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-light">
                        Dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}"
                       class="btn btn-outline-light me-2">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-light">
                        Register
                    </a>

                @endauth

            </div>

        </div>

    </div>
</nav>

<!-- Hero Section -->
<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="badge bg-light text-primary fs-6 mb-3">
                    Personal Finance Tracker
                </span>

                <h1 class="display-3 fw-bold mb-4">
                    Manage Your Finances Smarter
                </h1>

                <p class="lead mb-4">

                    Track income, expenses, wallet balances,
                    transfers, and reports in one centralized system.

                </p>

                @guest

                    <a href="{{ route('register') }}"
                       class="btn btn-light btn-lg me-2">
                        Get Started
                    </a>

                @endguest

                <a href="#features"
                   class="btn btn-outline-light btn-lg">
                    Learn More
                </a>

            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">

                <div class="card stats-card border-0">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between">

                            <div>

                                <small class="text-muted">
                                    Total Balance
                                </small>

                                <h2 class="text-success fw-bold">
                                    $12,450
                                </h2>

                            </div>

                            <div class="text-end">

                                <small class="text-muted">
                                    Monthly Growth
                                </small>

                                <h5 class="text-primary">
                                    +15%
                                </h5>

                            </div>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">

                            <span>Income</span>

                            <strong class="text-success">
                                $3,500
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between mb-3">

                            <span>Expense</span>

                            <strong class="text-danger">
                                $1,200
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between">

                            <span>Savings</span>

                            <strong class="text-primary">
                                $2,300
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Features -->
<section id="features" class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Key Features
            </h2>

            <p class="text-muted">
                Everything you need to manage your personal finances.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">

                <div class="card feature-card h-100">

                    <div class="card-body text-center">

                        <h5 class="card-title">
                            Categories
                        </h5>

                        <p class="card-text">
                            Organize your income and expenses into categories.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="card feature-card h-100">

                    <div class="card-body text-center">

                        <h5 class="card-title">
                            Wallets
                        </h5>

                        <p class="card-text">
                            Manage multiple wallets and accounts.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="card feature-card h-100">

                    <div class="card-body text-center">

                        <h5 class="card-title">
                            Transactions
                        </h5>

                        <p class="card-text">
                            Record and track income and expenses.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="card feature-card h-100">

                    <div class="card-body text-center">

                        <h5 class="card-title">
                            Reports
                        </h5>

                        <p class="card-text">
                            Analyze spending habits and financial performance.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- About -->
<section id="about" class="bg-light py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8 text-center">

                <h2 class="section-title">
                    Why Choose Expense Management?
                </h2>

                <p class="lead text-muted">

                    Expense Management helps you monitor your finances,
                    manage budgets, track expenses, and make better
                    financial decisions.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- Contact -->
<section id="contact" class="py-5">

    <div class="container text-center">

        <h2 class="section-title">
            Get Started Today
        </h2>

        <p class="text-muted mb-4">

            Create an account and start managing your finances efficiently.

        </p>

        @guest

            <a href="{{ route('register') }}"
               class="btn btn-primary btn-lg">
                Create Free Account
            </a>

        @else

            <a href="{{ route('dashboard') }}"
               class="btn btn-primary btn-lg">
                Go To Dashboard
            </a>

        @endguest

    </div>

</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4">

    <div class="container text-center">

        <p class="mb-0">
            © {{ date('Y') }} Expense Management System.
            All Rights Reserved.
        </p>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
