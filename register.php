<?php
require_once 'config.php';
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $branch_id = $_POST['branch_id'];
    $year_id = $_POST['year_id'];
    $semester_id = $_POST['semester_id'];

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->rowCount() > 0) {
        $error = "Email is already registered.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, branch_id, year_id, semester_id) VALUES (:name, :email, :pass, :branch, :year, :sem)");
        if ($stmt->execute([
            'name' => $full_name, 'email' => $email, 'pass' => $password,
            'branch' => $branch_id, 'year' => $year_id, 'sem' => $semester_id
        ])) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Registration failed. Try again.";
        }
    }
}

// Fetch branches, years, semesters for the dropdowns
$branches = $pdo->query("SELECT * FROM branches")->fetchAll();
$years = $pdo->query("SELECT * FROM years")->fetchAll();
$semesters = $pdo->query("SELECT * FROM semesters")->fetchAll();

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4 mt-3">
                <h3 class="text-center mb-4 fw-bold">Create an Account</h3>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select" required>
                                <option value="">Select Branch</option>
                                <?php foreach($branches as $b): ?>
                                    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Year</label>
                            <select name="year_id" class="form-select" required>
                                <option value="">Select Year</option>
                                <?php foreach($years as $y): ?>
                                    <option value="<?= $y['id'] ?>"><?= htmlspecialchars($y['year_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Semester</label>
                            <select name="semester_id" class="form-select" required>
                                <option value="">Select Sem</option>
                                <?php foreach($semesters as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['sem_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-warning btn-lg fw-bold">Sign Up</button>
                    </div>
                </form>
                <div class="text-center mt-3">
                    <span class="small">Already have an account? <a href="login.php" class="text-decoration-none">Login here</a></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
