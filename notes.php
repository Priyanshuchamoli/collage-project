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
        <h2 class="fw-bold">Study Notes</h2>
        <a href="dashboard.php" class="btn btn-outline-primary"><i class="fa-solid fa-arrow-left me-2"></i>Back to Dashboard</a>
    </div>

    <?php if (empty($subjects)): ?>
        <div class="alert alert-info">No subjects found for your current semester.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($subjects as $subject): ?>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100 rounded-4 overflow-hidden">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="card-title mb-0 fw-bold"><i class="fa-solid fa-book me-2"></i><?= htmlspecialchars($subject['name']) ?></h5>
                        </div>
                        <div class="card-body bg-light">
                            <?php
                            // Fetch units for this subject
                            $stmt_units = $pdo->prepare("SELECT * FROM units WHERE subject_id = ? ORDER BY unit_number ASC");
                            $stmt_units->execute([$subject['id']]);
                            $units = $stmt_units->fetchAll();

                            if (empty($units)): ?>
                                <p class="text-muted mb-0">No units defined yet.</p>
                            <?php else: ?>
                                <div class="accordion" id="notesAccordion<?= $subject['id'] ?>">
                                    <?php foreach ($units as $index => $unit): ?>
                                        <div class="accordion-item border-0 mb-2 rounded-3">
                                            <h2 class="accordion-header" id="headingNote<?= $unit['id'] ?>">
                                                <button class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?> fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNote<?= $unit['id'] ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="collapseNote<?= $unit['id'] ?>">
                                                    Unit <?= htmlspecialchars($unit['unit_number']) ?>: <?= htmlspecialchars($unit['title']) ?>
                                                </button>
                                            </h2>
                                            <div id="collapseNote<?= $unit['id'] ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="headingNote<?= $unit['id'] ?>" data-bs-parent="#notesAccordion<?= $subject['id'] ?>">
                                                <div class="accordion-body">
                                                    <?php
                                                    // Fetch notes for this unit
                                                    $stmt_notes = $pdo->prepare("SELECT * FROM notes WHERE unit_id = ? ORDER BY created_at DESC");
                                                    $stmt_notes->execute([$unit['id']]);
                                                    $notes = $stmt_notes->fetchAll();
                                                    
                                                    if (!empty($notes)): ?>
                                                        <ul class="list-group list-group-flush">
                                                            <?php foreach ($notes as $note): ?>
                                                                <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 border-bottom-0 border-bottom border-light">
                                                                    <span><i class="fa-solid fa-file-pdf text-danger me-2"></i><?= htmlspecialchars($note['title']) ?></span>
                                                                    <a href="admin/<?= htmlspecialchars($note['file_path']) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3" download><i class="fa-solid fa-download me-1"></i> Download</a>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    <?php else: ?>
                                                        <p class="text-muted small mb-0">No notes uploaded for this unit yet.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
