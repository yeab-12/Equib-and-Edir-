# Project Inspection Report — Equb & Idir Manager

**Inspected:** `E:\equb-manager` (frontend-first Laravel demo, Phase F)
**Git state at inspection:** branch `main`, commit `bdaa534 Demo frontend Equb and Idir Manager`, no configured remote, 30 modified uncommitted files preserved from prior work.

## 1. Architecture

| Layer | Implementation |
|---|---|
| Framework | Laravel ^13.17, PHP ^8.3, Blade templates, Tailwind CSS 3 (`tailwind.config.js`), Vite 8, Alpine.js 3, Chart.js 4 |
| Demo data | `app/Support/DemoData.php` (45 static methods, entirely fake in-memory arrays) |
| Routing | `routes/web.php` (60 routes) + `routes/auth.php` (19 Breeze routes) = **79 total routes**, 53 under `/demo` |
| Role gate | `app/Http/Middleware/DemoRoleAccess.php` (`demo.role`), uses `session('demo_role', 'super_admin')`, returns 403 on denial |
| Role switch | `app/Http/Controllers/DemoRoleController.php` (`GET /demo/role/{role}`) |
| Language switch | `app/Http/Controllers/LanguageController.php` (`GET /language/{locale}`), `en` and `am` |
| Search | `app/Http/Controllers/DemoSearchController.php` → `GET /demo/search?q=` JSON |
| Locale files | `lang/en.json`, `lang/am.json` — 652 keys each, 100% parity, all 652 Amharic values contain Ethiopic script |
| Tests | PHPUnit/Pest-style Feature + Unit tests in `tests/`; `DemoAllPagesTest` covers roles/pages/locale/error pages |
| Deployment | `Dockerfile` (3-stage Composer/Node/php:8.3-cli), `.dockerignore`, `.env.demo.example`, `build-demo.bat`, `docs/DEPLOY_DEMO.md` |

## 2. Routes and Pages

Key admin routes (`demo.role:super_admin,group_admin,treasurer`): dashboard, groups (index/create/store/show/edit/update/destroy), members (index/create/store/show/edit/update/destroy), contributions, draws (index/store/certificate/history), payouts, claims, expenses, SMS, reports, announcements, audit, settings, import/export helpers.
Key member routes (`demo.role:member`): member dashboard, my contributions, my receipts, my group, my profile.
Public/shared: `/`, `/ui-kit`, `/language/{locale}`, `/demo/role/{role}`, `/demo/dashboard`, `/demo/search`, auth routes, custom 403/404/419/500 pages.

## 3. Shared Layout and Components

- `resources/views/layouts/app.blade.php`: collapsible desktop sidebar, grouped navigation, mobile drawer, mobile bottom bar, breadcrumbs, notifications dropdown, role switcher, language switcher, global search, alerts.
- `resources/views/components/ui/*`: `alert`, `badge`, `button`, `card`, `confirm-delete`, `empty-state`, `ethiopian-date`, `icon`, `input`, `modal`, `money`, `page-header`, `pagination`, `select`, `stat-card`, `table`.

### Concrete defects found

| File | Defect |
|---|---|
| `components/ui/page-header.blade.php` | Does not declare an `actions` slot; callers using `<x-slot:actions>` on `demo/draws/index.blade.php`, `demo/draws/history.blade.php`, `demo/draws/certificate.blade.php`, `demo/member/dashboard.blade.php` lose their action buttons. |
| `components/ui/table.blade.php` | Does not declare a `head` slot; callers using `<x-slot:head>` in `demo/draws/history.blade.php`, `demo/member/contributions.blade.php`, `demo/member/group.blade.php`, `demo/member/receipts.blade.php` lose their `<thead>` row. |
| `components/ui/empty-state.blade.php` | Props are `title`/`description`/`actionLabel`; `ui-kit.blade.php`, `demo/placeholder.blade.php`, `demo/groups/show.blade.php`, `demo/members/show.blade.php` pass `message=` and `action-label=`, which are ignored. |
| `layouts/app.blade.php:23-28` | Dead `$groups` / `$selectedGroup` variables (topbar already builds its own group list from `DemoData::groups()`). |
| `demo/member/dashboard.blade.php` | Passes unsupported `:icon=` prop to `x-ui.page-header` (or duplicate `x-slot:actions`). |
| `demo/members/index.blade.php`, `demo/members/form.blade.php`, `demo/member/receipts.blade.php` | Duplicate `x-ui.page-header` elements / layout inconsistencies. |

## 4. Functional and Data Consistency Findings

