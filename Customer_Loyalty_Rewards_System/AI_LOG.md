# AI Development Log

> Update this file with the actual prompts you use and what you verify. The entries below are a starter record/template; do not claim an AI interaction happened if it did not.

## Key prompts / interactions
1. "Design a PHP and MySQL loyalty rewards system for boxed factory products."
2. "Create a normalized schema for customers, admins, products, QR tokens, wallets, coin transactions, rewards, redemptions, and fraud logs."
3. "Implement secure customer registration and login using password hashing."
4. "Generate unpredictable one-time QR tokens using cryptographically secure random bytes."
5. "Implement QR claiming in a transaction so concurrent requests cannot claim the same code twice."
6. "Allocate a random integer coin reward using a configurable minimum and maximum."
7. "Implement atomic voucher redemption with a balance check and coin deduction."
8. "Create an admin dashboard to manage products, QR batches, reward range, and rewards."
9. "Write a manual test plan covering duplicate claims, invalid tokens, and insufficient balance."

## Mistakes / review items to validate
1. **Potential mistake: storing raw QR tokens.** The implementation stores only SHA-256 token hashes. Review `includes/helpers.php` and `admin/qr_codes.php`; plaintext is shown only once at generation time.
2. **Potential mistake: duplicate concurrent claims.** The claim endpoint locks the QR row with `SELECT ... FOR UPDATE` and updates it inside a transaction. Verify using two simultaneous requests against the same token.
3. **Potential mistake: trusting a client-provided coin amount.** The claim form sends only the token; coin allocation is performed server-side with `random_int()`.
4. **Potential mistake: allowing negative/double spending.** Redemption locks the wallet row and checks balance before deducting coins.

## Required student update
Add 5–10 real prompts from your own development sessions, describe at least two mistakes you personally noticed, and record how you tested each correction.
