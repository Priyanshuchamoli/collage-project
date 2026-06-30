<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require_once '../config.php';

// Handle adding subject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_subject'])) {
    $name = trim($_POST['name']);
    $branch_id = (int)$_POST['branch_id'];
    $semester_id = (int)$_POST['semester_id'];
    
    if (!empty($name) && $branch_id && $semester_id) {
        $stmt = $pdo->prepare("INSERT INTO subjects (name, branch_id, semester_id) VALUES (?, ?, ?)");
        $stmt->execute([$name, $branch_id, $semester_id]);
        header("Location: manage_subjects.php?success=1");
        exit;
    }
}

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_subjects.php");
    exit;
}

// Fetch branches and semesters for the form
$branches = $pdo->query("SELECT * FROM branches")->fetchAll();
$semesters = $pdo->query("SELECT * FROM semesters")->fetchAll();

// Fetch all subjects
$stmt = $pdo->query("
    SELECT sub.id, sub.name, b.name as branch_name, s.sem_name
    FROM subjects sub
    JOIN branches b ON sub.branch_id = b.id
    JOIN semesters s ON sub.semester_id = s.id
    ORDER BY b.id, s.id, sub.name
");
$subjects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Subjects - Admin Panel</title>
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
                    <li class="nav-item">
                        <a class="nav-link text-white me-2" href="../index.php">View Site</a>
                    </li>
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
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="index.php">
                                <i class="fa-solid fa-gauge me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="manage_students.php">
                                <i class="fa-solid fa-users me-2"></i> Manage Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-primary fw-bold" href="manage_subjects.php">
                                <i class="fa-solid fa-book me-2"></i> Manage Subjects
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="upload_notes.php">
                                <i class="fa-solid fa-file-pdf me-2"></i> Upload Notes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="manage_quizzes.php">
                                <i class="fa-solid fa-brain me-2"></i> Manage Quizzes
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2 fw-bold">Manage Subjects</h1>
                </div>
                
                <?php if(isset($_GET['success'])): ?>
                    <div class="alert alert-success">Subject added successfully!</div>
                <?php endif; ?>

                <div class="row g-4">
                    <!-- Add Subject Form -->
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Add New Subject</h5>
                            </div>
                            <div class="card-body bg-light">
                                <form method="POST" action="">
                                    <input type="hidden" name="add_subject" value="1">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Subject Name</label>
                                        <input type="text" name="name" class="form-control" required placeholder="e.g. Data Structures">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Branch</label>
                                        <select name="branch_id" class="form-select" required>
                                            <option value="">Select Branch</option>
                                            <?php foreach($branches as $b): ?>
                                                <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Semester</label>
                                        <select name="semester_id" class="form-select" required>
                                            <option value="">Select Semester</option>
                                            <?php foreach($semesters as $s): ?>
                                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['sem_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-2"></i>Add Subject</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Subjects List -->
                    <div class="col-md-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>ID</th>
                                                <th>Subject Name</th>
                                                <th>Branch</th>
                                                <th>Semester</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($subjects)): ?>
                                                <tr><td colspan="5" class="text-center py-4 text-muted">No subjects added yet.</td></tr>
                                            <?php else: ?>
                                                <?php foreach($subjects as $sub): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($sub['id']) ?></td>
                                                        <td class="fw-semibold text-primary"><?= htmlspecialchars($sub['name']) ?></td>
                                                        <td><?= htmlspecialchars($sub['branch_name']) ?></td>
                                                        <td><?= htmlspecialchars($sub['sem_name']) ?></td>
                                                        <td>
                                                            <a href="manage_subjects.php?delete=<?= $sub['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this subject?');">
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
