<?php
// Set page title
$page_title = "Welcome to Online Library";
session_start();

// Include database connection
require_once '../config/database.php';

// Include header template
require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <h1>Welcome to Digital Library</h1>
        <p class="lead">Access thousands of books, ebooks, and resources anytime, anywhere</p>
        <div class="mt-4">
            <a href="student/register.php" class="btn btn-primary btn-lg me-3">Get Started</a>
            <a href="#features" class="btn btn-outline-light btn-lg">Learn More</a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container py-5" id="features">
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <a href="student/login.php" class="text-decoration-none">
                <div class="card h-100 feature-card">
                    <div class="card-body">
                        <h3 class="card-title">📚 Physical Books</h3>
                        <p class="card-text">Request and borrow physical books from our library collection</p>
                        <small class="text-muted">Login to browse and request books</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="student/ebooks.php" class="text-decoration-none">
                <div class="card h-100 feature-card">
                    <div class="card-body">
                        <h3 class="card-title">📖 E-Books</h3>
                        <p class="card-text">Read and download e-books in PDF format</p>
                        <small class="text-muted">Login to access digital library</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 feature-card">
                <div class="card-body">
                    <h3 class="card-title">⏰ 24/7 Access</h3>
                    <p class="card-text">Access library resources anytime from any device</p>
                    <small class="text-muted">Available round the clock</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer template
require_once 'templates/footer.php';
?>