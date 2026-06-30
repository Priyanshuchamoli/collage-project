<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require_once '../config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_note'])) {
    $subject_id = (int)$_POST['subject_id'];
    $unit_number = (int)$_POST['unit_number'];
    $unit_title = trim($_POST['unit_title']) ?: "Unit $unit_number";
    $note_title = trim($_POST['note_title']);
    
    // Check if unit exists
    $stmt = $pdo->prepare("SELECT id FROM units WHERE subject_id = ? AND unit_number = ?");
    $stmt->execute([$subject_id, $unit_number]);
    $unit = $stmt->fetch();
    
    if ($unit) {
        $unit_id = $unit['id'];
    } else {
        // Create unit
        $stmt_ins = $pdo->prepare("INSERT INTO units (subject_id, unit_number, title) VALUES (?, ?, ?)");
        $stmt_ins->execute([$subject_id, $unit_number, $unit_title]);
        $unit_id = $pdo->lastInsertId();
    }
    
    // Handle File Upload
    if (isset($_FILES['note_file']) && $_FILES['note_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/notes/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['note_file']['name']);
        $file_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['note_file']['tmp_name'], $file_path)) {
            $stmt_note = $pdo->prepare("INSERT INTO notes (unit_id, title, file_path) VALUES (?, ?, ?)");
            $stmt_note->execute([$unit_id, $note_title, $file_path]);
            $message = '<div class="alert alert-success">Note uploaded successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Failed to upload file.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Please select a valid PDF/Document file.</div>';
    }
}

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $stmt = $pdo->prepare("SELECT file_path FROM notes WHERE id = ?");
    $stmt->execute([$id]);
    $note = $stmt->fetch();
    
    if ($note) {
        if (file_exists($note['file_path'])) {
            unlink($note['file_path']);
        }
        $stmt_del = $pdo->prepare("DELETE FROM notes WHERE id = ?");
        $stmt_del->execute([$id]);
    }
    header("Location: upload_notes.php");
    exit;
}

$subjects = $pdo->query("SELECT id, name FROM subjects ORDER BY name")->fetchAll();

$stmt_notes = $pdo->query("
    SELECT n.id, n.title, n.file_path, n.created_at, u.unit_number, s.name as subject_name
    FROM notes n
    JOIN units u ON n.unit_id = u.id
    JOIN subjects s ON u.subject_id = s.id
    ORDER BY n.created_at DESC
");
$notes_list = $stmt_notes->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Notes - Admin Panel</title>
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
                        <li class="nav-item"><a class="nav-link active text-primary fw-bold" href="upload_notes.php"><i class="fa-solid fa-file-pdf me-2"></i> Upload Notes</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="manage_quizzes.php"><i class="fa-solid fa-brain me-2"></i> Manage Quizzes</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2 fw-bold">Upload Notes</h1>
                </div>
                
                <?= $message ?>

                <div class="row g-4">
                    <!-- Upload Form -->
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Upload New Note</h5>
                            </div>
                            <div class="card-body bg-light">
                                <form method="POST" action="" enctype="multipart/form-data">
                                    <input type="hidden" name="upload_note" value="1">
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Subject</label>
                                        <select name="subject_id" class="form-select" required>
                                            <option value="">Select Subject</option>
                                            <?php foreach($subjects as $s): ?>
                                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Unit No.</label>
                                            <input type="number" name="unit_number" class="form-control" required min="1">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Unit Title</label>
                                            <input type="text" name="unit_title" class="form-control" placeholder="Optional">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Note Title</label>
                                        <input type="text" name="note_title" class="form-control" required placeholder="e.g. Introduction">
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Select File (PDF)</label>
                                        <input type="file" name="note_file" class="form-control" required accept=".pdf,.doc,.docx">
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary fw-bold"><i class="fa-solid fa-upload me-2"></i>Upload File</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Uploaded Notes List -->
                    <div class="col-md-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Subject</th>
                                                <th>Unit</th>
                                                <th>Note Title</th>
                                                <th>File</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($notes_list)): ?>
                                                <tr><td colspan="5" class="text-center py-4 text-muted">No notes uploaded yet.</td></tr>
                                            <?php else: ?>
                                                <?php foreach($notes_list as $n): ?>
                                                    <tr>
                                                        <td><span class="fw-semibold text-primary"><?= htmlspecialchars($n['subject_name']) ?></span></td>
                                                        <td>Unit <?= htmlspecialchars($n['unit_number']) ?></td>
                                                        <td><?= htmlspecialchars($n['title']) ?></td>
                                                        <td><a href="<?= htmlspecialchars($n['file_path']) ?>" target="_blank" class="text-danger"><i class="fa-solid fa-file-pdf fa-lg"></i></a></td>
                                                        <td>
                                                            <a href="upload_notes.php?delete=<?= $n['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this note?');">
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
