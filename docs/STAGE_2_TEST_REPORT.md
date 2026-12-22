# Stage 2 Test Report
## Project: Equb & Idir Manager

**Date:** 2026-12-19  
**Status:** ALL TESTS PASSED  
**Environment:** Windows 11, PHP 8.3.38, MySQL 8.0.44, Node.js 22.23.5

---

## 1. Tests executed

### A. Configuration clear

```cmd
"C:\php83\php.exe" artisan config:clear
```

Real output:

```text
 INFO Configuration cache cleared successfully.
```

### B. Database verification

```cmd
"C:\php83\php.exe" artisan db:show
```

Real output:

```text
 MySQL .. 8.0.44
 Connection .. mysql
 Database .. equb_manager
 Host .. 127.0.0.1
 Port .. 3306
 Username .. equb_app
 URL ..
 Open Connections .. 1
 Tables .. 0
```

### C. Migration

```cmd
"C:\php83\php.exe" artisan migrate
```

Real output:

```text
 INFO Preparing database.

 Creating migration table .. 560.07ms DONE

 INFO Running migrations.

 0001_01_01_000000_create_users_table .. 507.40ms DONE
 0001_01_01_000001_create_cache_table .. 195.56ms DONE
 0001_01_01_000002_create_jobs_table .. 230.01ms DONE
```

### D. Unit tests only

```cmd
"C:\php83\php.exe" artisan test --testsuite=Unit
```

Real output from the runner:

```json
{"tool":"phpunit","result":"passed","tests":8,"passed":8,"assertions":107,"duration_ms":98}
```

Covered:
- Gregorian → Ethiopian conversion
- Ethiopian → Gregorian conversion
- Round trips in common and leap years
- Pagume 5/6 day rule
- English and Amharic month names and formatting
- Phone number normalization

### E. Full test suite (final run)

```cmd
"C:\php83\php.exe" artisan test
```

Real output from the runner:

```json
{"tool":"phpunit","result":"passed","tests":47,"passed":47,"assertions":220,"duration_ms":8890}
```

The PHPUnit runner in this environment reports results as JSON. This is the exact real output shown after the final run.

### F. Frontend build

```cmd
npm install
```

Real output:

```text
up to date, audited 137 packages in 35s

40 packages are looking for funding
  run `npm fund` for details

found 0 vulnerabilities
```

```cmd
npm run build
```

Real output (shortened to the important lines):

```text
> build
> vite build

vite v8.4.4 building client environment for production...
✓ 4 modules transformed.
rendering chunks...
computing gzip size...
public/build/manifest.json             0.33 kB │ gzip:  0.16 kB
public/build/assets/app-v9q7bhhQ.css  35.82 kB │ gzip:  7.05 kB
public/build/assets/app-C8_ulbMM.js   53.70 kB │ gzip: 19.01 kB

✓ built in 32.63s
```

Build exit code check:

```cmd
npm run build *> $null; Write-Output "BUILD_EXIT_CODE=$LASTEXITCODE"
```

Result:

```text
BUILD_EXIT_CODE=0
```

---

## 2. What the tests prove

| Area | Proof |
|---|---|
| Application boot | `ApplicationBootTest` passes; app name and MySQL default config are correct |
| Database connectivity | `DatabaseConnectionTest` passes using `equb_manager_test` and `.env` credentials |
| Login by email | `AuthenticationTest::test_user_can_log_in_with_email` passes |
| Login by phone | `AuthenticationTest::test_user_can_log_in_with_local_phone_number` passes |
| Registration with phone | `AuthenticationTest` and Breeze `RegistrationTest` pass |
| Password hashing | `Hash::check()` assertion passes |
| Password reset | `Notification::assertSentTo(ResetPassword::class)` passes |
| Guest protection | Guest dashboard redirect test passes |
| Logout | Logout test passes |
| Language switcher | `LanguageSwitcherTest` passes on login page; Amharic renders `ግባ`; invalid locale rejected |
| Ethiopian dates | `EthiopianDateTest` passes all conversion and formatting tests |
| Required packages | `PackageIntegrationTest` passes; all providers registered; DomPDF generates a real `%PDF` file |
| Frontend assets | Vite build succeeds with exit code 0 |

---

## 3. PHPUnit configuration

`phpunit.xml` contains:

```xml
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_DATABASE" value="equb_manager_test"/>
```

It does **not** contain a database password. The username and password are read from `.env`, which you control. The test database uses the same `equb_app` user as the development database.

---

## 4. Final result

```text
47 tests passed
220 assertions
0 failures
0 errors
```

Stage 2 tests are complete and passing.
