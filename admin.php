<?php
require_once 'config.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM feedbacks WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin.php');
    exit;
}

// 1. Basic Stats
$total_count = $pdo->query("SELECT COUNT(*) FROM feedbacks")->fetchColumn();
$avg_nps = round($pdo->query("SELECT AVG(recommendation_score) FROM feedbacks")->fetchColumn(), 1);

// 2. Visit Source Stats
$source_stats = $pdo->query("SELECT visit_source, COUNT(*) as count FROM feedbacks GROUP BY visit_source ORDER BY count DESC")->fetchAll();

// 3. Impression Stats
$impression_stats = $pdo->query("SELECT first_impression, COUNT(*) as count FROM feedbacks GROUP BY first_impression ORDER BY count DESC")->fetchAll();

// 4. Recommendation Score Range (NPS)
$nps_stats = $pdo->query("
    SELECT 
        CASE 
            WHEN recommendation_score >= 9 THEN 'Promoters (9-10)'
            WHEN recommendation_score >= 7 THEN 'Passives (7-8)'
            ELSE 'Detractors (0-6)'
        END as segment,
        COUNT(*) as count 
    FROM feedbacks 
    GROUP BY segment
")->fetchAll();

// 5. Daily Trend (Last 14 days)
$trend_stats = $pdo->query("
    SELECT DATE(created_at) as date, COUNT(*) as count 
    FROM feedbacks 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
")->fetchAll();

// Fetch all feedbacks for table
$feedbacks = $pdo->query("SELECT * FROM feedbacks ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관리자 도구 | POLL Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .container { max-width: 1400px; padding-bottom: 5rem; }
        
        /* Stats Dashboard Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .chart-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
        }
        
        .chart-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
            border: 1px solid var(--card-border);
            padding: 2rem;
            border-radius: 24px;
            text-align: center;
        }
        
        .stat-value {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(to right, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0.5rem 0;
        }
        
        /* Table Enhancements */
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 3rem 0 1.5rem;
        }

        .feedback-table-container {
            overflow-x: auto;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 20px;
            border: 1px solid var(--card-border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 1.25rem 1rem; border-bottom: 1px solid var(--card-border); color: var(--text-muted); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; }
        td { padding: 1.25rem 1rem; border-bottom: 1px solid var(--card-border); font-size: 0.9rem; color: var(--text-main); vertical-align: top; }
        tr:hover td { background: rgba(255, 255, 255, 0.02); }
        
        .score-badge { padding: 0.35rem 0.85rem; border-radius: 12px; font-weight: 800; font-size: 0.85rem; }
        .score-high { border: 1px solid #10b981; color: #10b981; background: rgba(16, 185, 129, 0.1); }
        .score-mid { border: 1px solid #f59e0b; color: #f59e0b; background: rgba(245, 158, 11, 0.1); }
        .score-low { border: 1px solid #ef4444; color: #ef4444; background: rgba(239, 68, 68, 0.1); }
        
        .info-tag { background: rgba(255, 255, 255, 0.05); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.1); padding: 3px 10px; border-radius: 8px; font-size: 0.75rem; display: inline-block; margin: 0 4px 4px 0; }
        
        @media (max-width: 1024px) {
            .dashboard-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .dashboard-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <h1>설문 관리 마스터</h1>
                    <p class="subtitle">실시간 데이터 분석 및 방문자 인사이트 대시보드</p>
                </div>
                <a href="index.php" style="color:var(--primary-color); text-decoration:none; font-weight:600;">← 설문 페이지로 가기</a>
            </div>
        </header>

        <!-- Key Metrics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">총 응답 수</div>
                <div class="stat-value"><?= $total_count ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">평균 추천 지수(NPS)</div>
                <div class="stat-value"><?= $avg_nps ?></div>
            </div>
        </div>

        <!-- Dynamic Charts -->
        <div class="dashboard-grid">
            <!-- 1. Trend Chart -->
            <div class="chart-card" style="grid-column: span 2;">
                <div class="chart-title">📈 방문 피드백 트렌드 (최근 14일)</div>
                <div class="chart-container" style="height: 300px;">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <!-- 2. Sources Pie -->
            <div class="chart-card">
                <div class="chart-title">🔍 유입 경로 분포</div>
                <div class="chart-container">
                    <canvas id="sourceChart"></canvas>
                </div>
            </div>

            <!-- 3. Impressions Radar/Bar -->
            <div class="chart-card">
                <div class="chart-title">✨ 서비스 첫인상</div>
                <div class="chart-container">
                    <canvas id="impressionChart"></canvas>
                </div>
            </div>

            <!-- 4. NPS Segment -->
            <div class="chart-card">
                <div class="chart-title">🤝 추천 의향 세그먼트</div>
                <div class="chart-container">
                    <canvas id="npsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Feedback Details Table -->
        <div class="table-header">
            <h3>상세 피드백 리스트</h3>
            <span style="color: var(--text-muted); font-size: 0.9rem;">최신순 정렬</span>
        </div>
        
        <div class="feedback-table-container">
            <table>
                <thead>
                    <tr>
                        <th>작성일</th>
                        <th>유입/목적</th>
                        <th>사용자 피드백</th>
                        <th>평가 지표</th>
                        <th>관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($feedbacks)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 5rem;">데이터가 없습니다.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($feedbacks as $row): ?>
                        <tr>
                            <td style="white-space:nowrap;"><?= date('m/d H:i', strtotime($row['created_at'])) ?></td>
                            <td>
                                <div style="font-weight:600; margin-bottom:0.5rem;"><?= htmlspecialchars($row['visit_source']) ?></div>
                                <?php 
                                $interests = explode(', ', $row['interests']);
                                foreach($interests as $i) if($i) echo "<span class='info-tag'>$i</span>";
                                ?>
                            </td>
                            <td>
                                <div style="margin-bottom:0.75rem; line-height:1.5;">
                                    <?= htmlspecialchars($row['useful_content'] ?: '(내용 없음)') ?>
                                </div>
                                <?php 
                                $feats = explode(', ', $row['desired_features']);
                                foreach($feats as $f) if($f) echo "<span class='info-tag' style='color:var(--primary-color)'>+$f</span>";
                                ?>
                            </td>
                            <td>
                                <div style="margin-bottom: 0.5rem; display:flex; align-items:center; gap:0.5rem;">
                                    🎨 <span style="font-size:0.8rem;"><?= htmlspecialchars($row['first_impression']) ?></span>
                                </div>
                                <div style="margin-bottom: 0.75rem; display:flex; align-items:center; gap:0.5rem;">
                                    🧭 <span style="font-size:0.8rem;"><?= htmlspecialchars($row['ease_of_use']) ?></span>
                                </div>
                                <?php 
                                $score = $row['recommendation_score'];
                                $class = $score >= 9 ? 'score-high' : ($score >= 7 ? 'score-mid' : 'score-low');
                                ?>
                                <span class="score-badge <?= $class ?>">Score: <?= $score ?></span>
                            </td>
                            <td>
                                <a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('진짜 삭제할까요?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';

        // 1. Trend Chart
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($trend_stats, 'date')) ?>,
                datasets: [{
                    label: '피드백 수',
                    data: <?= json_encode(array_column($trend_stats, 'count')) ?>,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#818cf8',
                    pointBorderColor: '#fff',
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // 2. Source Chart
        new Chart(document.getElementById('sourceChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($source_stats, 'visit_source')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($source_stats, 'count')) ?>,
                    backgroundColor: ['#6366f1', '#8b5cf6', '#a855f7', '#d946ef', '#ec4899', '#f43f5e'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
                },
                cutout: '70%'
            }
        });

        // 3. Impression Chart
        new Chart(document.getElementById('impressionChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($impression_stats, 'first_impression')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($impression_stats, 'count')) ?>,
                    backgroundColor: 'rgba(129, 140, 248, 0.6)',
                    borderColor: '#818cf8',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // 4. NPS Chart
        new Chart(document.getElementById('npsChart'), {
            type: 'pie',
            data: {
                labels: <?= json_encode(array_column($nps_stats, 'segment')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($nps_stats, 'count')) ?>,
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
                }
            }
        });
    </script>
</body>
</html>
