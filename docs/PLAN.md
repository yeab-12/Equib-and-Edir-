# Delivery Plan / Checklist
## Project: Equb & Idir Manager

**Stack:** Laravel 13, PHP 8.3, MySQL, Blade, Tailwind CSS, Alpine.js  
**Rule:** Finish one stage, run tests, stop, report, and wait for "next".

---

## Status Legend
- [ ] Not started
- [~] In progress
- [x] Done

---

## New order (frontend first)

We build the **frontend first** with fake demo data, then connect the **backend**.

- **Phase F (frontend, fake data):** F1 Layout and design system, F2 Admin and Treasurer screens, F3 Member screens, F4 Lottery draw screen.
- **Phase B (backend):** old Stages 3-12. In each backend stage, replace fake data with real database code and make screens work for real.

**Phase F rules:**
- Do not touch the database, `.env`, or DB password. No new migrations in Phase F.
- Put ALL fake data in ONE class: `app/Support/DemoData.php` (static methods like `groups()`, `members()`, `contributions()`, `draws()`, `claims()`, `smsLogs()`). Use Ethiopian names, +2519 phones, ETB amounts, Ethiopian dates. Screens must read data from this class only.
- Use real routes and controllers (thin), Blade components, Tailwind, Alpine.js. Fake actions (save, delete) only show a success message, nothing is saved.
- Mobile-first. Big buttons. Simple and clean. Works well on a 360px phone.
- All text in language files (English + Amharic). Show dates in Gregorian and Ethiopian. Money like `1,500.00 ETB`.
- Simple English. Windows CMD commands only.

---

## Stage 1 - Requirements and Design (NO app code)
**Goal:** Define what we are building before coding.

- [x] Create `docs/SRS.md` (features, roles, use cases, business rules, non-functional requirements)
- [x] Create `docs/DATABASE.md` (tables, columns, relations, constraints, indexes, migration order)
- [x] Create `docs/PLAN.md` (this checklist)
- [x] Confirm workspace state (currently empty; Laravel setup happens in Stage 2)
- [x] Run tests/checks appropriate for this stage (no app/tests yet)

**Deliverables:** docs only.

---

## Stage 2 - Project Setup
**Goal:** Install Laravel and core packages.

- [x] Create Laravel project in this folder (Laravel 13.48.0; see note below)
- [x] Configure `.env` / `.env.example` for MySQL and app settings
- [x] Install Laravel Breeze (Blade) for auth scaffolding
- [x] Install Tailwind CSS + Alpine.js (Breeze default) and build assets
- [x] Install packages: `spatie/laravel-permission`, `barryvdh/laravel-dompdf`, `maatwebsite/excel`
- [x] Set up language files structure (`lang/en`, `lang/am`) and language switcher
- [x] Create Ethiopian date helper class + unit tests
- [x] Configure queue driver = database, cache/session as appropriate
- [x] Add base layout (mobile-first) and app name branding
- [x] Run migrations and tests

**Note:** Stage 1 requested Laravel 11. Composer 2.9.5 blocks every Laravel 11 release because of security advisories. Laravel 13.48.0 is the current stable version compatible with PHP 8.3.

**Actual result:** Done on 2026-12-19. 47 tests passed, 220 assertions.

---

## Phase F - Frontend (fake data)

### F1 - Layout and design system
- [x] Main app layout: sidebar on desktop, bottom navigation bar on phone, top bar with language switcher, user menu, and notification bell.
- [x] Menu by role (fake "demo role" switcher: Super Admin, Group Admin, Treasurer, Member). Menu items: Dashboard, Groups, Members, Contributions, Draws, Payouts, Idir Claims, Expenses, SMS, Reports, Announcements, Settings.
- [x] Reusable Blade components: button, input, select, card, stat-card, table (responsive), badge (PAID green, PARTIAL yellow, LATE orange, UNPAID red), modal, alert, empty-state, pagination, page-header, money, ethiopian-date.
- [x] Pick a clean color theme (green and gold fits Ethiopia) and use it everywhere.
- [x] Create a page `/ui-kit` that shows all components.
- [x] Tests: pages return 200 for the right demo role; components render; no Laravel default links.

