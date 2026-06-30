<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require_once '../config.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
    $stmt->execute([$id]);
    header("Location: manage_students.php");
    exit;
}

// Fetch all students
$stmt = $pdo->query("
    SELECT u.id, u.full_name, u.email, b.name as branch_name, y.year_name, s.sem_name, u.created_at
    FROM users u 
    LEFT JOIN branches b ON u.branch_id = b.id 
    LEFT JOIN years y ON u.year_id = y.id
    LEFT JOIN semesters s ON u.semester_id = s.id
    WHERE u.role = 'student'
    ORDER BY u.created_at DESC
");
$students = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Admin Panel</title>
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
                            <a class="nav-link active text-primary fw-bold" href="manage_students.php">
                                <i class="fa-solid fa-users me-2"></i> Manage Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="manage_subjects.php">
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
                    <h1 class="h2 fw-bold">Manage Students</h1>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Branch</th>
                                        <th>Year/Sem</th>
                                        <th>Registered On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($students)): ?>
                                        <tr><td colspan="7" class="text-center py-4 text-muted">No students registered yet.</td></tr>
                                    <?php else: ?>
                                        <?php foreach($students as $student): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($student['id']) ?></td>
                                                <td><span class="fw-semibold text-primary"><?= htmlspecialchars($student['full_name']) ?></span></td>
                                                <td><?= htmlspecialchars($student['email']) ?></td>
                                                <td><?= htmlspecialchars($student['branch_name'] ?? 'N/A') ?></td>
                                                <td><?= htmlspecialchars($student['year_name'] ?? 'N/A') ?> / <?= htmlspecialchars($student['sem_name'] ?? 'N/A') ?></td>
                                                <td><?= date('M d, Y', strtotime($student['created_at'])) ?></td>
                                                <td>
                                                    <a href="manage_students.php?delete=<?= $student['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this student?');">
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
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
