<?php
require_once 'config.php';

// Simple authentication (in a real app, use a login system)
// For now, we'll keep it accessible or add a simple check if requested.

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM feedbacks WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin.php');
    exit;
}

// Fetch stats
$total_stmt = $pdo->query("SELECT COUNT(*) FROM feedbacks");
$total_count = $total_stmt->fetchColumn();

$avg_nps_stmt = $pdo->query("SELECT AVG(recommendation_score) FROM feedbacks");
$avg_nps = round($avg_nps_stmt->fetchColumn(), 1);

// Fetch all feedbacks
$feedbacks_stmt = $pdo->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
$feedbacks = $feedbacks_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관리자 도구 | POLL</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        .container { max-width: 1200px; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--card-border);
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
        }
        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin: 0.5rem 0;
        }
        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .feedback-table-container {
            overflow-x: auto;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 16px;
            border: 1px solid var(--card-border);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        th {
            padding: 1rem;
            border-bottom: 1px solid var(--card-border);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.85rem;
        }
        td {
            padding: 1rem;
            border-bottom: 1px solid var(--card-border);
            font-size: 0.9rem;
            color: var(--text-main);
            vertical-align: top;
        }
        tr:last-child td { border-bottom: none; }
        .score-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 99px;
            font-weight: 700;
            font-size: 0.8rem;
        }
        .score-high { background: rgba(16, 185, 129, 0.2); color: #10b981; }
        .score-mid { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
        .score-low { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        
        .delete-btn {
            color: #ef4444;
            text-decoration: none;
            font-size: 0.8rem;
            opacity: 0.6;
            transition: opacity 0.2s;
        }
        .delete-btn:hover { opacity: 1; }
        
        .info-tag {
            background: rgba(99, 102, 241, 0.1);
            color: #818cf8;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            display: inline-block;
            margin-right: 4px;
            margin-bottom: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>설문 관리 시스템</h1>
            <p class="subtitle">방문자 피드백 현황 및 관리 대시보드</p>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">전체 피드백</div>
                <div class="stat-value"><?= $total_count ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">평균 추천 점수</div>
                <div class="stat-value"><?= $avg_nps ?></div>
            </div>
        </div>

        <div class="feedback-table-container">
            <table>
                <thead>
                    <tr>
                        <th>작성일</th>
                        <th>방문 경로</th>
                        <th>관심 분야</th>
                        <th>첫인상/편의성</th>
                        <th>유용 콘텐츠 & 추가기능</th>
                        <th>NPS</th>
                        <th>관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($feedbacks)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">아직 수집된 피드백이 없습니다.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($feedbacks as $row): ?>
                        <tr>
                            <td><?= date('Y-m-d H:i', strtotime($row['created_at'])) ?></td>
                            <td>
                                <?= htmlspecialchars($row['visit_source']) ?>
                                <?php if ($row['visit_source_other']): ?>
                                    <div style="font-size: 0.8rem; color: var(--text-muted); mt-1">(<?= htmlspecialchars($row['visit_source_other']) ?>)</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                $interests = explode(', ', $row['interests']);
                                foreach($interests as $i) if($i) echo "<span class='info-tag'>$i</span>";
                                ?>
                            </td>
                            <td>
                                <div style="margin-bottom: 4px;">🎨 <?= htmlspecialchars($row['first_impression']) ?></div>
                                <div>🧭 <?= htmlspecialchars($row['ease_of_use']) ?></div>
                            </td>
                            <td>
                                <div style="font-style: italic; color: var(--text-muted); margin-bottom: 0.5rem; max-width: 250px;">
                                    "<?= htmlspecialchars($row['useful_content'] ?: 'N/A') ?>"
                                </div>
                                <?php 
                                $feats = explode(', ', $row['desired_features']);
                                foreach($feats as $f) if($f) echo "<span class='info-tag'>$f</span>";
                                if($row['desired_features_other']) echo "<span class='info-tag'>기타: " . htmlspecialchars($row['desired_features_other']) . "</span>";
                                ?>
                            </td>
                            <td>
                                <?php 
                                $score = $row['recommendation_score'];
                                $class = $score >= 9 ? 'score-high' : ($score >= 7 ? 'score-mid' : 'score-low');
                                ?>
                                <span class="score-badge <?= $class ?>"><?= $score ?></span>
                            </td>
                            <td>
                                <a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('정말 삭제하시겠습니까?')">삭제</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