**Definition of done:** layout works on 360px phone and desktop; `/ui-kit` shows components; tests pass.

### PART 0 - Design fixes (FINAL FRONTEND PROMPT)
- [x] Sidebar: icon + label one row, left padding, active gold bar + lighter background, compact spacing/scroll, all 12 items visible, icons checked/aligned.
- [x] Top bar: segmented role switcher (active green/white), language pill toggle (active highlighted), phone role switcher dropdown.
- [x] Dropdowns: only one open at a time, close on outside click and Esc, z-index above content, never wider than phone screen.
- [x] Stat cards: removed repeating-title badge; badge used only for useful hint.
- [x] Charts: Chart.js installed with npm and imported in `resources/js/app.js` (no CDN), dashboard charts draw, fixed-height containers, empty-state fallback.
- [x] Badges: status colors mapped (green/yellow/orange/red/grey) and translated.
- [x] Delete buttons open confirm modal (fake delete), never delete on first click.
- [x] Page header: phone action buttons under title/full width.
- [x] Tables: scroll inside card; page body does not scroll sideways.
- [x] Footer: "Equb & Idir Manager - Demo version".

### PART 1 - F2-B (Contributions, Payouts, Reports)
- [x] Contributions: round table + status badges + group/round filters + Record payment modal (member/amount/method/reference/date/receipt photo preview/partial hint) + penalty list with Waive (reason required) + printable receipt preview (receipt number, QR placeholder, Print).
- [x] Payouts: list with status + Mark as paid modal (fake).
- [x] Reports: filter + sample tables (collection, unpaid/late, penalty, payout, member statement, group summary, Idir fund, audit log) + fake PDF/Excel buttons show message.

### F2 - Admin and Treasurer screens (fake data)
- [x] Admin dashboard: stat cards (members, collected this month, unpaid, fund balance), Chart.js charts (collection per month, paid vs unpaid), late list, upcoming draws.
- [x] Groups: list, create/edit form (Equb and Idir settings, switch fields by type), group detail page with tabs (Overview, Members, Rounds, Contributions, Draws, Settings).
- [x] Members: list with search and filters, add/edit form (photo, guarantor, extra slots), member detail page (balance, history), Excel/CSV import screen with an error report example.
- [x] Contributions: round-by-round table with status badges, "Record payment" modal (method, reference, receipt photo), penalty with waive button, receipt preview page (PDF-style layout with QR placeholder).
- [x] Payouts list.
- [x] Idir: claims list and detail (approve/reject), benefit rules table, fund balance page, expenses list with form.
- [x] SMS: templates editor (English/Amharic, placeholders), SMS log page, send announcement form.
- [x] Reports page: filter form and a sample table for each report, with fake PDF and Excel buttons.
- [x] Announcements board, global search box, audit log table.
- [x] Super Admin: all groups, subscriptions (plan, expiry), users.

**Definition of done:** admin/treasurer can click through all screens with fake data; tests pass.

### F3 - Member screens (fake data)
- [x] Member dashboard: my status, next due date, my balance, my wins, notices.
- [x] My contributions history, my receipts, my group details, announcements, my profile and language setting.

**Definition of done:** member can see all member screens with fake data; tests pass.

### F4 - Lottery draw screen (most important)
- [x] Full-screen draw page for phone and projector: shows round number, prize amount, eligible members list.
- [x] Big "Start Draw" button, then an exciting animation (names spinning/rolling, then slowing down), then a winner reveal with confetti and sound (optional, with mute button).
- [x] After the reveal: "Confirm winner" and "Cancel with reason" buttons (fake in Phase F).
- [x] Draw history page and a winner certificate print view.
- [x] Use fake random picking in JavaScript for now. In the backend stage we replace it with PHP random_int on the server.

**Definition of done:** draw animation works on phone; winner reveal is clear; tests pass.

---

## Phase B - Backend (real data)

In each backend stage, replace fake data with real database code and make screens work for real.

