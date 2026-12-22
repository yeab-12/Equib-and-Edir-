# Software Requirements Specification (SRS)
## Project: Equb & Idir Manager

**Version:** 1.0 (Draft)  
**Date:** 2026-12-19  
**Prepared by:** Development Team  
**Stack:** Laravel 11, PHP 8.2, MySQL, Blade, Tailwind CSS, Alpine.js

> **Implementation note (Stage 2):** The application is installed with **Laravel 13** instead of Laravel 11. Composer 2.9.5 blocks all Laravel 11 releases because of security advisories. Laravel 13.48.0 is the current stable version compatible with PHP 8.3. This does not change the functional requirements in this SRS.

---

## 1. Introduction

### 1.1 Purpose
Equb & Idir Manager is a web application that helps Ethiopian community groups manage:
- **Equb**: rotating savings groups where members contribute regularly and take turns receiving the pooled payout (often decided by lottery).
- **Idir**: community support funds where members pay regular fees and the group pays benefits for events such as death, illness, or weddings.

The system replaces paper notebooks and manual calculations with a secure, mobile-friendly, auditable system.

### 1.2 Goals
- Make contribution tracking, lottery draws, and payouts transparent and trustworthy.
- Reduce late/missed payments with reminders.
- Keep clear records for members, treasurers, and organizers.
- Support Ethiopian context: ETB currency, Ethiopian calendar, Amharic/English, phone-based login, SMS reminders.

### 1.3 Scope
In scope (v1):
- Multi-group management (Equb and Idir).
- Role-based access (Super Admin, Group Admin, Treasurer, Member).
- Member management, contributions/fees, penalties, receipts.
- Equb lottery draw and payout tracking.
- Idir claims, benefits, fund and expense tracking.
- SMS reminders/notifications (log driver + Ethiopian HTTP provider driver).
- Dashboards, reports (PDF/Excel), audit log.
- English and Amharic UI.

Out of scope (v1, possible later):
- Full mobile money payment collection (automatic Telebirr/CBE integration). v1 records payments manually with reference numbers.
- Native mobile apps (web is mobile-first responsive).
- Multi-tenant SaaS billing automation (v1 stores simple subscription fields only).

### 1.4 Definitions
| Term | Meaning |
|---|---|
| Equb | Rotating savings association. Members contribute each round; one member receives the pot each round. |
| Idir | Community mutual-aid fund for social events (often funerals) and support. |
| Round | One contribution cycle in an Equb. |
| Slot/Share | A member's participation unit in an Equb. One member may hold multiple slots. |
| Guarantor (Zemed) | A person who guarantees a member's obligations. |
| Payout | Money paid out to an Equb winner or as an Idir benefit/expense. |
| ETB | Ethiopian Birr currency. |

---

## 2. Users and Roles

### 2.1 Roles

| Role | Description | Main permissions |
|---|---|---|
| Super Admin | System owner/operator | Manage all groups and users, view system-wide reports, manage subscription/plan status, manage SMS settings/templates globally, view audit logs. |
| Group Admin (Organizer) | Owns/manages one or more groups | Create/manage own groups, configure settings, manage members, run/confirm draws, approve claims/expenses/penalty waivers, post announcements, view group reports. |
| Treasurer | Finance operator for a group | Record payments/expenses, upload receipts/proofs, view member balances and due lists. Cannot change group rules, cannot run/cancel draws, cannot approve claims. |
| Member | Group participant | View own profile, contributions, balance, penalties, draw results, payouts, announcements, and notices. Cannot see other members' private financial details except public group info (e.g., winner announcement) as configured. |

### 2.2 Access Rules
- Every route requires authentication except login/password reset/language switch (public).
- Authorization uses role + policy checks (spatie/laravel-permission + Laravel Policies).
- Group Admin/Treasurer/Member permissions are scoped to groups they belong to.
- Super Admin can access all groups.
- Members can only access their own records (own payments, own receipts, own claims).
- Sensitive actions are logged in the audit log.

---

## 3. Functional Requirements

### 3.1 Module A - Authentication and Security

