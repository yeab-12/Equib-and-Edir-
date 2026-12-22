# Deploy Demo (Free / Simple)

This demo uses fake data from `app/Support/DemoData.php`. It does **not** need a real production database.

## Option A: Local demo (Windows CMD)

```cmd
cd /d E:\equb-manager
copy .env.demo.example .env
C:\php83\php.exe artisan key:generate --force
composer install
npm ci
npm run build
C:\php83\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000/demo/dashboard`.

## Option B: Docker (Render/Railway/Fly.io style)

Build:

```cmd
cd /d E:\equb-manager
docker build -t equb-idir-demo .
```

Run locally:

```cmd
docker run --rm -p 8080:8080 equb-idir-demo
```

Open `http://127.0.0.1:8080/demo/dashboard`.

## Environment

Use `.env.demo.example` values. Important:

- `APP_DEMO=true`
- `APP_DEBUG=false`
- `APP_ENV=production`
- set a real `APP_URL` for your host
- generate `APP_KEY` during build/deploy
- no real DB password or API secrets are required

## Notes

- Demo routes are public demo screens with a session role switcher.
- Do not commit `.env` or any real secret.
- Before Phase B (real backend), add auth, DB migrations, permissions, and real data handling.
