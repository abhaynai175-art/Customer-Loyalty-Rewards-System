# Manual Test Plan

Run these tests locally after importing the database. Record actual results and screenshots before submission.

| # | Test | Steps | Expected result |
|---|---|---|---|
| 1 | Customer registration | Register with a new email | Account and wallet are created |
| 2 | Duplicate registration | Register again with same email | Clear validation error |
| 3 | Login | Enter correct credentials | Customer dashboard opens |
| 4 | Invalid login | Enter wrong password | Login rejected |
| 5 | Valid QR claim | Admin generates token; customer claims it | Token marked used; random coins credited |
| 6 | Reused QR | Claim same token again | Claim rejected; fraud attempt logged |
| 7 | Invalid QR | Enter random token | Claim rejected; fraud attempt logged |
| 8 | Random allocation | Claim several unique tokens | Each credit is within configured inclusive range |
| 9 | Insufficient balance | Redeem reward costing more than balance | Redemption rejected; balance unchanged |
| 10 | Successful redemption | Redeem affordable reward | Voucher generated; coins deducted |
| 11 | Admin protection | Open admin URL as customer/logged-out user | Access denied/redirected |
| 12 | Concurrent claim | Submit same token from two sessions simultaneously | Exactly one successful claim |

## Results
Not run in this generated package. Execute each test and record Pass/Fail, date, and evidence before submission.
