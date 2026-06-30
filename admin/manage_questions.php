<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require_once '../config.php';

$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;
if (!$quiz_id) {
    header("Location: manage_quizzes.php");
    exit;
}

// Fetch Quiz Details
$stmt = $pdo->prepare("SELECT q.*, s.name as subject_name FROM quizzes q JOIN subjects s ON q.subject_id = s.id WHERE q.id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    header("Location: manage_quizzes.php");
    exit;
}

$message = '';

// Add Question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $question = trim($_POST['question']);
    $option_a = trim($_POST['option_a']);
    $option_b = trim($_POST['option_b']);
    $option_c = trim($_POST['option_c']);
    $option_d = trim($_POST['option_d']);
    $correct_option = trim($_POST['correct_option']);
    
    if (!empty($question) && !empty($option_a) && !empty($option_b) && !empty($option_c) && !empty($option_d) && !empty($correct_option)) {
        $stmt_ins = $pdo->prepare("INSERT INTO quiz_questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt_ins->execute([$quiz_id, $question, $option_a, $option_b, $option_c, $option_d, $correct_option]);
        $message = '<div class="alert alert-success">Question added successfully!</div>';
    }
}

// Delete Question
if (isset($_GET['delete'])) {
    $q_id = (int)$_GET['delete'];
    $stmt_del = $pdo->prepare("DELETE FROM quiz_questions WHERE id = ? AND quiz_id = ?");
    $stmt_del->execute([$q_id, $quiz_id]);
    header("Location: manage_questions.php?quiz_id=" . $quiz_id);
    exit;
}

// Fetch Questions
$stmt_questions = $pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ? ORDER BY id ASC");
$stmt_questions->execute([$quiz_id]);
$questions = $stmt_questions->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions - Admin Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="light-mode">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fa-solid fa-user-shield me-2"></i>Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link text-white me-2" href="../index.php">View Site</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-danger text-white px-3 ms-2" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid pt-5 mt-4">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse shadow-sm" style="min-height: calc(100vh - 56px);">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-dark" href="index.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="manage_students.php"><i class="fa-solid fa-users me-2"></i> Manage Students</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="manage_subjects.php"><i class="fa-solid fa-book me-2"></i> Manage Subjects</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="upload_notes.php"><i class="fa-solid fa-file-pdf me-2"></i> Upload Notes</a></li>
                        <li class="nav-item"><a class="nav-link active text-primary fw-bold" href="manage_quizzes.php"><i class="fa-solid fa-brain me-2"></i> Manage Quizzes</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2 fw-bold">Questions for: <?= htmlspecialchars($quiz['title']) ?> (<?= htmlspecialchars($quiz['subject_name']) ?>)</h1>
                    <a href="manage_quizzes.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Back to Quizzes</a>
                </div>
                
                <?= $message ?>

                <div class="row g-4">
                    <!-- Add Question Form -->
                    <div class="col-md-5">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Add New MCQ Question</h5>
                            </div>
                            <div class="card-body bg-light">
                                <form method="POST" action="">
                                    <input type="hidden" name="add_question" value="1">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Question</label>
                                        <textarea name="question" class="form-control" rows="3" required></textarea>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label fw-bold">Option A</label>
                                        <input type="text" name="option_a" class="form-control" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label fw-bold">Option B</label>
                                        <input type="text" name="option_b" class="form-control" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label fw-bold">Option C</label>
                                        <input type="text" name="option_c" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Option D</label>
                                        <input type="text" name="option_d" class="form-control" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Correct Option</label>
                                        <select name="correct_option" class="form-select" required>
                                            <option value="">Select Correct Option</option>
                                            <option value="A">Option A</option>
                                            <option value="B">Option B</option>
                                            <option value="C">Option C</option>
                                            <option value="D">Option D</option>
                                        </select>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-2"></i>Add Question</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Questions List -->
                    <div class="col-md-7">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-dark text-white">
                                <h5 class="mb-0">Question Bank (<?= count($questions) ?>)</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Question</th>
                                                <th>Answer</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($questions)): ?>
                                                <tr><td colspan="4" class="text-center py-4 text-muted">No questions added yet.</td></tr>
                                            <?php else: ?>
                                                <?php foreach($questions as $index => $q): ?>
                                                    <tr>
                                                        <td><?= $index + 1 ?></td>
                                                        <td>
                                                            <strong><?= htmlspecialchars(substr($q['question'], 0, 50)) ?><?= strlen($q['question']) > 50 ? '...' : '' ?></strong><br>
                                                            <small class="text-muted">A: <?= htmlspecialchars($q['option_a']) ?> | B: <?= htmlspecialchars($q['option_b']) ?></small><br>
                                                            <small class="text-muted">C: <?= htmlspecialchars($q['option_c']) ?> | D: <?= htmlspecialchars($q['option_d']) ?></small>
                                                        </td>
                                                        <td><span class="badge bg-success">Option <?= $q['correct_option'] ?></span></td>
                                                        <td>
                                                            <a href="manage_questions.php?quiz_id=<?= $quiz_id ?>&delete=<?= $q['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this question?');">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
