# Smart City — ki ki fix hoyeche

1. **500 error / crash** — PHP 8.1+ e mysqli exception chhore. Invalid input (lomba phone, date khali, citizen 0 ...) dile page crash korto. `php/db_connect.php` e `mysqli_report(MYSQLI_REPORT_OFF)` dewa hoyeche, ekhon page nijei error message dekhay.
2. **Server-side validation nei** — sob page e ekhon check: required field, length, email/phone format, date valid, status whitelist, hours 0-24, amount > 0. (config.php te helper function)
3. **Citizen delete korle payment + complaint chupchap muche jeto** (ON DELETE CASCADE). Ekhon RESTRICT — related record thakle delete hobe na.
4. **Duplicate** — ward number ar citizen email ekhon UNIQUE.
5. **GET diye delete** (wards, services) — ekhon POST + CSRF form.
6. **Admin notification "Mark Read"** GET theke POST + CSRF.
7. **Login brute-force** — admin login-er lock chhilo session-based (cookie muchle bypass), citizen login-e kono lock chhilo na. Ekhon database-based IP throttle (5 bhul = 10 min block). `php/throttle.php` + `login_attempts` table.
8. **Error info leak** — DB error / connection error ar user ke dekhay na, error log e jay.
9. Complaint status notification e ekhon complaint # thake.
10. `test.php` remove kora hoyeche; Chart.js version pin kora hoyeche (@4.4.1).

## Install
- Notun install: `smart_city.sql` import koro (age-r database muche dey!).
- Age-r database rakhte chaile: `migrate_fixes.sql` import koro.
