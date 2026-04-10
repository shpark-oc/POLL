<?php
// index.php
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>홈페이지 방문 피드백</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1>홈페이지 방문 피드백</h1>
            <p class="subtitle">소중한 시간 내어 피드백 주셔서 감사합니다.<br>여러분의 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>
        </header>

        <form action="submit.php" method="POST" id="surveyForm">
            <!-- 1. 방문 경로 -->
            <div class="question-block">
                <label class="question-title">1. 어떤 경로로 이 사이트를 방문하셨나요?</label>
                <div class="options-grid">
                    <label class="option-card">
                        <input type="radio" name="visit_source" value="검색 엔진" required> 검색 엔진 (Google, Naver 등)
                    </label>
                    <label class="option-card">
                        <input type="radio" name="visit_source" value="SNS"> SNS (Instagram, Facebook 등)
                    </label>
                    <label class="option-card">
                        <input type="radio" name="visit_source" value="지인 추천"> 지인 추천
                    </label>
                    <label class="option-card">
                        <input type="radio" name="visit_source" value="포트폴리오"> 포트폴리오/작품 링크
                    </label>
                    <label class="option-card">
                        <input type="radio" name="visit_source" value="우연히 발견"> 우연히 발견
                    </label>
                    <label class="option-card">
                        <input type="radio" name="visit_source" value="기타" id="source_other_radio"> 기타
                    </label>
                </div>
                <input type="text" name="visit_source_other" class="other-input" placeholder="기타 내용을 입력해주세요" id="source_other_input" style="display:none;">
            </div>

            <!-- 2. 방문 목적 -->
            <div class="question-block">
                <label class="question-title">2. 어떤 정보를 찾으러 오셨나요? (중복 선택 가능)</label>
                <div class="options-grid">
                    <label class="option-card">
                        <input type="checkbox" name="interests[]" value="바이브 코딩 학습 자료"> 바이브 코딩 학습 자료
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="interests[]" value="디자인/일러스트 작품"> 디자인/일러스트 작품
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="interests[]" value="강의/워크샵 정보"> 강의/워크샵 정보
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="interests[]" value="교수/전문가 프로필"> 교수/전문가 프로필
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="interests[]" value="프로젝트 협업 문의"> 프로젝트 협업 문의
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="interests[]" value="그냥 둘러보기"> 그냥 둘러보기
                    </label>
                </div>
            </div>

            <!-- 3. 첫인상 -->
            <div class="question-block">
                <label class="question-title">3. 사이트의 첫인상은 어떠셨나요?</label>
                <div class="options-grid">
                    <label class="option-card">
                        <input type="radio" name="first_impression" value="매우 인상적" required> 😍 매우 인상적이고 독창적
                    </label>
                    <label class="option-card">
                        <input type="radio" name="first_impression" value="깔끔함"> 😊 깔끔하고 전문적
                    </label>
                    <label class="option-card">
                        <input type="radio" name="first_impression" value="무난함"> 😐 평범하지만 무난함
                    </label>
                    <label class="option-card">
                        <input type="radio" name="first_impression" value="혼란스러움"> 😕 약간 혼란스러움
                    </label>
                    <label class="option-card">
                        <input type="radio" name="first_impression" value="개선 필요"> 😞 개선이 많이 필요함
                    </label>
                </div>
            </div>

            <!-- 4. 접근성 -->
            <div class="question-block">
                <label class="question-title">4. 원하는 정보를 찾기 쉬웠나요?</label>
                <div class="options-grid">
                    <label class="option-card">
                        <input type="radio" name="ease_of_use" value="매우 쉬움" required> 매우 쉬웠다 (직관적)
                    </label>
                    <label class="option-card">
                        <input type="radio" name="ease_of_use" value="쉬움"> 쉬웠다 (조금 탐색 필요)
                    </label>
                    <label class="option-card">
                        <input type="radio" name="ease_of_use" value="보통"> 보통이다
                    </label>
                    <label class="option-card">
                        <input type="radio" name="ease_of_use" value="어려움"> 어려웠다 (구조 파악 힘듦)
                    </label>
                    <label class="option-card">
                        <input type="radio" name="ease_of_use" value="찾지 못함"> 찾지 못했다
                    </label>
                </div>
            </div>

            <!-- 5. 유용한 콘텐츠 -->
            <div class="question-block">
                <label class="question-title">5. 가장 인상 깊었거나 유용했던 콘텐츠는?</label>
                <p style="color: var(--text-muted); margin-bottom: 1rem; font-size: 0.9rem;">
                    예: 바이브 코딩 튜토리얼, 프로젝트 갤러리, 블로그 글 제목 등 구체적으로 적어주세요.
                </p>
                <textarea name="useful_content" placeholder="답변을 입력해주세요..."></textarea>
            </div>

            <!-- 6. 추가 기능 -->
            <div class="question-block">
                <label class="question-title">6. 이 사이트에 추가되었으면 하는 기능이나 콘텐츠는?</label>
                <div class="options-grid">
                    <label class="option-card">
                        <input type="checkbox" name="desired_features[]" value="온라인 코딩 에디터"> 온라인 코딩 에디터
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="desired_features[]" value="강의 신청 시스템"> 강의 일정/신청 시스템
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="desired_features[]" value="커뮤니티"> 커뮤니티/댓글 기능
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="desired_features[]" value="다운로드/공유"> 작품 다운로드/공유 기능
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="desired_features[]" value="뉴스레터"> 뉴스레터 구독
                    </label>
                    <label class="option-card">
                        <input type="checkbox" name="desired_features[]" value="기타" id="feature_other_radio"> 기타
                    </label>
                </div>
                <input type="text" name="desired_features_other" class="other-input" placeholder="기타 내용을 입력해주세요" id="feature_other_input" style="display:none;">
            </div>

            <!-- 7. 추천 의향 -->
            <div class="question-block">
                <label class="question-title">7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요?</label>
                <div class="nps-container">
                    <?php for($i=0; $i<=10; $i++): ?>
                        <div class="nps-score" onclick="setNps(<?= $i ?>)" id="nps-<?= $i ?>"><?= $i ?></div>
                    <?php endfor; ?>
                </div>
                <div class="nps-labels">
                    <span>절대 아니다</span>
                    <span>보통</span>
                    <span>적극 추천</span>
                </div>
                <input type="hidden" name="recommendation_score" id="recommendation_score" required>
            </div>

            <button type="submit" class="submit-btn">피드백 제출하기</button>
        </form>

        <footer>
            <p>🙏 소중한 피드백은 사이트 개선에 직접 반영됩니다.</p>
            <p style="margin-top: 0.5rem;">문의: <a href="mailto:jvisualschool@gmail.com">jvisualschool@gmail.com</a> | <a href="https://jvibeschool.net/" target="_blank">jvibeschool.net</a></p>
        </footer>
    </div>

    <script>
        // NPS logic
        function setNps(score) {
            document.querySelectorAll('.nps-score').forEach(el => el.classList.remove('active'));
            document.getElementById('nps-' + score).classList.add('active');
            document.getElementById('recommendation_score').value = score;
        }

        // Show/hide "Other" inputs
        document.querySelectorAll('input[name="visit_source"]').forEach(input => {
            input.addEventListener('change', (e) => {
                document.getElementById('source_other_input').style.display = (e.target.value === '기타') ? 'block' : 'none';
            });
        });

        document.querySelectorAll('input[name="desired_features[]"]').forEach(input => {
            input.addEventListener('change', (e) => {
                const isOtherChecked = Array.from(document.querySelectorAll('input[name="desired_features[]"]'))
                    .some(cb => cb.value === '기타' && cb.checked);
                document.getElementById('feature_other_input').style.display = isOtherChecked ? 'block' : 'none';
            });
        });

        // Form validation
        document.getElementById('surveyForm').onsubmit = function() {
            if (!document.getElementById('recommendation_score').value) {
                alert('7번 문항(추천 의향 점수)을 선택해주세요.');
                return false;
            }
            return true;
        };
    </script>
</body>
</html>
