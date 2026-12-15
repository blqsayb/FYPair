# FYPair

**AI-Based Final Year Project Supervisor Recommendation and Progress Monitoring System**
Faculty of Computer and Mathematical Sciences (FSKM) · UiTM Jasin · CSP600 (Project Proposal) & CSP650 (Final Project)

FYPair helps students find the right FYP supervisor using semantic AI matching (Sentence-BERT + cosine similarity), then keeps the whole supervision lifecycle on track: requests, milestones, consultations, feedback, messaging, and notifications.

## Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12 (PHP 8.2+), MVC, role-based middleware |
| Frontend | Blade + Tailwind CSS v4 + Alpine.js, self-hosted fonts (Fraunces + Libre Franklin) |
| Database | Supabase (PostgreSQL) via Laravel's `pgsql` connection, Eloquent ORM |
| AI matching | Python FastAPI microservice, `sentence-transformers` (`all-MiniLM-L6-v2`), cosine similarity |
| Mail | Laravel SMTP (local testing via Laragon's Mailpit) + in-app notifications |
| Reports | CSV (streamed) and PDF (barryvdh/laravel-dompdf) |

## Quick start

### 0. Requirements

- PHP ≥ 8.2 with extensions: `pdo_pgsql`, `pgsql`, `bcmath`, `zip`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd` (Laragon's PHP ships the DLLs — uncomment them in `php.ini` if needed)
- Composer, Node.js (≥ 18), Python ≥ 3.10
- A [Supabase](https://supabase.com) project (free tier works) — or use SQLite for local development

### 1. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and fill in your Supabase connection details from
**Supabase Dashboard → Project Settings → Database → Connection string (URI)**:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=aws-0-your-region.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.your-project-ref
DB_PASSWORD=your-database-password
DB_SSLMODE=require
```

For quick local development without Supabase, switch to SQLite:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Mail (local testing via Laragon's Mailpit — view every sent email at http://localhost:8025):

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
```

### 2. Install dependencies and build

```bash
composer install
npm install
npm run build
php artisan storage:link
```

### 3. Migrate and seed

```bash
php artisan migrate:fresh --seed
```

This creates: 1 coordinator, 8 supervisors with FSKM-realistic expertise, 6 students,
41 archived past FYP projects (2022–2025), CSP600/CSP650 milestone templates, and demo
requests/projects/submissions/consultations/messages/notifications.

### 4. Run the Python SBERT microservice

```bash
cd python-service
python -m venv venv
venv\Scripts\activate            # Windows (Git Bash: source venv/Scripts/activate)
pip install -r requirements.txt
uvicorn main:app --port 8001
```

The first start downloads the `all-MiniLM-L6-v2` model (~90 MB). Health check: http://127.0.0.1:8001/health

### 5. Generate AI embeddings

With the microservice running:

```bash
php artisan fypair:generate-embeddings
```

This embeds all archived past FYP projects and supervisor profiles so similarity
screening and supervisor recommendations work.

### 6. Serve and test mail

```bash
# Mailpit (Laragon ships it):
C:\laragon\bin\mailpit\1.22.3\mailpit.exe

# The app:
php artisan serve
```

Open http://127.0.0.1:8000 and log in with a seeded account (password: `password`):

| Role | Email |
|---|---|
| Coordinator | `coordinator@uitm.edu.my` |
| Supervisor | `faizal@uitm.edu.my` (ML/CV), `aisyah@uitm.edu.my` (security), … |
| Student | `husna (2026258369@student.uitm.edu.my)` (has project + history), `2023105238@student.uitm.edu.my`, … |

### 7. Scheduled reminders (Windows)

Keep a console open running:

```bash
php artisan schedule:work
```

Deadline reminders are emailed 7, 3 and 1 days before each milestone due date (daily at 08:00).
On production Linux, register the standard cron entry for `php artisan schedule:run` instead.

## AI matching — how it works

1. A student enters a proposed title, abstract and keywords.
2. Laravel's `AiClient` calls the FastAPI service (`/embed`, `/check-title-similarity`, `/recommend-supervisors`).
3. The service embeds the query with `all-MiniLM-L6-v2` and computes cosine similarity against:
   - archived past FYP projects (similarity screening — flags near-duplicates above the threshold, default 80%), and
   - supervisor profiles (expertise + interests + bio — ranked recommendations, capacity-filtered).
4. If the microservice is offline, the app degrades gracefully with an "AI service offline" notice.

Match scores shown to supervisors on incoming requests are stored at submission time.

## Key domain rules

- **One request at a time** — a student cannot submit a new supervision request while another is pending or approved; a rejection frees them to request again.
- **Capacity** — approving a request increments the supervisor's load; approval is blocked at full capacity. Coordinators can override allocations manually.
- **Progress** — overall project progress = approved milestone submissions ÷ milestones for the student's course stage.
- **Scope** — topic-level semantic screening only (no full-document plagiarism detection), and no external SIS integration.

## Project layout

```
app/
  Enums/                 Role, CourseCode, status enums
  Http/Controllers/      Student\ Supervisor\ Coordinator\ + Auth, shared
  Http/Middleware/       EnsureRole (RBAC)
  Http/Requests/         Form validation per action
  Models/                Eloquent models (see schema below)
  Services/              Ai\AiClient, MatchingService, RequestService, NotificationService
  Console/Commands/      fypair:generate-embeddings, fypair:send-deadline-reminders
  Mail/                  AppNotificationMail (editorial HTML email)
database/
  migrations/            users + 11 domain tables (PostgreSQL-first, jsonb embeddings)
  seeders/               Users, PastFyps, Milestones, DemoActivity
python-service/          FastAPI SBERT microservice (main.py, requirements.txt)
resources/views/         Blade: student/ supervisor/ coordinator/ components/ auth/
resources/css/           tokens.css (design tokens) + app.css
routes/                  web.php, console.php (schedule)
```

## Database schema (summary)

`users` (role: student/supervisor/coordinator) · `supervisor_profiles` (expertise, capacity, jsonb embedding) ·
`past_fyp_projects` (archive, jsonb embedding) · `supervisor_requests` (one-at-a-time rule, similarity_score) ·
`projects` · `milestones` (per course stage) · `progress_submissions` (status + feedback) ·
`consultation_slots` + `consultations` (booking, notes, action items) · `messages` · `announcements` ·
`app_notifications` (in-app + `sent_via_email` flag)

## Testing

```bash
php artisan test
```

Covers: the one-at-a-time request rule, capacity-full approval block, approval side
effects (project creation + load increment), RBAC access per role, role-based login
redirects, registration, email notification dispatch, and progress recomputation.

## Notes for production

- Set `APP_ENV=production`, `APP_DEBUG=false`, and real SMTP credentials.
- Run `php artisan config:cache route:cache view:cache` on deploy.
- Supervisor Storage (S3-compatible) can replace the local disk for submission
  attachments — set the `AWS_*` keys from Supabase Storage settings.
- Re-run `php artisan fypair:generate-embeddings` whenever supervisor expertise
  profiles or the past-FYP archive change.
