# Assumptions

1. Every physical product box receives one unique QR token.
2. A customer must create an account and log in before claiming a token.
3. A QR token is valid indefinitely until successfully claimed; QR tokens never expire.
4. Each QR token can be claimed exactly once, by one customer.
5. Coins are assigned randomly after a successful claim, using PHP `random_int()` between admin-configured minimum and maximum values (inclusive).
6. The factory owner/admin controls products, QR token batches, coin range, and rewards.
7. Coins are integer values; fractional coins are not supported.
8. Customers redeem coins for vouchers/discounts listed by the admin.
9. Voucher expiry is separate from QR expiry. The demo stores an optional reward validity duration, but does not implement third-party checkout integration.
10. For this educational implementation, a customer proves purchase by possessing the unique token printed inside/on the box. A scratch-off/sealed label is recommended.
11. A copied QR code that is stolen before the legitimate customer claims it cannot be distinguished from the genuine first scan. Physical tamper-evident packaging is therefore an operational requirement.
12. Admin accounts are created by database seeding; public admin registration is not provided.
13. The application is designed for a single factory/brand and one MySQL database.
14. Email/SMS OTP, payment gateway, point-of-sale integration, and automatic QR image rendering are outside this starter scope.
