# Customer Loyalty Rewards System

A PHP + MySQL loyalty application for a factory that sells products in boxes. Each box has a unique QR token. Customers register, log in, claim a box code once, receive randomly allocated coins, and redeem coins for vouchers. Admins manage products, generate QR codes, rewards, and monitor claims.

## Requirements
- PHP 8.1+
- MySQL 8+ (or compatible MariaDB)
- XAMPP (Apache + MySQL)
- Browser

## Setup (XAMPP)
1. Copy this folder into `C:\xampp\htdocs\Customer_Loyalty_Rewards_System`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Create/import database by importing `database/loyalty_system.sql`.
5. Edit `config/config.php` if your MySQL username/password differs. Default XAMPP is `root` with blank password.
6. Open `http://localhost/Customer_Loyalty_Rewards_System/`.

## Demo admin
- Email: `admin@example.com`
- Password: `password`

Change the demo password immediately for any real deployment. This starter uses a seeded demo admin account.

## Customer flow
1. Register and log in.
2. Open **Claim Coins** and enter the QR code token (manual entry is included for local testing).
3. A valid unused token is claimed once. The server randomly allocates coins within the admin-configured range.
4. View wallet and transaction history.
5. Redeem a reward when the balance is sufficient; a voucher is generated.

## Admin flow
Log in with the demo admin account. Manage products, create QR tokens, set random coin range, create rewards, and review claims/redemptions.

## Security notes
- Passwords use `password_hash()` / `password_verify()`.
- QR tokens are generated with `random_bytes()` and only SHA-256 hashes are stored.
- QR claims and redemptions use database transactions and row locks to prevent duplicate use / double spending.
- QR codes do not expire in this assignment; a token can only be used once.
- For physical packaging, print the plaintext token as a QR code and place it under a scratch-off/sealed label. This reduces the chance of someone photographing a code before purchase.
- This project is an educational starter, not a production-audited system. Add HTTPS, rate limiting, CSRF protections, backups, and stronger operational controls before production.

## QR generation
The admin page displays generated tokens as text. Use a QR encoder to convert each token into a QR image for printing. For an offline demo, customers can paste/type the token. Do not store plaintext tokens in the database.

## Test
See `TEST_PLAN.md`. Tests are manual and must be run on the local machine; no test result is claimed here.
