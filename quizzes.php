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

// Get user's branch and semester
$stmt = $pdo->prepare("SELECT branch_id, semester_id FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$branch_id = $user['branch_id'];
$semester_id = $user['semester_id'];

// Fetch subjects for this branch and semester
$stmt_subjects = $pdo->prepare("SELECT * FROM subjects WHERE branch_id = ? AND semester_id = ?");
$stmt_subjects->execute([$branch_id, $semester_id]);
$subjects = $stmt_subjects->fetchAll();

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Interactive Quizzes</h2>
        <a href="dashboard.php" class="btn btn-outline-primary"><i class="fa-solid fa-arrow-left me-2"></i>Back to Dashboard</a>
    </div>

    <?php if (empty($subjects)): ?>
        <div class="alert alert-info">No subjects found for your current semester to fetch quizzes.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($subjects as $subject): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100 rounded-4 hover-card">
                        <div class="card-header bg-warning text-dark py-3">
                            <h5 class="card-title mb-0 fw-bold"><i class="fa-solid fa-brain me-2"></i><?= htmlspecialchars($subject['name']) ?></h5>
                        </div>
                        <div class="card-body bg-light">
                            <?php
                            // Fetch quizzes for this subject
                            $stmt_quizzes = $pdo->prepare("SELECT * FROM quizzes WHERE subject_id = ?");
                            $stmt_quizzes->execute([$subject['id']]);
                            $quizzes = $stmt_quizzes->fetchAll();

                            if (empty($quizzes)): ?>
                                <p class="text-muted mb-0">No quizzes available for this subject yet.</p>
                            <?php else: ?>
                                <ul class="list-group list-group-flush rounded-3">
                                    <?php foreach ($quizzes as $quiz): ?>
                                        <?php
                                            // Check if user has taken this quiz
                                            $stmt_result = $pdo->prepare("SELECT * FROM quiz_results WHERE user_id = ? AND quiz_id = ? ORDER BY taken_at DESC LIMIT 1");
                                            $stmt_result->execute([$user_id, $quiz['id']]);
                                            $result = $stmt_result->fetch();
                                        ?>
                                        <li class="list-group-item bg-white mb-2 shadow-sm rounded border-0">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($quiz['title']) ?></h6>
                                                <?php if($result): ?>
                                                    <span class="badge bg-success rounded-pill px-3 py-2">Score: <?= $result['score'] ?>/<?= $result['total'] ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <a href="take_quiz.php?id=<?= $quiz['id'] ?>" class="btn btn-sm btn-outline-primary fw-bold">
                                                    <?= $result ? 'Retake Quiz' : 'Start Quiz' ?>
                                                </a>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