| ID | Requirement | Priority |
|---|---|---|
| A1 | Users can log in using phone number (+251...) or email and password. | Must |
| A2 | Password reset via email or SMS OTP (OTP is optional/configurable). | Must |
| A3 | Registration/invite flow: Group Admin creates member accounts or invites by phone/email; member sets password. | Must |
| A4 | Role-based access control on every route and action. | Must |
| A5 | CSRF protection on all forms (Laravel default). | Must |
| A6 | Validation on all inputs (server-side). | Must |
| A7 | Rate limiting on login and OTP endpoints. | Must |
| A8 | Passwords hashed (bcrypt/argon via Laravel). | Must |
| A9 | Audit log for important actions: who, what, when, old value, new value, IP/user agent. | Must |
| A10 | Soft deletes for members and groups. Money records (contributions, payouts, expenses, claims) are never hard-deleted. | Must |
| A11 | Session timeout/logout and secure password rules. | Should |

### 3.2 Module B - Group Management

| ID | Requirement | Priority |
|---|---|---|
| B1 | Group Admin can create a group with type EQUB or IDIR. | Must |
| B2 | Equb settings: name, description, contribution amount, frequency (daily/weekly/bi-weekly/monthly), number of members/slots, start date, payout per round, late penalty (fixed or percent), grace days, draw method (random/fixed order/bidding-optional). | Must |
| B3 | Idir settings: name, description, monthly fee, joining fee, penalty rules, meeting date, benefit table. | Must |
| B4 | Benefit table defines event type and payout amount (e.g., death of member/spouse/child/parent). | Must |
| B5 | Group status: draft, active, completed, closed. | Must |
| B6 | Only valid status transitions allowed (e.g., draft -> active; active -> completed/closed). | Must |
| B7 | Group list/detail pages show key stats and settings. | Must |

### 3.3 Module C - Member Management

| ID | Requirement | Priority |
|---|---|---|
| C1 | Add/edit member: full name, phone, optional email, address, ID number (optional), photo, emergency contact, join date, status. | Must |
| C2 | Member status: active, inactive, left, suspended. | Must |
| C3 | A member can hold more than one slot/share in an Equb. | Must |
| C4 | Each Equb member/slot has a guarantor (zemed) with name, phone, relationship, ID/photo (optional). | Must |
| C5 | Member profile page shows guarantor, slots, payments, penalties, wins, balance. | Must |
| C6 | Import members from Excel/CSV with validation and an error report (row, field, reason). | Must |
| C7 | Idir: family members list per member (spouse, children, parents) with name, relationship, DOB/age optional. | Must |
| C8 | Global search by member name or phone. | Must |
| C9 | Soft delete members; keep history. | Must |

### 3.4 Module D - Contributions (Equb) and Fees (Idir)

| ID | Requirement | Priority |
|---|---|---|
| D1 | When an Equb group is activated, auto-generate contribution schedule for every round/slot. | Must |
| D2 | Record payment: member, slot/round, amount, method (cash, Telebirr, CBE Birr, bank transfer, other), reference number, date, receipt photo. | Must |
| D3 | Support partial payment and advance payment. | Must |
| D4 | Auto status per member per round: PAID, PARTIAL, LATE, UNPAID. | Must |
| D5 | Auto penalty when late (after grace days) based on group rules. | Must |
| D6 | Treasurer/Group Admin can waive a penalty with a reason (logged). | Must |
| D7 | Printable PDF receipt with unique receipt number and QR code. | Must |
| D8 | Member balance page: paid, due, penalties, history. | Must |
| D9 | Idir monthly fee tracking uses same payment/receipt model with Idir-specific schedule. | Must |

### 3.5 Module E - Lottery Draw (Equb)

| ID | Requirement | Priority |
|---|---|---|
| E1 | Group Admin can run a draw for a specific round. | Must |
| E2 | Eligible entries: slots fully paid for that round AND not yet won (configurable rule). | Must |
| E3 | Fair random selection uses PHP `random_int()`. | Must |
| E4 | Draw screen shows animation and works on phone and projector (large display). | Must |
| E5 | Save draw result permanently: round, winner slot/member, eligible list snapshot, timestamp, operator. | Must |
| E6 | Draw cannot be changed after confirmation. Only Group Admin can cancel with a reason; cancellation is logged and original record kept. | Must |
| E7 | Fixed-order option: admin sets winner order manually. | Must |
| E8 | After draw confirmation, create payout record (amount, status pending/paid, date, method, proof upload). | Must |
| E9 | Show winner history for the group. | Must |
| E10 | Send SMS to winner after confirmation. | Must |
| E11 | Edge cases: member leaves mid-cycle (slot marked inactive/excluded), replacement member takes slot with history preserved, group completes when all slots have won. | Must |

