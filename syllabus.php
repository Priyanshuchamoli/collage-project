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
        <h2 class="fw-bold">Your Syllabus</h2>
        <a href="dashboard.php" class="btn btn-outline-primary"><i class="fa-solid fa-arrow-left me-2"></i>Back to Dashboard</a>
    </div>

    <?php if (empty($subjects)): ?>
        <div class="alert alert-info">No subjects found for your current semester.</div>
    <?php else: ?>
        <div class="accordion" id="syllabusAccordion">
            <?php foreach ($subjects as $index => $subject): ?>
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header" id="heading<?= $subject['id'] ?>">
                        <button class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?> fw-bold bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $subject['id'] ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="collapse<?= $subject['id'] ?>">
                            <?= htmlspecialchars($subject['name']) ?>
                        </button>
                    </h2>
                    <div id="collapse<?= $subject['id'] ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="heading<?= $subject['id'] ?>" data-bs-parent="#syllabusAccordion">
                        <div class="accordion-body bg-light">
                            <?php
                            // Fetch units for this subject
                            $stmt_units = $pdo->prepare("SELECT * FROM units WHERE subject_id = ? ORDER BY unit_number ASC");
                            $stmt_units->execute([$subject['id']]);
                            $units = $stmt_units->fetchAll();

                            if (empty($units)): ?>
                                <p class="text-muted mb-0">No units defined yet.</p>
                            <?php else: ?>
                                <ul class="list-group list-group-flush rounded-3">
                                    <?php foreach ($units as $unit): ?>
                                        <li class="list-group-item bg-transparent">
                                            <h6 class="fw-bold text-primary mb-2">Unit <?= htmlspecialchars($unit['unit_number']) ?>: <?= htmlspecialchars($unit['title']) ?></h6>
                                            <?php
                                            // Fetch syllabus topics for this unit
                                            $stmt_topics = $pdo->prepare("SELECT * FROM syllabus WHERE unit_id = ? ORDER BY serial_order ASC");
                                            $stmt_topics->execute([$unit['id']]);
                                            $topics = $stmt_topics->fetchAll();
                                            
                                            if (!empty($topics)): ?>
                                                <ul class="mb-0 text-muted" style="font-size: 0.95rem;">
                                                    <?php foreach ($topics as $topic): ?>
                                                        <li><?= htmlspecialchars($topic['topic_title']) ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php else: ?>
                                                <p class="text-muted small mb-0 ms-3">No topics added.</p>
                                            <?php endif; ?>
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
