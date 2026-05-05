# Exam Report Module — Documentation

## Overview
A Laravel module that provides exam-wise reports, leaderboards, and student-wise detailed result breakdowns, built on top of an existing exam database schema.

---

## Database Schema

### Existing Tables (from `examp_trogon.sql`)
| Table | Purpose |
|---|---|
| `exam_attempt` | Tracks each student's attempt per exam (scores, status, timing) |
| `exam_answer` | Per-question answer records for each attempt |
| `exam_questions` | Maps questions to exams with marks |
| `question_bank` | Master question store with options and correct answers |

### New Tables (created by this module)
| Table | Purpose |
|---|---|
| `users` | Student/admin accounts |
| `exams` | Exam definitions |

### Relationships
```
users           1 ──< exam_attempt       (user_id)
exams           1 ──< exam_attempt       (exam_id)
exam_attempt    1 ──< exam_answer        (attempt_id)
exams           1 ──< exam_questions     (exam_id)
question_bank   1 ──< exam_questions     (question_id)
question_bank   1 ──< exam_answer        (question_id)
```

---

## Step-by-Step Build Process

### Step 1 — Migrations
1. `create_users_table` — id, name, email, password, role, timestamps, softDeletes
2. `create_exams_table` — id, title, description, duration_minutes, total_marks, pass_marks, timestamps, softDeletes
3. `create_exam_attempt_table` — mirrors existing SQL schema, adds FK indexes
4. `create_exam_answer_table` — mirrors existing SQL schema, adds FK indexes
5. `create_exam_questions_table` — mirrors existing SQL schema, adds FK indexes
6. `create_question_bank_table` — mirrors existing SQL schema

### Step 2 — Models
Each model uses:
- `$fillable` for mass assignment
- `SoftDeletes` trait where `deleted_at` exists
- Eager-loadable relationships defined

| Model | Table | Key Relations |
|---|---|---|
| `User` | users | hasMany ExamAttempt |
| `Exam` | exams | hasMany ExamAttempt, hasMany ExamQuestion |
| `ExamAttempt` | exam_attempt | belongsTo User, belongsTo Exam, hasMany ExamAnswer |
| `ExamAnswer` | exam_answer | belongsTo ExamAttempt, belongsTo QuestionBank |
| `ExamQuestion` | exam_questions | belongsTo Exam, belongsTo QuestionBank |
| `QuestionBank` | question_bank | hasMany ExamQuestion, hasMany ExamAnswer |

### Step 3 — Services (Thin Controller Pattern)
Business logic lives in service classes, not controllers.

| Service | Responsibility |
|---|---|
| `ExamReportService` | Fetch exam-wise student list with scores |
| `LeaderboardService` | Top 10 students for a given exam |
| `StudentResultService` | Full question-by-question breakdown for one attempt |

### Step 4 — API Resources
Transform model data for consistent API responses.

| Resource | Wraps |
|---|---|
| `ExamResource` | Exam model |
| `ExamAttemptResource` | ExamAttempt + user summary |
| `StudentResultResource` | Attempt + all answers with question details |
| `AnswerDetailResource` | Single answer with question, options, correct/wrong indicator |

### Step 5 — Controllers (Thin)
Controllers only: validate input → call service → return resource.

| Controller | Routes |
|---|---|
| `ExamReportController` | GET /exams, GET /exams/{exam}/report, GET /exams/{exam}/leaderboard |
| `StudentResultController` | GET /exams/{exam}/attempts/{attempt}/result |

### Step 6 — Routes
All routes under `api/v1/` prefix, grouped under `reports` middleware group.

### Step 7 — Exception Handling
- `ModelNotFoundException` → 404 JSON response
- `QueryException` → 500 JSON response
- All handled in `bootstrap/app.php` exception handler

---

## API Endpoints

| Method | URI | Description |
|---|---|---|
| GET | `/api/v1/exams` | List all exams |
| GET | `/api/v1/exams/{exam}/report` | All students who attempted the exam |
| GET | `/api/v1/exams/{exam}/leaderboard` | Top 10 students by score |
| GET | `/api/v1/exams/{exam}/attempts/{attempt}/result` | Student detailed result |

---

## N+1 Prevention Strategy

| Endpoint | Eager Loads |
|---|---|
| `/report` | `attempts.user` |
| `/leaderboard` | `attempts.user` |
| `/result` | `answers.questionBank`, `exam.examQuestions.questionBank` |

---

## Answer Status Reference
| Value | Meaning |
|---|---|
| 1 | Correct |
| 2 | Incorrect |
| 3 | Skipped |

---

## Project Structure
```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── ExamReportController.php
│   │   └── StudentResultController.php
│   └── Resources/
│       ├── ExamResource.php
│       ├── ExamAttemptResource.php
│       ├── AnswerDetailResource.php
│       └── StudentResultResource.php
├── Models/
│   ├── User.php
│   ├── Exam.php
│   ├── ExamAttempt.php
│   ├── ExamAnswer.php
│   ├── ExamQuestion.php
│   └── QuestionBank.php
└── Services/
    ├── ExamReportService.php
    ├── LeaderboardService.php
    └── StudentResultService.php
database/
└── migrations/
    ├── ..._create_users_table.php
    ├── ..._create_exams_table.php
    ├── ..._create_exam_attempt_table.php
    ├── ..._create_exam_answer_table.php
    ├── ..._create_exam_questions_table.php
    └── ..._create_question_bank_table.php
routes/
└── api.php
```
