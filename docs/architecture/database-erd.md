# GymFlow — Entity Relationship Diagram (ERD)

**Database:** `gym-premium` (MySQL 8.4+, InnoDB, `utf8mb4_unicode_ci`)  
**Total Tables:** 16 domain tables + 1 migration tracking table (`schema_migrations`)

---

## 1. Core Multi-Tenant & Identity Relationships

```mermaid
erDiagram
    gyms ||--o{ gym_users : "has staff/trainers/members"
    users ||--o{ gym_users : "belongs to gyms"
    gyms ||--o{ gym_settings : "configures"
    gyms ||--o{ audit_logs : "records"
    users ||--o{ audit_logs : "actors"
    gyms ||--o{ import_jobs : "runs"
    users ||--o{ import_jobs : "initiates"

    gyms {
        int_unsigned id PK
        varchar slug UK
        varchar name
        enum status
    }
    users {
        int_unsigned id PK
        varchar email UK
        tinyint is_supreme_leader
        enum status
    }
    gym_users {
        int_unsigned id PK
        int_unsigned gym_id FK
        int_unsigned user_id FK
        enum role
        tinyint is_active
    }
```

---

## 2. Membership, Billing & Financial Relationships

```mermaid
erDiagram
    gyms ||--o{ members : "owns"
    users ||--o| members : "portal login (optional)"
    gyms ||--o{ membership_plans : "offers"
    members ||--o{ memberships : "subscribes"
    membership_plans ||--o{ memberships : "template"
    memberships ||--o{ memberships : "renewal_of_id"
    members ||--o{ payments : "pays"
    memberships ||--o{ payments : "settles"
    users ||--o{ payments : "recorded_by"
    payments ||--o| payment_reversals : "voided by"
    users ||--o{ payment_reversals : "authorized_by"
    members ||--o{ member_payment_requests : "submits"
    memberships ||--o{ member_payment_requests : "targets"
    payments ||--o| member_payment_requests : "approved into"

    members {
        int_unsigned id PK
        int_unsigned gym_id FK
        int_unsigned user_id FK
        varchar member_number
        tinyint is_archived
    }
    memberships {
        int_unsigned id PK
        int_unsigned gym_id FK
        int_unsigned member_id FK
        int_unsigned plan_id FK
        decimal agreed_price
        enum status
    }
    payments {
        int_unsigned id PK
        int_unsigned gym_id FK
        int_unsigned membership_id FK
        int_unsigned member_id FK
        varchar receipt_number
        varchar idempotency_key
        decimal amount
        enum status
    }
    payment_reversals {
        int_unsigned id PK
        int_unsigned gym_id FK
        int_unsigned payment_id FK
        decimal amount
        varchar reason
    }
```

---

## 3. Trainer Management, Scheduling & Progress

```mermaid
erDiagram
    gyms ||--o{ trainer_member_assignments : "scopes"
    users ||--o{ trainer_member_assignments : "trainer"
    members ||--o{ trainer_member_assignments : "trainee"
    users ||--o{ trainer_availabilities : "schedules"
    users ||--o{ training_sessions : "conducts"
    members ||--o{ training_sessions : "attends"
    training_sessions ||--o{ training_progress_records : "links"
    members ||--o{ training_progress_records : "tracks"
```

---

## 4. Tenant-Consistent Composite Foreign Keys (Phase 10B)

Every tenant-owned child table enforces `(gym_id, member_id)` -> `members(gym_id, id)` and/or `(gym_id, membership_id)` -> `memberships(gym_id, id)` / `(gym_id, payment_id)` -> `payments(gym_id, id)` at the InnoDB level, preventing cross-tenant record references even if application logic fails.

