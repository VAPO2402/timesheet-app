# README.md
# Timesheet App

## Prerequisites
- PHP 8+ (with PDO extension)
- MySQL 8+ (via phpMyAdmin)
- Web server (e.g., Apache/XAMPP)

## Setup Steps
1. Place `timesheet-app` in `C:\xampp\htdocs`.
2. Copy `.env.example` to `.env`, set DB creds.
3. In phpMyAdmin: Create DB `timesheet_db`, run `db/schema.sql`, then `db/seed.sql`.
4. Start XAMPP Apache, visit `http://localhost/timesheet-app/views/login.php`.

## Start Commands
- Start XAMPP Apache, access `http://localhost/timesheet-app/views/login.php`.

## How to Create Seed Data
Run `db/seed.sql` in phpMyAdmin. Default login: `alice@example.com`, password `password123`.

## How to Switch Roles
Signup/login as employee (`alice@example.com`) or manager (`maya@example.com`).

## Database Artifacts
- Migrations/Schema: `db/schema.sql`.
- Seed: `db/seed.sql`.
- ERD: Users (1:N) TimeEntries, Projects (1:N) Activities/TimeEntries, Users (1:N) Timesheets. FK cascades, unique week per user, hours >0 CHECK.

## Design Note
### Key Tables
- users: id, name, email, password, role.
- projects: id, name, client_name, start_date, end_date, is_active.
- activities: id, project_id (FK), name, is_billable.
- time_entries: id, user_id (FK), project_id (FK), activity_id (FK), entry_date, hours, notes, status.
- timesheets: id, user_id (FK), week_start_date, status, manager_id (FK), manager_comment.

### Constraints
- Unique (user_id, week_start_date) in timesheets.
- FKs with ON DELETE CASCADE.
- Indexes on user_id, entry_date, project_id.
- App-enforced: hours >0, 0.5 increments, daily cap <=24h.

### Trade-offs
- No project_members: Anyone logs to any project (next: add table, check in POST).
- No start/end time: Hours only, no overlap check (next: add fields, validate overlaps).
- Simple auth: Email/password, session-based (next: JWT).

### Next Steps
- Add project membership.
- Add start/end time with overlap check.
- CSV export.
- Bulk entry grid.

## API Contract
- POST /api/auth.php?action=signup {name, email, password, role} -> {success, id}
- POST /api/auth.php?action=login {email, password} -> {success}
- GET /api/auth.php?action=logout -> {success}
- POST /api/projects.php {name, client_name?, start_date?, end_date?} -> {id}
- GET /api/projects.php -> [{id, name, ...}]
- POST /api/activities.php?project_id={id} {name, is_billable} -> {id}
- GET /api/activities.php?project_id={id} -> list
- POST /api/time_entries.php {user_id, project_id, activity_id, entry_date, hours, notes?} -> {id}
- GET /api/time_entries.php?user_id=&week_start=[&project_id=] -> {day: [entries]}
- PATCH /api/time_entries.php?id={id} {fields} -> {success}
- DELETE /api/time_entries.php?id={id} -> {success}
- POST /api/timesheets.php?action=submit {user_id, week_start_date} -> {success}
- POST /api/timesheets.php?action=decision&id={ts_id} {decision, comment, manager_id} -> {success}
- GET /api/timesheets.php?user_id=&week_start= -> {status, totals, ...}

## TODO
- Overlap prevention for start/end time.
- CSV export.
- Role-based access enforcement.