- `config/app.php:41` defines `APP_DEMO` but the flag is never checked in code; demo mode is enforced by route middleware and session, not by config.
- `app/Http/Controllers/DemoPageController.php` exists but is dead / unrouted.
- `demo.audit.index` allows `treasurer` in middleware, but the sidebar menu only shows Audit log to `super_admin` and `group_admin`.
- `DemoData::globalSearch()` matches only member name and phone; requirement calls for group names, member IDs, and transaction references too.
- Decorative / non-working controls observed:
  - `demo/dashboard.blade.php:14-17`: static `Period` display ("Last 6 months"), no period selector.
  - `demo/reports/index.blade.php:30-40`: from/to date inputs do not filter `reportRows()`.
  - `demo/settings/index.blade.php`: language, notification, and SMS settings fields have no effect.
  - `demo/sms/index.blade.php`: only `$templates[0]` is loaded into Alpine; template selection does not work.
  - `demo/claims/index.blade.php`: static benefit rules.
  - `demo/contributions/index.blade.php`: hardcoded `requiredAmount: 1500`, penalties panel unfiltered.
  - `demo/groups/show.blade.php`: hardcoded `50.00 ETB` penalty and `3 days before due date`.
  - `demo/dashboard.blade.php`: group filter only affects late members, upcoming draws, and recent transactions — stats/charts remain global.
- `DemoData.php` internal inconsistencies:
  - `dashboardStats()` says 32 total members while `members()` has 6 and `groupMembers()` has 6 per group.
  - `recentTransactions()` and `recentActivities()` use April 2026 dates while the rest of the demo is December 2026; they reference nonexistent names (`Mulu Kebede`, `Samuel Tadesse`) and put `Hanna Girma` / `Dawit Bekele` in `Addis Unity Equb` although `members()` assigns them to `Mercy Idir`.
  - `fundSummary()` arithmetic conflict: `12,000 + 3,500 - 8,000 - 1,650 = 5,850` (matches balance), but `reportRows('fund')` says balance `24,500.00 ETB` → `18,500.00 ETB`; `financialOverviewChart()` says balance `15,500`.
  - `reportRows('payout')` has two 18,000 ETB payouts while `payouts()` has two rows on different dates.
  - `groupRounds()`, `memberHistory()`, and `receipt()` ignore their `$groupId` / `$memberId` / `$id` arguments for content.
  - `eligibleMembers()` uses IDs 5, 6, 7 for `Tigist Haile`, `Yonas Petros`, `Rahel Worku`, who do not exist in `members()` (IDs 5 and 6 are Dawit Bekele and Lulit Tesfaye).
- Ethiopian calendar: `resources/views/components/ui/ethiopian-date.blade.php` supplies demo Ethiopian date labels; no verified Gregorian↔Ethiopian conversion algorithm exists. These labels must be documented as demo labels, not verified conversions.

## 5. Security and Code Quality

- Positive: 0 raw `{!! !!}` HTML renders in views; 0 oversized SVG icons; 0 broken `route()` names; `@csrf` on forms; `DemoRoleAccess` protects role-scoped routes; no hardcoded API keys/secrets found in tracked files.
- `APP_DEMO` config flag unused; demo state (role, language) is session-based and intentionally not a production auth system.
- `DemoSearchController` returns JSON from static fake data, no DB queries.

## 6. Deployment Readiness

- `Dockerfile` bakes `.env` from `.env.demo.example` with `APP_URL=https://your-demo-domain.example` and hardcodes port 8080. Free hosts such as Render inject `PORT` and may inject `APP_KEY`/`APP_URL`; runtime handling is needed so the demo does not fail on port mismatch or missing key.
- No `/health` endpoint for container health checks.
- `.dockerignore` excludes `.env*` except `.env.demo.example`, `node_modules`, `vendor`, `tests`, logs, cache — appropriate.
- `.gitignore` excludes `.env`, `/vendor`, `/node_modules`, `/public/build`, `/public/hot`, `.phpunit.result.cache` — appropriate.

## 7. Baseline Verification (before this pass)

- `& "C:\php83\php.exe" artisan test`: **65 passed, 1448 assertions**.
- `npm run build`: succeeded, produced `public/build/assets/app-swQGHl6_.css` (60.29 kB) and `public/build/assets/app-s0jRESk_.js` (269.58 kB).
- Stale `public/hot` (which caused unstyled pages/oversized SVG) was removed; no Vite dev server was running.
- Local PHP server was not running at inspection time; responsive browser QA still to be executed.

## 8. Priority Remediation Plan

1. Align palette to exact design tokens (`#064E3B`, `#059669`, `#F5B91B`, `#F7F9F7`, `#17211D`, `#64748B`).
2. Fix Blade component slots/props and duplicate page headers.
3. Make decorative controls functional (global search scope, period/group filters, reports dates, SMS templates, settings demo controls, audit filter).
4. Reconcile `DemoData.php` fake datasets to a single coherent December 2026 story.
5. Harden Docker/Render deployment + `/health` route.
6. Real browser responsive QA at 360/390/430/768/1024/1366/1920 px with screenshots.
7. Full test/build verification, documentation, local commit, and exact GitHub/hosting instructions.
