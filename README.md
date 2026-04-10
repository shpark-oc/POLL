# 📊 POLL: Premium Survey & Analytics Dashboard

방문자 피드백을 수집하고 실시간으로 분석할 수 있는 프리미엄 설문조사 시스템입니다. 현대적인 다크 모드 디자인과 인터랙티브한 통계 대시보드를 제공합니다.

---

## 🚀 주요 기능 (Features)

- **Premium Survey UI**: Glassmorphism 디자인이 적용된 세련된 설문 페이지.
- **Dynamic Analytics**: `Chart.js`를 활용한 4종의 실시간 통계 그래프 (유입 경로, 트렌드, NPS 등).
- **Admin Dashboard**: 수집된 데이터를 상세 조회하고 관리(삭제)할 수 있는 보안 대시보드.
- **Secure System**:
  - 세션 기반 관리자 로그인 구축.
  - PDO Prepared Statements를 통한 SQL Injection 방어.
  - `htmlspecialchars` 처리를 통한 XSS 방어.
- **Responsive Design**: 모바일, 태블릿, PC 모든 환경 최적화.

## 🛠 기술 스택 (Tech Stack)

- **Backend**: PHP (PDO)
- **Database**: MySQL / MariaDB
- **Frontend**: Vanilla JS, Chart.js, HTML5, CSS3 (Inter Font)
- **Deployment**: AWS / Bitnami (Apache)

## 📦 설치 및 설정 (Setup)

### 1. 데이터베이스 초기화
서버의 MySQL/MariaDB에 접속하여 `db_init.sql` 파일을 실행합니다.
```sql
mysql -u [username] -p < db_init.sql
```

### 2. 환경 설정
`config.sample.php` 파일을 복사하여 `config.php`를 생성하고, 본인의 서버 환경에 맞게 정보를 수정합니다.
```bash
cp config.sample.php config.php
```
- `$host`, `$db`, `$user`, `$pass` 정보 입력.
- `ADMIN_PASSWORD`: 관리자 대시보드 접속에 사용할 비밀번호 설정.

### 3. 웹 서버 배치
프로젝트 파일들을 웹 서버의 `htdocs` 하위 디렉토리에 복사합니다.
- 예: `/opt/bitnami/apache/htdocs/POLL/`

## 📂 디렉토리 구조 (Structure)

- `index.php`: 방문자용 설문조사 메인 페이지
- `submit.php`: 설문 응답 처리 및 저장 로직
- `admin.php`: 관리자 대시보드 (로그인 기능 포함)
- `style.css`: 공통 디자인 시스템 및 CSS 유틸리티
- `config.php`: DB 연결 및 보안 설정 (Git 제외 대상)
- `db_init.sql`: 데이터베이스 스키마 생성 스크립트
- `sample_data.sql`: 테스트용 샘플 데이터 (50개 응답)

## 🛡 관리자 보안
대시보드 접속 시 비밀번호 인증이 필요합니다. 기본 비밀번호는 `admin1234`로 설정되어 있으며, 배포 시 반드시 `config.php`에서 변경하십시오.

## 📄 라이선스 (License)
이 프로젝트는 교육 및 개인 포트폴리오 목적으로 제작되었습니다.

---
**Developed by Antigravity**
