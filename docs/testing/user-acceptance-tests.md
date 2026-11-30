# GymFlow — Phase 18 Stage E: User Acceptance Testing (UAT)

**Environment:** `gym-premium-test` (isolated MySQL 8.4.3) · Automated UAT suite: [Phase18UatTest.php](file:///d:/Bala/laragon/www/Projects%20All/per/gym/tests/Phase18UatTest.php)

| # | Workflow | Automated Verification | Status |
| :-: | :--- | :--- | :--- |
| 1 | Register a member | `Member::create()` in Gym 1 | **PASS** |
| 2 | Assign a membership | `MembershipService::assignPlan()` | **PASS** |
| 3 | Record a partial payment | `BillingService::recordPayment()` (`400.00` of `1000.00`) | **PASS** |
| 4 | Print / retrieve receipt | `BillingService::getReceiptDetails()` | **PASS** |
| 5 | Collect remaining balance | `BillingService::recordPayment()` (`600.00` -> balance `0.00`) | **PASS** |
| 6 | Check in a member | `AttendanceService::checkIn()` + daily duplicate block | **PASS** |
| 7 | Renew a membership | `MembershipService::renewPlan()` (`expiry + 1 day` chaining) | **PASS** |
| 8 | Assign a trainer | `TrainerService::assignMember()` | **PASS** |
| 9 | Schedule a training session | `TrainerService::scheduleSession()` | **PASS** |
| 10 | Record training progress | `TrainerService::recordProgress()` + `record_date` query | **PASS** |
| 11 | Submit offline payment request | `PaymentRequestService::submitRequest()` | **PASS** |
| 12 | Approve / reject request | `PaymentRequestService::approveRequest()` + `rejectRequest()` | **PASS** |
| 13 | Reverse an authorised payment | `BillingService::voidPayment()` + `payment_reversals` | **PASS** |
| 14 | Archive & restore a member | `Member::archive()` + `Member::restore()` | **PASS** |
| 15 | Review financial reports | `AttendanceService::getDailyClosingSummary()` + collections | **PASS** |
| 16 | Verify role-specific access | `Policy::allows()` + `RoleMiddleware` read-only support mode | **PASS** |
| 17 | Restore a database backup | `bin/backup.php` + `gym_premium_rc1_verify` restore check | **PASS** |

