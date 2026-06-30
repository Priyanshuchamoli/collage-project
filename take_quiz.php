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
$quiz_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$quiz_id) {
    header("Location: quizzes.php");
    exit;
}

// Fetch quiz details
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    header("Location: quizzes.php");
    exit;
}

// Fetch questions
$stmt_questions = $pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
$stmt_questions->execute([$quiz_id]);
$questions = $stmt_questions->fetchAll();

$is_submitted = false;
$score = 0;
$total = count($questions);
$user_answers = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $is_submitted = true;
    
    foreach ($questions as $q) {
        $ans = isset($_POST['q_' . $q['id']]) ? $_POST['q_' . $q['id']] : null;
        $user_answers[$q['id']] = $ans;
        if ($ans === $q['correct_option']) {
            $score++;
        }
    }
    
    // Save result
    $stmt_save = $pdo->prepare("INSERT INTO quiz_results (user_id, quiz_id, score, total) VALUES (?, ?, ?, ?)");
    $stmt_save->execute([$user_id, $quiz_id, $score, $total]);
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Quiz: <?= htmlspecialchars($quiz['title']) ?></h2>
        <a href="quizzes.php" class="btn btn-outline-primary"><i class="fa-solid fa-arrow-left me-2"></i>Back to Quizzes</a>
    </div>

    <?php if (empty($questions)): ?>
        <div class="alert alert-warning">This quiz currently has no questions.</div>
    <?php else: ?>
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <?php if ($is_submitted): ?>
                    <div class="text-center mb-5">
                        <h3 class="fw-bold text-<?= $score > ($total/2) ? 'success' : 'danger' ?>">
                            Your Score: <?= $score ?> / <?= $total ?>
                        </h3>
                        <p class="text-muted">Review your answers below.</p>
                        <a href="quizzes.php" class="btn btn-primary mt-2 px-4 rounded-pill">Done</a>
                    </div>
                <?php else: ?>
                    <form method="POST" action="">
                <?php endif; ?>

                <?php foreach ($questions as $index => $q): ?>
                    <div class="mb-4 p-4 rounded-3 border <?= $is_submitted ? ($user_answers[$q['id']] === $q['correct_option'] ? 'border-success bg-success-subtle' : 'border-danger bg-danger-subtle') : 'bg-light border-0' ?>">
                        <h5 class="fw-bold mb-3">Q<?= $index + 1 ?>. <?= nl2br(htmlspecialchars($q['question'])) ?></h5>
                        
                        <?php 
                        $options = [
                            'A' => $q['option_a'],
                            'B' => $q['option_b'],
                            'C' => $q['option_c'],
                            'D' => $q['option_d']
                        ];
                        foreach ($options as $opt_key => $opt_val): 
                            $is_selected = $is_submitted && isset($user_answers[$q['id']]) && $user_answers[$q['id']] === $opt_key;
                            $is_correct = $is_submitted && $q['correct_option'] === $opt_key;
                            
                            $label_class = "";
                            if ($is_submitted) {
                                if ($is_correct) $label_class = "text-success fw-bold";
                                elseif ($is_selected && !$is_correct) $label_class = "text-danger fw-bold text-decoration-line-through";
                            }
                        ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="q_<?= $q['id'] ?>" id="q_<?= $q['id'] ?>_<?= $opt_key ?>" value="<?= $opt_key ?>" <?= $is_selected ? 'checked' : '' ?> <?= $is_submitted ? 'disabled' : '' ?> required>
                                <label class="form-check-label <?= $label_class ?>" for="q_<?= $q['id'] ?>_<?= $opt_key ?>">
                                    <?= htmlspecialchars($opt_val) ?>
                                    <?php if($is_submitted && $is_correct): ?> <i class="fa-solid fa-check-circle text-success ms-2"></i> <?php endif; ?>
                                    <?php if($is_submitted && $is_selected && !$is_correct): ?> <i class="fa-solid fa-times-circle text-danger ms-2"></i> <?php endif; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
                
                <?php if (!$is_submitted): ?>
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-warning btn-lg fw-bold rounded-pill px-5 shadow">Submit Quiz</button>
                    </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
