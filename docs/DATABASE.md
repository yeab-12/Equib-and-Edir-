# Database Design
## Project: Equb & Idir Manager

**Version:** 1.0 (Draft)  
**Date:** 2026-12-19  
**DB:** MySQL 8.x  
**Money type:** `decimal(12,2)`  
**Dates source of truth:** Gregorian (`date` / `datetime` columns). Ethiopian date is calculated for display.

---

## 1. Conventions

- Primary keys: `id` bigint unsigned auto-increment.
- Foreign keys: constrained, with sensible `onDelete` (`cascade` for child config rows, `restrict`/`null` for money/history references as noted).
- Timestamps: `created_at`, `updated_at` on all tables.
- Soft deletes: `deleted_at` on `groups`, `members`, `users` (optional but useful), and other non-money master data. **No soft/hard delete for money records** (`contributions`, `payouts`, `penalties`, `expenses`, `idir_claims` payouts/financial rows).
- Money: `decimal(12,2)`; never float.
- Indexes: all FKs, plus status/date/phone/search columns used in filters.
- Unique constraints: prevent duplicate payments/receipts/draws per round where applicable.
- Audit: important changes recorded in `audit_logs` (model events + explicit service logging for critical actions).

---

## 2. Entity Relationship Summary

- `users` 1---* `group_user` *---1 `groups` (a user can belong to many groups with a role/context).
- `groups` 1---1 `equb_settings` (for EQUB groups).
- `groups` 1---1 `idir_settings` (for IDIR groups).
- `groups` 1---* `members`.
- `members` 1---* `member_slots` (Equb shares; Idir members may have 0 or 1 default slot record if needed, but slots are mainly for Equb).
- `member_slots` 1---1/1---* `guarantors` (one active guarantor per slot; history allowed).
- `members` 1---* `family_members` (Idir).
- `groups` 1---* `rounds` (Equb rounds / Idir periods).
- `rounds` 1---* `contributions` (expected/paid records per slot/member).
- `contributions` 1---* `penalties`.
- `rounds` 1---* `draws` (normally 1 confirmed draw per round).
- `draws` 1---* `draw_entries` (eligible snapshot).
- `draws` 1---1 `payouts` (winner payout) / `payouts` may also link to `idir_claims`.
- `groups` 1---* `idir_claims`, `expenses`, `announcements`, `sms_templates`, `sms_logs`.
- `users` 1---* `audit_logs` (actor).

---

## 3. Tables

### 3.1 `users`
Authentication accounts.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(100) | Full name |
| phone | varchar(20) | Unique, nullable? preferably required for local users; normalize +251 format |
| email | varchar(150) | Unique, nullable |
| phone_verified_at | timestamp nullable | |
| email_verified_at | timestamp nullable | |
| password | varchar | Hashed |
| preferred_language | varchar(5) | `en` or `am`, default `en` |
| is_active | boolean | default true |
| last_login_at | timestamp nullable | |
| remember_token | varchar nullable | |
| deleted_at | timestamp nullable | Soft delete |
| timestamps | | |

Indexes: unique(`phone`), unique(`email`), index(`is_active`).

Notes: Roles/permissions via Spatie tables (`roles`, `permissions`, `model_has_roles`, etc.).

