<?php
require_once 'config.php';
include 'includes/header.php';
?>

<div class="hero-section text-center text-light d-flex align-items-center justify-content-center" style="min-height: 80vh; background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); padding-top: 80px;">
    <div class="container">
        <h1 class="display-3 fw-bold mb-4 animate-up">Empower Your College Learning</h1>
        <p class="lead mb-5 animate-up-delay">Access syllabus, notes, past papers, code editor, and quizzes all in one place.</p>
        <div class="d-flex justify-content-center gap-3 animate-up-delay-2">
            <a href="register.php" class="btn btn-warning btn-lg fw-bold rounded-pill px-5 shadow">Get Started</a>
            <a href="login.php" class="btn btn-outline-light btn-lg fw-bold rounded-pill px-5 shadow">Login</a>
        </div>
    </div>
</div>

<div class="container my-5 py-5">
    <h2 class="text-center fw-bold mb-5">Platform Features</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 hover-card text-center p-4">
                <div class="card-body">
                    <div class="icon-box bg-primary text-white rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; font-size: 30px;">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h5 class="card-title fw-bold">Structured Syllabus</h5>
                    <p class="card-text text-muted">Branch-wise and semester-wise organized syllabus and notes.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 hover-card text-center p-4">
                <div class="card-body">
                    <div class="icon-box bg-success text-white rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; font-size: 30px;">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <h5 class="card-title fw-bold">Live Code Editor</h5>
                    <p class="card-text text-muted">Practice Python, C, C++, HTML, CSS, JS directly in your browser.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 hover-card text-center p-4">
                <div class="card-body">
                    <div class="icon-box bg-danger text-white rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; font-size: 30px;">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <h5 class="card-title fw-bold">Interactive Quizzes</h5>
                    <p class="card-text text-muted">Test your knowledge with topic-wise MCQs and track your progress.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
