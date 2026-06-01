# 📋 TODO Board

CodeIgniter 4 기반의 칸반 스타일 TODO 관리 웹 애플리케이션입니다.

---

## 스크린샷

```
┌─────────────────────────────────────────────────────────────┐
│  📋 TODO Board   [🔍 검색]  [🗑 휴지통]  [+ 새 할 일 입력]  │
├──────────────┬──────────────┬──────────────────────────────┤
│   TODO (3)   │ In Progress  │          Done (1)            │
│  ┌─────────┐ │  ┌─────────┐ │        ┌─────────┐           │
│  │ 할일 A  │ │  │ 할일 C  │ │        │ 할일 D  │           │
│  │ 오늘    │ │  │ 오늘    │ │        │ 5/28    │           │
│  └─────────┘ │  └─────────┘ │        └─────────┘           │
│  ┌─────────┐ │              │                              │
│  │ 할일 B  │ │              │                              │
│  │ 5/29    │ │              │                              │
│  └─────────┘ │              │                              │
└──────────────┴──────────────┴──────────────────────────────┘
```

---

## 기능

### 칸반 보드
- **3개 컬럼**: TODO → In Progress → Done
- **드래그 앤 드롭** 카드 이동 (컬럼 간 이동 및 같은 컬럼 내 순서 변경)
- 순서 변경 후 새로고침해도 순서 유지 (DB에 `sort_order` 저장)

### 할 일 관리
- 추가 / 수정(더블클릭) / 삭제
- 삭제는 **소프트 딜리트** — 영구 삭제 전까지 복원 가능
- 제목에 ` / ` 입력 시 카드에서 줄바꿈으로 표시

### 검색 & 필터
- 실시간 키워드 검색 (전체 컬럼 동시 필터링)
- **이번주 필터** 버튼 — 이번 주(월~일) 등록된 카드만 표시

### 작성일 표시
| 조건 | 표시 |
|------|------|
| 오늘 | `오늘` |
| 어제 | `어제` |
| 이번 주 | `5/29(목)` |
| 그 이전 | `2026.05.20` |
| 이번 주 항목 | `이번주` 파란 배지 추가 |

### 휴지통
- 삭제된 항목 보관 및 복원
- 헤더 배지로 삭제 항목 수 표시
- 복원 또는 영구 삭제 선택 가능

### 이메일 알림
- 새 할 일 등록 시 지정된 이메일로 HTML 메일 자동 발송 (Gmail SMTP)

---

## 기술 스택

| 항목 | 내용 |
|------|------|
| Language | PHP 8.2+ |
| Framework | CodeIgniter 4.7 |
| Database | MySQL 8.0 |
| Frontend | Vanilla JS (HTML5 Drag & Drop API) |
| Email | CodeIgniter Email 라이브러리 + Gmail SMTP |

---

## 설치 및 실행

### 요구사항
- PHP 8.2+
- MySQL 8.0+
- Composer

### 설치

```bash
# 의존성 설치
composer install

# 환경 파일 설정
cp .env.example .env   # 또는 .env 직접 편집
```

### `.env` 주요 설정

```ini
CI_ENVIRONMENT = development

# 데이터베이스
database.default.hostname = localhost
database.default.database = ci4-todo
database.default.username = todo
database.default.password = todo1234
database.default.DBDriver = MySQLi

# 이메일 (Gmail SMTP)
email.protocol   = smtp
email.SMTPHost   = smtp.gmail.com
email.SMTPPort   = 587
email.SMTPCrypto = tls
email.SMTPUser   = your@gmail.com
email.SMTPPass   = your-app-password   # Google 앱 비밀번호 (16자리)
email.fromEmail  = your@gmail.com
email.fromName   = "TODO Board"
email.charset    = utf-8
```

> **Gmail 앱 비밀번호 발급**: Google 계정 → 보안 → 2단계 인증 활성화 → 앱 비밀번호 생성

### 마이그레이션 & 서버 실행

```bash
# DB 테이블 생성
php spark migrate

# 개발 서버 실행
php spark serve
```

브라우저에서 `http://localhost:8080` 접속

---

## 프로젝트 구조

```
app/
├── Controllers/
│   └── TodoController.php     # CRUD, 상태 변경, 정렬, 휴지통, 이메일
├── Models/
│   └── TodoModel.php          # 소프트 딜리트, 그룹 조회
├── Views/
│   └── todos/
│       └── index.php          # 칸반 보드 UI (HTML + CSS + JS)
├── Database/
│   └── Migrations/
│       ├── 2026-05-29-000001_CreateTodosTable.php
│       ├── 2026-05-29-000002_AddStatusToTodos.php
│       └── 2026-05-29-000003_AddSoftDeleteToTodos.php
└── Config/
    └── Routes.php
```

---

## API 엔드포인트

| Method | Path | 설명 |
|--------|------|------|
| `GET` | `/` | 메인 보드 화면 |
| `POST` | `/todos` | 할 일 생성 |
| `PUT` | `/todos/:id` | 제목 수정 |
| `POST` | `/todos/:id/delete` | 소프트 삭제 |
| `POST` | `/todos/:id/status` | 상태 변경 (todo / in_progress / done) |
| `POST` | `/todos/reorder` | 컬럼 내 순서 저장 |
| `GET` | `/todos/trash` | 휴지통 목록 조회 |
| `POST` | `/todos/:id/restore` | 휴지통에서 복원 |
| `POST` | `/todos/:id/destroy` | 영구 삭제 |

---

## DB 스키마

```sql
CREATE TABLE todos (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(100)                          NOT NULL,
    is_completed TINYINT(1)   DEFAULT 0               NOT NULL,
    status       ENUM('todo','in_progress','done')     DEFAULT 'todo',
    sort_order   INT          DEFAULT 0,
    created_at   DATETIME,
    updated_at   DATETIME,
    deleted_at   DATETIME
);
```

---

## 개발 명령어

```bash
# 테스트 실행
composer test

# 마이그레이션 롤백
php spark migrate:rollback

# 라우트 목록 확인
php spark routes
```