### 3.6 Module F - Idir Features

| ID | Requirement | Priority |
|---|---|---|
| F1 | Monthly fee tracking (schedule, payments, late/penalty). | Must |
| F2 | Claim/benefit request: member reports event (death, illness, wedding, etc.), uploads document, amount requested. | Must |
| F3 | Group Admin approves/rejects claim; decision logged with reason. | Must |
| F4 | Approved claim creates/links payout from fund based on benefit table (or adjusted amount with reason). | Must |
| F5 | Fund balance = total fees + donations - benefits paid - expenses paid. | Must |
| F6 | Expense tracking with category, amount, date, receipt photo, approval status. | Must |
| F7 | Meeting minutes and announcements. | Should |

### 3.7 Module G - SMS and Notifications

| ID | Requirement | Priority |
|---|---|---|
| G1 | `SmsService` with driver pattern: `log` driver (default) and Ethiopian HTTP provider driver (e.g., AfroMessage). | Must |
| G2 | SMS reminders scheduled: 3 days before due, on due day, when late. | Must |
| G3 | Event SMS: payment received, draw winner, payout sent, announcement. | Must |
| G4 | Editable SMS templates (English and Amharic) with placeholders `{name}`, `{amount}`, `{date}`, `{group}`, `{round}`. | Must |
| G5 | SMS log page: recipient, message, status, provider response, retries, failures. | Must |
| G6 | SMS sending uses queued jobs with retries/backoff. | Must |
| G7 | In-app notifications for key events. | Should |

### 3.8 Module H - Dashboard and Reports

| ID | Requirement | Priority |
|---|---|---|
| H1 | Admin dashboard: total members, collected this month, unpaid count, late list, upcoming draws, fund balance, charts. | Must |
| H2 | Member dashboard: my status, next due date, my wins, notices. | Must |
| H3 | Reports with filters and PDF/Excel export: collection report, unpaid/late report, penalty report, payout report, member statement, group summary, Idir fund report, audit log. | Must |
| H4 | Charts use Chart.js (collection trend, paid vs unpaid). | Must |

### 3.9 Module I - Extra Features

| ID | Requirement | Priority |
|---|---|---|
| I1 | Global search (member name or phone). | Must |
| I2 | Group announcements board. | Must |
| I3 | Daily automatic database backup command saved to storage. | Must |
| I4 | Super Admin subscription fields: plan, start date, expiry date, status (for selling as a service). | Must |
| I5 | Dark mode (optional). | Could |
| I6 | Clean, simple UI with big buttons, mobile-first. | Must |

---

## 4. Non-Functional Requirements

### 4.1 Security
- HTTPS in production (deployment guide).
- Password hashing, CSRF, XSS protection (Blade escaping), SQL injection protection (Eloquent/parameter binding).
- Rate limiting for login/OTP.
- Role/policy authorization on every action.
- File uploads validated (type, size), stored outside public web root where appropriate, served safely.
- No secrets in code; all keys in `.env`.
- Audit log for sensitive actions.

### 4.2 Performance
- Eager loading for list pages to avoid N+1 queries.
- Database indexes on foreign keys and common filters (group_id, member_id, status, due_date, phone).
- Pagination for large lists.
- Queue for SMS and heavy tasks.

### 4.3 Usability
- Mobile-first responsive layout.
- Simple English labels; Amharic translations available.
- Clear error messages and validation feedback.
- Big buttons for common actions (record payment, run draw).

### 4.4 Reliability & Data Integrity
- Money columns use `decimal(12,2)`.
- Foreign keys and unique constraints.
- Transactions for critical operations (record payment + update status + penalty, run/confirm draw, approve claim + payout).
- Soft deletes for groups/members; never hard-delete money records.
- Daily DB backup command.

### 4.5 Internationalization & Locale
- Laravel lang files for English (`en`) and Amharic (`am`).
- Language switcher in UI.
- Dates shown in Gregorian and Ethiopian calendar.
- Currency formatted as `1,500.00 ETB`.

