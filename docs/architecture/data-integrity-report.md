# GymFlow — Phase 10B Data Integrity & Reconciliation Report

**Target Database:** `gym-premium` (MySQL 8.4.3, InnoDB, `utf8mb4_unicode_ci`)  
**Audit Date:** 2026-11-30  
**Mode:** Read-Only Verification (No historical records were deleted, merged, or modified)

---

## 1. Executive Summary

A comprehensive SQL integrity audit was executed across all 16 tables (`579` total rows) in `gym-premium`.  
- **Orphaned Records:** `0`
- **Cross-Tenant Relationship Mismatches:** `0`
- **Duplicate Receipt Numbers:** `0`
- **Duplicate Member Numbers (per gym):** `0`
- **Invalid Dates (`expiry_date < start_date`) or Negative/Zero Amounts:** `0`
- **Voided Payments Missing Reversal Records:** `0`
- **Overpaid Memberships (`SUM(paid) > agreed_price`):** `0`
- **Anomalies Requiring Owner/Operator Decision:** `1` category (`8` duplicate member phone groups in Gym #1, originating from pre-Phase 10A test runs)

---

## 2. Detailed Audit Checks

| Category | Check Description | Result |
| :--- | :--- | :--- |
| **Orphans** | `gym_users` missing `gyms` or `users` | `0` |
| **Orphans** | `members` missing `gyms` or `users` (when `user_id` set) | `0` |
| **Orphans** | `memberships` missing `members` or `membership_plans` | `0` |
| **Orphans** | `payments` missing `members` or `memberships` | `0` |
| **Orphans** | `payment_reversals` missing `payments` | `0` |
| **Orphans** | `member_payment_requests` missing `members` or `memberships` | `0` |
| **Tenant Consistency** | `memberships.gym_id != members.gym_id` or `!= membership_plans.gym_id` | `0` |
| **Tenant Consistency** | `payments.gym_id != members.gym_id` or `!= memberships.gym_id` | `0` |
| **Tenant Consistency** | `payment_reversals.gym_id != payments.gym_id` | `0` |
| **Tenant Consistency** | `member_payment_requests.gym_id != members.gym_id` | `0` |
| **Tenant Consistency** | `trainer_member_assignments.gym_id != members.gym_id` | `0` |
| **Tenant Consistency** | `training_sessions.gym_id != members.gym_id` | `0` |
| **Tenant Consistency** | `training_progress_records.gym_id != members.gym_id` | `0` |
| **Uniqueness** | Duplicate `(gym_id, member_number)` | `0` |
| **Uniqueness** | Duplicate `receipt_number` (global or per gym) | `0` |
| **Uniqueness** | Duplicate active `trainer_member_assignments` | `0` |
| **Uniqueness** | Duplicate `(gym_id, phone)` in `members` | **`8` groups** (see §3) |
| **Financial & Dates** | `memberships.expiry_date < start_date` | `0` |
| **Financial & Dates** | `memberships.agreed_price < 0` | `0` |
| **Financial & Dates** | `payments.amount <= 0` | `0` |
| **Financial & Dates** | `payments.status = 'voided'` without `payment_reversals` | `0` |
| **Financial & Dates** | `payments.status = 'paid'` with `payment_reversals` | `0` |
| **Financial & Dates** | Overpaid memberships (`SUM(paid) > agreed_price`) | `0` |
| **Financial & Dates** | Approved `member_payment_requests` missing `payment_id` | `0` |

---

## 3. Historical Anomaly Requiring Approval (Left Untouched)

The following `8` phone numbers appear multiple times within **Gym #1 (`Gold Fitness Gym`)**. Inspection of member numbers/names indicates these were created by pre-Phase 10A test runs (`ISOL-*`, `FIN-*`, `CHAIN-*`, `BILL-*`, etc.) before `gym-premium-test` isolation existed:

| Gym ID | Phone | Occurrences | Member IDs |
| :--- | :--- | :--- | :--- |
| `1` | `9876500001` | `6` | `12, 26, 40, 52, 74, 93` |
| `1` | `9876543210` | `6` | `11, 25, 39, 57, 73, 92` |
| `1` | `9988112233` | `5` | `13, 27, 41, 75, 94` |
| `1` | `9988112244` | `5` | `14, 28, 42, 76, 95` |
| `1` | `9988776655` | `7` | `8, 9, 10, 24, 38, 72, 91` |
| `1` | `9990001112` | `19` | `16, 19, 22, 30, 33, 36, 44, 47, 50, 55, 60, 64, 67, 70, 79, 83, 86, 89, 114` |
| `1` | `9991112223` | `19` | `17, 20, 23, 31, 34, 37, 45, 48, 51, 56, 61, 65, 68, 71, 80, 84, 87, 90, 115` |
| `1` | `9998887776` | `19` | `15, 18, 21, 29, 32, 35, 43, 46, 49, 54, 59, 63, 66, 69, 78, 82, 85, 88, 113` |

**Recommendation:** Do not add a `UNIQUE(gym_id, phone)` constraint until the owner approves archiving or cleaning up these pre-Phase 10A test rows in Gym #1.

