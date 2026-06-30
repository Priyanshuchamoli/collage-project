<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT u.full_name, b.name as branch_name, y.year_name, s.sem_name 
    FROM users u 
    LEFT JOIN branches b ON u.branch_id = b.id 
    LEFT JOIN years y ON u.year_id = y.id
    LEFT JOIN semesters s ON u.semester_id = s.id
    WHERE u.id = :id
");
$stmt->execute(['id' => $user_id]);
$user_info = $stmt->fetch();

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white shadow-sm border-0 p-4 rounded-4 position-relative overflow-hidden">
                <!-- Decorative Circle -->
                <div class="position-absolute top-0 end-0 bg-white rounded-circle opacity-10" style="width: 200px; height: 200px; margin-top: -50px; margin-right: -50px;"></div>
                
                <div class="d-flex justify-content-between align-items-center position-relative z-1">
                    <div>
                        <h2 class="fw-bold mb-1">Hello, <?= htmlspecialchars($user_info['full_name']) ?>! 👋</h2>
                        <p class="mb-0 text-white-50 fw-semibold">
                            <?= htmlspecialchars($user_info['branch_name']) ?> | 
                            <?= htmlspecialchars($user_info['year_name']) ?> | 
                            <?= htmlspecialchars($user_info['sem_name']) ?>
                        </p>
                    </div>
                    <div class="text-end">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_info['full_name']) ?>&background=random&color=fff&size=80" class="rounded-circle border border-3 border-white shadow">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h4 class="fw-bold mb-4">Quick Actions</h4>
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <a href="syllabus.php" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm hover-card text-center py-4 rounded-4">
                    <div class="card-body">
                        <i class="fa-solid fa-list-check fa-3x text-primary mb-3"></i>
                        <h5 class="fw-bold text-dark">Syllabus</h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="notes.php" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm hover-card text-center py-4 rounded-4">
                    <div class="card-body">
                        <i class="fa-solid fa-file-pdf fa-3x text-danger mb-3"></i>
                        <h5 class="fw-bold text-dark">Study Notes</h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="practice.php" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm hover-card text-center py-4 rounded-4">
                    <div class="card-body">
                        <i class="fa-solid fa-laptop-code fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold text-dark">Code Practice</h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="quizzes.php" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm hover-card text-center py-4 rounded-4">
                    <div class="card-body">
                        <i class="fa-solid fa-brain fa-3x text-warning mb-3"></i>
                        <h5 class="fw-bold text-dark">Quizzes</h5>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Progress Tracker (Mockup) -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-5">
        <h5 class="fw-bold mb-4">Your Progress</h5>
        
        <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
                <span class="fw-semibold">Data Structures</span>
                <span class="text-muted">75%</span>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 75%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
        
        <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
                <span class="fw-semibold">Operating Systems</span>
                <span class="text-muted">40%</span>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar bg-primary" role="progressbar" style="width: 40%;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