### 4.6 Compatibility
- PHP 8.2+, MySQL 8.x (or compatible MariaDB).
- Works on modern mobile and desktop browsers.

---

## 5. Key Use Cases

### UC-01: Login
- **Actor:** Any user
- **Main flow:** User enters phone/email + password -> system validates -> redirects to role-appropriate dashboard.
- **Alternate:** Wrong password -> error and rate limit applies. Forgot password -> reset by email/OTP.

### UC-02: Create Equb Group
- **Actor:** Group Admin
- **Flow:** Create group (type EQUB) -> enter settings -> add members/slots -> activate group -> system generates rounds and contribution schedule.

### UC-03: Record Contribution Payment
- **Actor:** Treasurer / Group Admin
- **Flow:** Select group/member/round -> enter amount, method, reference, photo -> save -> system updates contribution status (PAID/PARTIAL), applies/clears late penalty as needed -> generates receipt -> logs audit -> optionally sends SMS.

### UC-04: Run Lottery Draw
- **Actor:** Group Admin
- **Flow:** Open round -> system shows eligible slots (paid, not won) -> admin starts draw -> animated random selection -> system records draw + eligible snapshot -> admin confirms -> system creates pending payout -> sends SMS to winner -> logs audit.
- **Alternate:** No eligible members -> show clear message. Cancel after confirm -> admin provides reason, system marks cancelled and logs (original record preserved).

### UC-05: Record Payout
- **Actor:** Treasurer / Group Admin
- **Flow:** Open pending payout -> enter payment date/method/reference/proof -> mark paid -> system updates status and logs audit.

### UC-06: Submit and Approve Idir Claim
- **Actor:** Member (submit), Group Admin (approve)
- **Flow:** Member submits claim with event type and document -> admin reviews -> approves/rejects with reason -> on approve system records benefit payout against fund and updates balances.

### UC-07: Send Scheduled SMS Reminders
- **Actor:** System (scheduler)
- **Flow:** Scheduler runs daily -> finds due/late contributions -> builds message from template -> queues SMS job -> job sends via configured driver -> logs result/retries.

### UC-08: View Reports
- **Actor:** Super Admin / Group Admin / Treasurer (scoped)
- **Flow:** Select report type and filters (group, date range, status) -> view table/chart -> export PDF or Excel.

---

## 6. Business Rules
- BR1: Money is stored as `decimal(12,2)` and displayed as `1,500.00 ETB`.
- BR2: A contribution is PAID when total paid >= due amount for the round/slot.
- BR3: Late penalty applies only after grace days and follows group setting (fixed or percent). Waiver requires reason and audit log.
- BR4: An Equb slot can win only once per cycle unless group rules explicitly reset (default: once).
- BR5: Random draw must use `random_int()` and must store the eligible list snapshot.
- BR6: Confirmed draw results are immutable; cancellation creates a logged cancellation record/state, not silent deletion.
- BR7: Fund balance (Idir) = fees collected + donations - benefits paid - approved/paid expenses.
- BR8: Money records are never hard-deleted.
- BR9: Members/groups are soft-deleted; historical records remain.
- BR10: Access is scoped to the user's group memberships/ownership unless Super Admin.

---

## 7. Assumptions and Constraints
- The app is used primarily on phones with intermittent internet; pages must be lightweight.
- SMS provider credentials may not be available during development; log driver must work fully.
- Ethiopian calendar conversion is approximate/algorithmic; the system stores Gregorian dates as the source of truth and displays Ethiopian dates alongside.
- Initial deployment may be on shared hosting; queue/scheduler must work with database driver and cron.

---

## 8. Acceptance Criteria (High Level)
- A Group Admin can create an Equb group, add members, activate it, record payments, run a fair draw, and record payout.
- A Group Admin can create an Idir group, track fees, record a claim, approve it, and see fund balance.
- Treasurer can record payments but cannot change rules or run draws.
- Member can log in and see only their own data.
- Late payments produce penalties per rules; waivers are logged.
- SMS reminders are queued and logged (log driver works in dev).
- PDF/Excel exports work for main reports.
- All important actions appear in audit log.
- `php artisan migrate:fresh --seed` and `php artisan test` pass.