### 3.2 Spatie permission tables
Standard tables created by `spatie/laravel-permission` migration:
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`.

Planned roles: `super-admin`, `group-admin`, `treasurer`, `member`.

### 3.3 `groups`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| created_by | fk users.id | Group Admin/creator |
| name | varchar(150) | |
| type | enum('EQUB','IDIR') | |
| description | text nullable | |
| status | enum('draft','active','completed','closed') | default draft |
| start_date | date nullable | |
| end_date | date nullable | |
| timezone | varchar(50) | default `Africa/Addis_Ababa` |
| currency | varchar(3) | default `ETB` |
| deleted_at | timestamp nullable | |
| timestamps | | |

Indexes: index(`type`), index(`status`), index(`created_by`).

### 3.4 `group_user`
Membership/assignment of users to groups.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | cascade on delete |
| user_id | fk users.id | cascade on delete |
| role_in_group | enum('group-admin','treasurer','member') | group-level role |
| joined_at | date nullable | |
| is_active | boolean | default true |
| timestamps | | |

Unique: unique(`group_id`,`user_id`,`role_in_group`) or unique(`group_id`,`user_id`) depending on final rule (prefer one role per group per user initially).  
Indexes: index(`user_id`), index(`group_id`,`role_in_group`).

### 3.5 `equb_settings`
One-to-one for EQUB groups.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id unique | cascade |
| contribution_amount | decimal(12,2) | amount per slot per round |
| frequency | enum('daily','weekly','biweekly','monthly') | |
| total_slots | unsigned smallint | number of slots/rounds |
| payout_amount | decimal(12,2) | usually amount * total_slots (stored explicitly) |
| late_penalty_type | enum('fixed','percent','none') | default none |
| late_penalty_value | decimal(12,2) | fixed amount or percent value |
| grace_days | unsigned tinyint | default 0 |
| draw_method | enum('random','fixed_order') | bidding optional later |
| eligibility_rule | json nullable | e.g. must_be_paid, allow_partial etc. |
| allow_partial_payment | boolean | default true |
| allow_advance_payment | boolean | default true |
| timestamps | | |

### 3.6 `idir_settings`
One-to-one for IDIR groups.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id unique | cascade |
| monthly_fee | decimal(12,2) | |
| joining_fee | decimal(12,2) | default 0 |
| late_penalty_type | enum('fixed','percent','none') | |
| late_penalty_value | decimal(12,2) | |
| grace_days | unsigned tinyint | default 0 |
| meeting_day | unsigned tinyint nullable | day of month |
| meeting_schedule_note | varchar(255) nullable | |
| timestamps | | |

### 3.7 `benefit_rules` (Idir)
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | cascade |
| event_type | varchar(100) | e.g. `death_member`, `death_spouse`, `death_child`, `death_parent`, `illness`, `wedding` |
| label | varchar(150) | display label (English default) |
| label_am | varchar(150) nullable | Amharic label |
| amount | decimal(12,2) | benefit amount |
| is_active | boolean | default true |
| timestamps | | |

Indexes: index(`group_id`,`is_active`), unique(`group_id`,`event_type`).

### 3.8 `members`
Group member profile (business record). May link to a `users` login account.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | restrict/cascade carefully; use soft delete on group |
| user_id | fk users.id nullable | linked login account |
| full_name | varchar(150) | |
| phone | varchar(20) | required |
| email | varchar(150) nullable | |
| address | varchar(255) nullable | |
| national_id_number | varchar(50) nullable | |
| photo_path | varchar(255) nullable | |
| emergency_contact_name | varchar(150) nullable | |
| emergency_contact_phone | varchar(20) nullable | |
| join_date | date | |
| status | enum('active','inactive','left','suspended') | default active |
| notes | text nullable | |
| deleted_at | timestamp nullable | |
| timestamps | | |

Indexes: index(`group_id`,`status`), index(`phone`), index(`full_name`), unique(`group_id`,`phone`) (optional, configurable). 

### 3.9 `member_slots` (Equb shares)
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| member_id | fk members.id | |
| slot_number | unsigned smallint | 1..N within group |
| status | enum('active','inactive','replaced','completed') | default active |
| replaced_by_slot_id | fk member_slots.id nullable | for replacement tracking |
| joined_at | date nullable | |
| left_at | date nullable | |
| timestamps | | |

Unique: unique(`group_id`,`slot_number`).  
Indexes: index(`member_id`), index(`group_id`,`status`).

### 3.10 `guarantors`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| member_slot_id | fk member_slots.id | cascade |
| full_name | varchar(150) | |
| phone | varchar(20) | |
| relationship | varchar(100) nullable | |
| national_id_number | varchar(50) nullable | |
| photo_path | varchar(255) nullable | |
| address | varchar(255) nullable | |
| is_active | boolean | default true |
| timestamps | | |

Indexes: index(`member_slot_id`,`is_active`).

### 3.11 `family_members` (Idir)
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| member_id | fk members.id | cascade |
| full_name | varchar(150) | |
| relationship | enum('spouse','child','parent','other') | |
| date_of_birth | date nullable | |
| notes | varchar(255) nullable | |
| timestamps | | |

Indexes: index(`member_id`,`relationship`).

### 3.12 `rounds`
Represents an Equb round or Idir monthly period.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| round_number | unsigned smallint | sequence within group |
| title | varchar(100) nullable | e.g. "Round 1", "Hidar 2018" |
| due_date | date | |
| equb_draw_date | date nullable | optional planned draw date |
| status | enum('pending','open','closed','drawn','cancelled') | |
| notes | text nullable | |
| timestamps | | |

Unique: unique(`group_id`,`round_number`).  
Indexes: index(`group_id`,`status`), index(`due_date`).

### 3.13 `contributions`
One row per slot/member per round (schedule + payment status).

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| round_id | fk rounds.id | |
| member_id | fk members.id | |
| member_slot_id | fk member_slots.id nullable | required for Equb |
| amount_due | decimal(12,2) | |
| amount_paid | decimal(12,2) | default 0 |
| status | enum('unpaid','partial','paid','late') | default unpaid |
| due_date | date | denormalized for fast queries |
| paid_at | datetime nullable | when fully paid |
| last_payment_at | datetime nullable | |
| payment_method | enum('cash','telebirr','cbe_birr','bank_transfer','other') nullable | last/main method |
| reference_number | varchar(100) nullable | last/main reference |
| receipt_number | varchar(50) nullable unique | generated on full/first receipt as needed |
| receipt_photo_path | varchar(255) nullable | |
| recorded_by | fk users.id nullable | |
| notes | text nullable | |
| timestamps | | |

Unique: unique(`round_id`,`member_slot_id`) for Equb; unique(`round_id`,`member_id`) for Idir (handle with nullable slot).  
Indexes: index(`group_id`,`status`), index(`member_id`,`status`), index(`due_date`,`status`).

### 3.14 `contribution_payments` (payment ledger)
Supports partial/advance/multiple payments.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| contribution_id | fk contributions.id | restrict delete |
| group_id | fk groups.id | |
| member_id | fk members.id | |
| amount | decimal(12,2) | |
| payment_date | date | |
| method | enum('cash','telebirr','cbe_birr','bank_transfer','other') | |
| reference_number | varchar(100) nullable | |
| receipt_number | varchar(50) unique | |
| receipt_photo_path | varchar(255) nullable | |
| recorded_by | fk users.id | |
| notes | text nullable | |
| timestamps | | |

Indexes: index(`contribution_id`), index(`group_id`,`payment_date`), index(`member_id`).

### 3.15 `penalties`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| contribution_id | fk contributions.id | restrict |
| member_id | fk members.id | |
| amount | decimal(12,2) | |
| reason | varchar(255) | e.g. "Late payment" |
| status | enum('pending','paid','waived') | default pending |
| applied_at | datetime | |
| waived_at | datetime nullable | |
| waived_by | fk users.id nullable | |
| waiver_reason | text nullable | |
| timestamps | | |

Indexes: index(`group_id`,`status`), index(`member_id`,`status`), unique(`contribution_id`,`reason`,`status`) optional guard against duplicates.

### 3.16 `draws`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| round_id | fk rounds.id | |
| draw_method | enum('random','fixed_order') | snapshot |
| status | enum('pending_confirmation','confirmed','cancelled') | |
| winner_member_id | fk members.id nullable | |
| winner_slot_id | fk member_slots.id nullable | |
| eligible_count | unsigned smallint | |
| eligible_snapshot | json | list of eligible slot/member IDs at draw time |
| conducted_by | fk users.id | |
| conducted_at | datetime | |
| confirmed_at | datetime nullable | |
| cancelled_at | datetime nullable | |
| cancelled_by | fk users.id nullable | |
| cancel_reason | text nullable | |
| random_seed_info | varchar(255) nullable | optional metadata (not secret) |
| timestamps | | |

Unique: unique(`round_id`,`status`) not enough; enforce one confirmed draw per round in app logic + partial/unique strategy (e.g. unique `round_id` where status confirmed via generated column or app transaction).  
Indexes: index(`group_id`,`status`), index(`round_id`).

### 3.17 `draw_entries`
Snapshot of eligible entries for a draw.

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| draw_id | fk draws.id | cascade |
| member_id | fk members.id | |
| member_slot_id | fk member_slots.id nullable | |
| is_winner | boolean | default false |
| timestamps | | |

Indexes: index(`draw_id`), unique(`draw_id`,`member_slot_id`).

### 3.18 `payouts`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| type | enum('equb_winner','idir_benefit','other') | |
| round_id | fk rounds.id nullable | Equb |
| draw_id | fk draws.id nullable | Equb |
| member_id | fk members.id nullable | recipient/beneficiary |
| idir_claim_id | fk idir_claims.id nullable | Idir |
| amount | decimal(12,2) | |
| status | enum('pending','paid','cancelled') | default pending |
| scheduled_date | date nullable | |
| paid_date | date nullable | |
| payment_method | enum('cash','telebirr','cbe_birr','bank_transfer','other') nullable | |
| reference_number | varchar(100) nullable | |
| proof_photo_path | varchar(255) nullable | |
| recorded_by | fk users.id nullable | |
| notes | text nullable | |
| timestamps | | |

Indexes: index(`group_id`,`status`), index(`member_id`), index(`draw_id`), index(`idir_claim_id`).

### 3.19 `idir_claims`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| member_id | fk members.id | |
| benefit_rule_id | fk benefit_rules.id nullable | |
| event_type | varchar(100) | |
| title | varchar(150) | |
| description | text nullable | |
| amount_requested | decimal(12,2) | |
| amount_approved | decimal(12,2) nullable | |
| status | enum('submitted','under_review','approved','rejected','paid') | default submitted |
| document_path | varchar(255) nullable | |
| submitted_at | datetime | |
| reviewed_by | fk users.id nullable | |
| reviewed_at | datetime nullable | |
| decision_reason | text nullable | |
| timestamps | | |

Indexes: index(`group_id`,`status`), index(`member_id`,`status`).

### 3.20 `expenses` (Idir/general group expenses)
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| category | varchar(100) | e.g. supplies, hall, transport |
| description | text nullable | |
| amount | decimal(12,2) | |
| expense_date | date | |
| receipt_photo_path | varchar(255) nullable | |
| status | enum('pending','approved','paid','rejected') | default pending |
| recorded_by | fk users.id | |
| approved_by | fk users.id nullable | |
| approved_at | datetime nullable | |
| timestamps | | |

Indexes: index(`group_id`,`status`), index(`expense_date`).

### 3.21 `announcements`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id | |
| title | varchar(150) | |
| body | text | |
| audience | enum('all_members','admins','treasurers','members') | default all_members |
| published_at | datetime nullable | |
| created_by | fk users.id | |
| is_pinned | boolean | default false |
| timestamps | | |

Indexes: index(`group_id`,`published_at`).

### 3.22 `sms_templates`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id nullable | null = global template |
| key | varchar(100) | e.g. `reminder_before_due`, `due_today`, `late`, `payment_received`, `draw_winner`, `payout_sent`, `announcement` |
| language | varchar(5) | `en` or `am` |
| name | varchar(150) | |
| body | text | placeholders: `{name} {amount} {date} {group} {round}` |
| is_active | boolean | default true |
| timestamps | | |

Unique: unique(`group_id`,`key`,`language`).  
Indexes: index(`key`,`language`).

### 3.23 `sms_logs`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id nullable | |
| member_id | fk members.id nullable | |
| to_phone | varchar(20) | |
| template_key | varchar(100) nullable | |
| message | text | |
| status | enum('queued','sent','failed') | default queued |
| provider | varchar(50) | e.g. log, afromessage |
| provider_message_id | varchar(100) nullable | |
| provider_response | json nullable | |
| error_message | text nullable | |
| attempts | unsigned tinyint | default 0 |
| sent_at | datetime nullable | |
| timestamps | | |

Indexes: index(`group_id`,`status`), index(`to_phone`), index(`created_at`).

### 3.24 `notifications` (Laravel built-in)
Standard Laravel notifications table (`uuid id`, `type`, `notifiable`, `data`, `read_at`, timestamps) if database notifications are used.

### 3.25 `audit_logs`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id nullable | |
| user_id | fk users.id nullable | actor |
| action | varchar(100) | e.g. `created`, `updated`, `deleted`, `payment.recorded`, `draw.confirmed`, `penalty.waived` |
| auditable_type | varchar(150) | model class |
| auditable_id | bigint unsigned | model id |
| old_values | json nullable | |
| new_values | json nullable | |
| ip_address | varchar(45) nullable | |
| user_agent | varchar(255) nullable | |
| created_at | timestamp | immutable event time |
| updated_at | timestamp nullable | optional |

Indexes: index(`group_id`,`created_at`), index(`auditable_type`,`auditable_id`), index(`user_id`).

### 3.26 `subscriptions`
Simple subscription tracking for Super Admin (service mode).

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| group_id | fk groups.id nullable | subscription can be per group or per account |
| plan_name | varchar(100) | |
| starts_at | date | |
| expires_at | date | |
| status | enum('active','expired','cancelled','trial') | |
| amount | decimal(12,2) nullable | |
| notes | text nullable | |
| timestamps | | |

Indexes: index(`status`,`expires_at`), index(`group_id`).

### 3.27 `jobs`, `failed_jobs`, `job_batches` (Laravel built-in)
Standard Laravel queue tables (database driver).

### 3.28 `personal_access_tokens`, `password_reset_tokens`, `sessions`
Standard Laravel/Breeze tables as needed.

---

## 4. Key Constraints and Rules

1. **No hard delete for money records**: `contributions`, `contribution_payments`, `penalties`, `payouts`, `expenses`, `idir_claims` have no soft delete; corrections use reversal/adjustment records or audited status changes.
2. **Confirmed draw immutability**: confirmed draw rows are not edited; cancellation sets status/cancel fields and is logged.
3. **One confirmed draw per round**: enforced by transaction + application check; consider DB unique guard.
4. **Unique receipt numbers**: `receipt_number` unique in `contribution_payments` (and/or `contributions`).
5. **Money precision**: all money columns `decimal(12,2)`.
6. **Phone normalization**: store phones in consistent `+251...` format.

---

## 5. Main Indexes (Performance)

- `members`: (`group_id`, `status`), (`phone`), (`full_name`).
- `contributions`: (`group_id`, `status`), (`member_id`, `status`), (`round_id`, `member_slot_id` unique), (`due_date`).
- `draws`: (`group_id`, `status`), (`round_id`).
- `payouts`: (`group_id`, `status`), (`member_id`).
- `sms_logs`: (`status`, `created_at`), (`group_id`).
- `audit_logs`: (`auditable_type`, `auditable_id`), (`group_id`, `created_at`).

---

## 6. Migration Order (planned)

1. Laravel default tables (users, cache, jobs).
2. Spatie permission tables.
3. groups, group_user, equb_settings, idir_settings, benefit_rules.
4. members, member_slots, guarantors, family_members.
5. rounds, contributions, contribution_payments, penalties.
6. draws, draw_entries, payouts.
7. idir_claims, expenses.
8. announcements, sms_templates, sms_logs.
9. audit_logs, subscriptions.
10. notifications (if used).

This order respects foreign key dependencies.
