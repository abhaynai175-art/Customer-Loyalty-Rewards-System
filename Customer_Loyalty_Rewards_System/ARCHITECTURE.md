# Architecture

## Stack
- PHP 8.1+: server-side application logic and session authentication.
- MySQL: relational storage and transactions.
- HTML/CSS: responsive interface.
- JavaScript: small client-side usability enhancements.
- XAMPP: local Apache/MySQL environment.

## Main flow
Customer -> Login/Register -> Enter QR token -> Server hashes token -> MySQL transaction locks QR row -> Verify unused -> Random coin allocation -> Update QR, wallet, transaction log -> Customer wallet.

Admin -> Dashboard -> Manage products / generate QR tokens / set coin range / manage rewards -> Monitor claims and redemptions.

## Data model
- `admins`: administrator credentials.
- `customers`: customer accounts.
- `products`: factory products.
- `qr_codes`: unique hashed token, associated product, claim status and claimant.
- `wallets`: one balance per customer.
- `coin_transactions`: immutable credit/debit ledger.
- `rewards`: redeemable voucher/discount catalog.
- `redemptions`: issued voucher records.
- `fraud_logs`: invalid and reused token attempts.

## ER diagram
```mermaid
erDiagram
  CUSTOMERS ||--|| WALLETS : owns
  CUSTOMERS ||--o{ QR_CODES : claims
  PRODUCTS ||--o{ QR_CODES : packaged_as
  CUSTOMERS ||--o{ COIN_TRANSACTIONS : has
  CUSTOMERS ||--o{ REDEMPTIONS : redeems
  REWARDS ||--o{ REDEMPTIONS : issues
  ADMINS ||--o{ PRODUCTS : manages
  ADMINS ||--o{ REWARDS : manages
```

## Important decisions
- Only token hashes are persisted.
- QR claim is transactional and locks the QR record.
- Random allocation happens on the server, not in browser JavaScript.
- Voucher redemption is transactional and locks the wallet row.
- QR codes do not expire; they transition from unused to used.
