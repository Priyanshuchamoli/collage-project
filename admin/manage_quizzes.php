<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require_once '../config.php';

$message = '';

// Add Quiz
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_quiz'])) {
    $subject_id = (int)$_POST['subject_id'];
    $title = trim($_POST['title']);
    
    if ($subject_id && !empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO quizzes (subject_id, title) VALUES (?, ?)");
        $stmt->execute([$subject_id, $title]);
        $message = '<div class="alert alert-success">Quiz added successfully! Now you can add questions.</div>';
    }
}

// Delete Quiz
if (isset($_GET['delete_quiz'])) {
    $id = (int)$_GET['delete_quiz'];
    $pdo->prepare("DELETE FROM quiz_questions WHERE quiz_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM quiz_results WHERE quiz_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM quizzes WHERE id = ?")->execute([$id]);
    header("Location: manage_quizzes.php");
    exit;
}

// Fetch subjects
$subjects = $pdo->query("SELECT id, name FROM subjects ORDER BY name")->fetchAll();

// Fetch Quizzes
$stmt_quizzes = $pdo->query("
    SELECT q.id, q.title, s.name as subject_name, (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) as q_count
    FROM quizzes q
    JOIN subjects s ON q.subject_id = s.id
    ORDER BY q.id DESC
");
$quizzes = $stmt_quizzes->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Quizzes - Admin Panel</title>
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
                    <h1 class="h2 fw-bold">Manage Quizzes</h1>
                </div>
                
                <?= $message ?>

                <div class="row g-4">
                    <!-- Create Quiz Form -->
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Create New Quiz</h5>
                            </div>
                            <div class="card-body bg-light">
                                <form method="POST" action="">
                                    <input type="hidden" name="add_quiz" value="1">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Subject</label>
                                        <select name="subject_id" class="form-select" required>
                                            <option value="">Select Subject</option>
                                            <?php foreach($subjects as $s): ?>
                                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Quiz Title</label>
                                        <input type="text" name="title" class="form-control" required placeholder="e.g. Unit 1 Quiz">
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-2"></i>Create Quiz</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quizzes List -->
                    <div class="col-md-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Title</th>
                                                <th>Subject</th>
                                                <th>Questions</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($quizzes)): ?>
                                                <tr><td colspan="4" class="text-center py-4 text-muted">No quizzes created yet.</td></tr>
                                            <?php else: ?>
                                                <?php foreach($quizzes as $q): ?>
                                                    <tr>
                                                        <td><span class="fw-semibold text-primary"><?= htmlspecialchars($q['title']) ?></span></td>
                                                        <td><?= htmlspecialchars($q['subject_name']) ?></td>
                                                        <td><span class="badge bg-secondary rounded-pill"><?= $q['q_count'] ?></span></td>
                                                        <td>
                                                            <a href="manage_questions.php?quiz_id=<?= $q['id'] ?>" class="btn btn-sm btn-primary me-2">
                                                                <i class="fa-solid fa-list-check"></i> Manage Questions
                                                            </a>
                                                            <a href="manage_quizzes.php?delete_quiz=<?= $q['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this quiz and all its questions?');">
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
