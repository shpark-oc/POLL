<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visit_source = $_POST['visit_source'] ?? '';
    $visit_source_other = $_POST['visit_source_other'] ?? '';
    
    $interests = isset($_POST['interests']) ? implode(', ', $_POST['interests']) : '';
    
    $first_impression = $_POST['first_impression'] ?? '';
    $ease_of_use = $_POST['ease_of_use'] ?? '';
    $useful_content = $_POST['useful_content'] ?? '';
    
    $desired_features = isset($_POST['desired_features']) ? implode(', ', $_POST['desired_features']) : '';
    $desired_features_other = $_POST['desired_features_other'] ?? '';
    
    $recommendation_score = $_POST['recommendation_score'] ?? null;

    try {
        $sql = "INSERT INTO feedbacks (visit_source, visit_source_other, interests, first_impression, ease_of_use, useful_content, desired_features, desired_features_other, recommendation_score) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $visit_source, 
            $visit_source_other, 
            $interests, 
            $first_impression, 
            $ease_of_use, 
            $useful_content, 
            $desired_features, 
            $desired_features_other, 
            $recommendation_score
        ]);
        
        $success = true;
    } catch (Exception $e) {
        $success = false;
        $error = $e->getMessage();
    }
} else {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>제출 완료 | 피드백</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        .success-card {
            text-align: center;
            padding: 4rem 2rem;
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            background: rgba(16, 185, 129, 0.1);
            border: 2px solid var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            color: var(--accent);
            font-size: 2.5rem;
        }
        .back-link {
            display: inline-block;
            margin-top: 2rem;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-card">
            <?php if ($success): ?>
                <div class="icon-circle">✓</div>
                <h1>감사합니다!</h1>
                <p class="subtitle">보내주신 소중한 피드백이 안전하게 전달되었습니다.<br>사이트 개선에 큰 힘이 됩니다.</p>
                <a href="index.php" class="back-link">← 처음으로 돌아가기</a>
            <?php else: ?>
                <div class="icon-circle" style="border-color: #ef4444; color: #ef4444; background: rgba(239, 68, 68, 0.1);">!</div>
                <h1>오류 발생</h1>
                <p class="subtitle">죄송합니다. 피드백을 저장하는 중 문제가 발생했습니다.<br><?= htmlspecialchars($error) ?></p>
                <a href="index.php" class="back-link">← 다시 시도하기</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