### B3 - Database, Models, Seeders (old Stage 3)
- [ ] Migrations for all tables (see `docs/DATABASE.md`)
- [ ] Eloquent models with relationships
- [ ] Enums/casts for statuses/types
- [ ] Factories for main models
- [ ] Seeders: roles/permissions, Super Admin, 1 Equb group (12 members/slots), 1 Idir group (20 members), demo rounds/contributions/claims
- [ ] Test logins for all roles
- [ ] Run `php artisan migrate:fresh --seed`
- [ ] Run tests

**Definition of done:** fresh migrate+seed works; demo data visible in DB/tinker.

### B4 - Auth, Roles, Policies, Audit Log (old Stage 4)
- [ ] Login with phone or email
- [ ] Breeze auth flows (password reset)
- [ ] Optional OTP by SMS (configurable; log driver in dev)
- [ ] Seed roles: super-admin, group-admin, treasurer, member
- [ ] Policies for Group, Member, Contribution, Draw, Payout, Claim, Expense, Announcement
- [ ] Gate route middleware by role/permission
- [ ] Audit log service + model observers/events for important actions
- [ ] Rate limiting on login
- [ ] Tests for auth and authorization

**Definition of done:** each role sees only allowed pages/actions.

### B5 - Groups and Members (old Stage 5)
- [ ] Group CRUD (EQUB/IDIR) with settings forms
- [ ] Group status transitions (draft/active/completed/closed)
- [ ] Member CRUD with photo upload
- [ ] Member slots (multiple shares) for Equb
- [ ] Guarantor (zemed) management
- [ ] Idir family members
- [ ] Excel/CSV member import with validation + error report
- [ ] Global member search (name/phone)
- [ ] Soft delete for groups/members
- [ ] Tests

**Definition of done:** can create groups, add/import members, assign slots/guarantors.

### B6 - Contributions, Penalties, Receipts (old Stage 6)
- [ ] Generate Equb/Idir schedules when group activated
- [ ] Record payment (cash/Telebirr/CBE/bank/other), reference, photo
- [ ] Partial and advance payments (payment ledger)
- [ ] Auto status: PAID/PARTIAL/LATE/UNPAID
- [ ] Auto penalty after grace days
- [ ] Penalty waiver with reason (audited)
- [ ] PDF receipt with unique receipt number and QR code
- [ ] Member balance page
- [ ] Tests for payment status and penalty logic

**Definition of done:** payments update balances/status correctly; receipt PDF downloads.

### B7 - Lottery Draw and Payouts (old Stage 7)
- [ ] Eligible entries calculation (paid, not won, active slot)
- [ ] Random draw using `random_int()`
- [ ] Draw screen with animation (mobile/projector friendly)
- [ ] Save draw + eligible snapshot; confirm flow
- [ ] Immutable confirmed draw; cancel with reason (logged)
- [ ] Fixed-order draw option
- [ ] Create payout on confirm; mark payout paid with proof
- [ ] Winner history and SMS trigger
- [ ] Edge cases: left/replaced slot, group completion
- [ ] Tests for eligibility, randomness constraints, immutability rules

**Definition of done:** draw is fair, auditable, and cannot be silently changed.

### B8 - Idir Claims, Fund, Expenses (old Stage 8)
- [ ] Idir monthly fee tracking (reuse contribution flow)
- [ ] Benefit claim submission with document upload
- [ ] Claim review: approve/reject with reason (logged)
- [ ] Approved claim -> payout/fund impact
- [ ] Expense tracking with category, receipt, approval
- [ ] Fund balance calculation (fees + donations - benefits - expenses)
- [ ] Meeting minutes / announcements area
- [ ] Tests

**Definition of done:** fund balance is correct and claims/expenses are auditable.

### B9 - SMS, Templates, Scheduler, Queue (old Stage 9)
- [ ] `SmsService` interface + `log` driver + Ethiopian HTTP provider driver
- [ ] SMS templates (en/am) with placeholders
- [ ] Queue jobs with retries/backoff
- [ ] Scheduler commands: due reminders (3 days before), due today, late
- [ ] Event SMS: payment received, draw winner, payout sent, announcement
- [ ] SMS log UI
- [ ] In-app notifications
- [ ] Tests (fake/log driver)

