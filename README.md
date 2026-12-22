# Equb & Idir Manager (Demo)

Equb & Idir Manager is a Laravel demo for Ethiopian Equb and Idir groups. This version is **frontend-first** and uses **fake demo data only** from `app/Support/DemoData.php`.

## What works now (demo)

- Demo role switcher: Super Admin, Group Admin, Treasurer, Member
- Dashboard, Groups, Members, Contributions, Payouts, Reports
- Idir claims, Expenses, SMS templates/log, Announcements
- Lottery draw screen with animation, confirm/cancel (fake), history, printable certificate
- Member screens: dashboard, my contributions, my receipts, my group, my profile
- English and Amharic language switch
- Custom 403/404/419/500 pages
- Mobile-first layout (tested at 360px width)

## Important limits

- No real database is connected for the demo screens.
- No real payments, SMS, PDF/Excel export, or authentication-backed production workflow.
- Save/delete actions show demo success messages only.
- Do not use real secrets in this repo.

## Local run (Windows CMD)

```cmd
cd /d E:\equb-manager
C:\php83\php.exe -v
composer install
copy .env.demo.example .env
C:\php83\php.exe artisan key:generate
npm install
npm run build
C:\php83\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Open: `http://127.0.0.1:8000/demo/dashboard`

## Demo role URLs

- Super Admin / Group Admin / Treasurer dashboard: `http://127.0.0.1:8000/demo/dashboard`
- Groups: `http://127.0.0.1:8000/demo/groups`
- Members: `http://127.0.0.1:8000/demo/members`
- Contributions: `http://127.0.0.1:8000/demo/contributions`
- Draws: `http://127.0.0.1:8000/demo/draws`
- Member portal (switch role to Member): `http://127.0.0.1:8000/demo/my-contributions`
- Member receipts: `http://127.0.0.1:8000/demo/my-receipts`
- Member group: `http://127.0.0.1:8000/demo/my-group`
- Member profile: `http://127.0.0.1:8000/demo/my-profile`
- UI kit: `http://127.0.0.1:8000/ui-kit`

Role switch route: `http://127.0.0.1:8000/demo/role/{role}` (`super_admin`, `group_admin`, `treasurer`, `member`)

## Tests

```cmd
cd /d E:\equb-manager
C:\php83\php.exe artisan test
npm run build
```

## Deploy demo

See `docs/DEPLOY_DEMO.md`.