**Definition of done:** scheduled command queues SMS; logs show sent/failed.

### B10 - Dashboards and Reports (old Stage 10)
- [ ] Admin dashboard with stats/charts
- [ ] Member dashboard
- [ ] Reports with filters: collection, unpaid/late, penalties, payouts, member statement, group summary, Idir fund, audit log
- [ ] PDF export (DOMPDF)
- [ ] Excel export
- [ ] Chart.js charts
- [ ] Tests for report queries/exports where practical

**Definition of done:** key reports download as PDF/Excel and numbers match records.

### B11 - Polish and Hardening (old Stage 11)
- [ ] Complete Amharic translations for main UI
- [ ] Language switcher
- [ ] Gregorian + Ethiopian date display everywhere relevant
- [ ] Mobile UI pass (big buttons, tables responsive)
- [ ] Security review (policies, validation, uploads, rate limits)
- [ ] Performance pass (eager loading, indexes, pagination)
- [ ] Optional dark mode
- [ ] Run full test suite

**Definition of done:** clean UI, no obvious N+1 on main pages, security basics in place.

### B12 - Testing and Deployment (old Stage 12)
- [ ] Run all tests: `php artisan test`
- [ ] Fix failing tests
- [ ] Write `docs/USER_GUIDE.md`
- [ ] Write `docs/DEPLOY.md` (shared hosting + VPS, cron, queue worker, .env production)
- [ ] Final `migrate:fresh --seed` smoke test
- [ ] Deployment checklist

**Definition of done:** tests pass, docs complete, deployment steps clear.

### F2-B - Contributions, Payouts, Reports (demo)
- [x] Contributions (round table/status/filter, record payment modal, partial hint, penalties/waive reason, printable receipt)
- [x] Payouts list + mark-as-paid modal (fake)
- [x] Reports filters + sample tables + fake PDF/Excel export message

### F2-C - Idir, SMS, Extra, Super Admin (demo)
- [x] Claims list/detail/approve-reject (reason required) + benefit rules + new claim form
- [x] Idir fund chart + expenses list/form (receipt preview, approval)
- [x] SMS templates (EN/AM, placeholders, preview), SMS log, send announcement
- [x] Announcements + meeting minutes, global search, audit log, settings, super admin sections

### F3 - Member screens (demo)
- [x] Member dashboard (status, next due date, balance, wins, notices) + announcements
- [x] My contributions history, my receipts, my group details, my profile/language
- [x] Member blocked from admin pages (friendly 403) and member menu is different

### F4 - Lottery draw (demo)
- [x] Full-screen draw page, animation/confetti/mute/reduced-motion, confirm/cancel, history + printable certificate

### F5 - Quality check and tests
- [x] No placeholders, custom error pages, validation, DemoAllPagesTest, Amharic/360px audit, tests+build pass

**360px audit result:** dashboard, groups, members, contributions, draws, and member pages had no page-level horizontal overflow; all buttons were at least 44px high. Tables scroll inside their cards.

### F6 - Demo mode and deploy prep
- [x] APP_DEMO, .env.demo.example, README, Dockerfile, build-demo.bat, DEPLOY_DEMO.md, secrets check

## Phase status
- [x] Phase F - Frontend demo (fake data only) complete
- [ ] Phase B - Backend (real DB, auth, permissions, real workflows) NEXT. Do not start in this phase.

---

## Test Logins (planned in backend seeder stage)
| Role | Email | Phone | Password |
|---|---|---|---|
| Super Admin | super@equb.test | +251900000001 | Password@123 |
| Group Admin | admin@equb.test | +251900000002 | Password@123 |
| Treasurer | treasurer@equb.test | +251900000003 | Password@123 |
| Member | member@equb.test | +251900000004 | Password@123 |

(Exact credentials will be confirmed in the backend seeder stage.)

---

## Notes / Risks
- SMS real provider needs API key; log driver is default for local/testing.
- Ethiopian calendar conversion must be tested; Gregorian remains the stored value.
- Shared hosting needs cron for scheduler and a strategy for queue worker.
- Phase F uses fake data only; no DB changes until Phase B.
