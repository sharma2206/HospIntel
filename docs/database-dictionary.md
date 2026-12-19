# Database data dictionary

Generated from executable migrations using an isolated MySQL database. MySQL is the deployment database. Datetime values are stored in UTC. Financial and stock quantities use decimal(18,4) in MySQL. Internal keys are numeric, exposed entity identifiers are ULIDs.

## `admission_status_histories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `admission_id` | `bigint unsigned` | No |  |
| `actor_id` | `bigint unsigned` | No |  |
| `from_status` | `varchar(191)` | No |  |
| `to_status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `admission_status_histories_public_id_unique` (public_id)
- Unique `admission_status_histories_tenant_id_id_unique` (tenant_id, id)
- Index `ix_58_actor_id` (tenant_id, actor_id)
- Index `ix_58_admission_id` (tenant_id, admission_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, actor_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, admission_id) references `admissions` (tenant_id, id), delete restrict

## `admissions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `admitted_at` | `datetime` | No |  |
| `discharged_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `admissions_public_id_unique` (public_id)
- Unique `admissions_tenant_id_id_unique` (tenant_id, id)
- Index `ix_55_encounter_id` (tenant_id, encounter_id)
- Index `ix_55_facility_id` (tenant_id, facility_id)
- Index `ix_55_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_55_0` (tenant_id, encounter_id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict

## `appointment_slots`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `practitioner_schedule_id` | `bigint unsigned` | No |  |
| `starts_at` | `datetime` | No |  |
| `ends_at` | `datetime` | No |  |
| `capacity` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `appointment_slots_public_id_unique` (public_id)
- Unique `appointment_slots_tenant_id_id_unique` (tenant_id, id)
- Index `ix_34_practitioner_schedule_id` (tenant_id, practitioner_schedule_id)
- Primary key `primary` (id)
- Unique `uq_34_0` (tenant_id, practitioner_schedule_id, starts_at)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, practitioner_schedule_id) references `practitioner_schedules` (tenant_id, id), delete restrict

## `appointments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `doctor_id` | `bigint unsigned` | No |  |
| `appointment_slot_id` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `reason` | `text` | Yes |  |
| `booked_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `appointments_public_id_unique` (public_id)
- Unique `appointments_tenant_id_id_unique` (tenant_id, id)
- Index `ix_35_appointment_slot_id` (tenant_id, appointment_slot_id)
- Index `ix_35_doctor_id` (tenant_id, doctor_id)
- Index `ix_35_facility_id` (tenant_id, facility_id)
- Index `ix_35_patient_id` (tenant_id, patient_id)
- Index `ix_35_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, appointment_slot_id) references `appointment_slots` (tenant_id, id), delete restrict
- Foreign key (tenant_id, doctor_id) references `doctors` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict

## `approval_histories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `approval_request_id` | `bigint unsigned` | No |  |
| `actor_id` | `bigint unsigned` | No |  |
| `from_status` | `varchar(191)` | No |  |
| `to_status` | `varchar(191)` | No |  |
| `remarks` | `text` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `approval_histories_public_id_unique` (public_id)
- Unique `approval_histories_tenant_id_id_unique` (tenant_id, id)
- Index `ix_8_actor_id` (tenant_id, actor_id)
- Index `ix_8_approval_request_id` (tenant_id, approval_request_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, actor_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, approval_request_id) references `approval_requests` (tenant_id, id), delete restrict

## `approval_requests`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `workflow_definition_id` | `bigint unsigned` | No |  |
| `requested_by` | `bigint unsigned` | No |  |
| `subject_type` | `varchar(191)` | No |  |
| `subject_id` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `approval_requests_public_id_unique` (public_id)
- Unique `approval_requests_tenant_id_id_unique` (tenant_id, id)
- Index `ix_7_facility_id` (tenant_id, facility_id)
- Index `ix_7_requested_by` (tenant_id, requested_by)
- Index `ix_7_status` (tenant_id, status)
- Index `ix_7_workflow_definition_id` (tenant_id, workflow_definition_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, requested_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, workflow_definition_id) references `workflow_definitions` (tenant_id, id), delete restrict

## `audit_logs`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | Yes |  |
| `actor_user_id` | `bigint unsigned` | Yes |  |
| `action` | `varchar(80)` | No |  |
| `auditable_type` | `varchar(160)` | Yes |  |
| `auditable_id` | `bigint unsigned` | Yes |  |
| `old_values` | `json` | Yes |  |
| `new_values` | `json` | Yes |  |
| `ip_address` | `varchar(45)` | Yes |  |
| `user_agent` | `varchar(500)` | Yes |  |
| `request_id` | `char(36)` | Yes |  |
| `occurred_at` | `timestamp` | No | CURRENT_TIMESTAMP |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `audit_logs_actor_occurred_idx` (actor_user_id, occurred_at)
- Index `audit_logs_auditable_idx` (auditable_type, auditable_id)
- Unique `audit_logs_public_id_unique` (public_id)
- Index `audit_logs_request_id_index` (request_id)
- Unique `audit_logs_tenant_id_id_unique` (tenant_id, id)
- Index `audit_logs_tenant_occurred_idx` (tenant_id, occurred_at)
- Primary key `primary` (id)
- Foreign key (actor_user_id) references `users` (id), delete set null
- Foreign key (tenant_id) references `tenants` (id), delete set null

## `bed_allocations`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `admission_id` | `bigint unsigned` | No |  |
| `bed_id` | `bigint unsigned` | No |  |
| `allocated_at` | `datetime` | No |  |
| `released_at` | `datetime` | Yes |  |
| `active_bed_id` | `bigint unsigned` | Yes |  |
| `active_admission_id` | `bigint unsigned` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `bed_allocations_public_id_unique` (public_id)
- Unique `bed_allocations_tenant_id_active_admission_id_unique` (tenant_id, active_admission_id)
- Unique `bed_allocations_tenant_id_active_bed_id_unique` (tenant_id, active_bed_id)
- Unique `bed_allocations_tenant_id_id_unique` (tenant_id, id)
- Index `ix_56_admission_id` (tenant_id, admission_id)
- Index `ix_56_bed_id` (tenant_id, bed_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, admission_id) references `admissions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, bed_id) references `beds` (tenant_id, id), delete restrict

## `bed_transfers`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `admission_id` | `bigint unsigned` | No |  |
| `from_bed_id` | `bigint unsigned` | No |  |
| `to_bed_id` | `bigint unsigned` | No |  |
| `actor_id` | `bigint unsigned` | No |  |
| `transferred_at` | `datetime` | No |  |
| `reason` | `text` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `bed_transfers_public_id_unique` (public_id)
- Unique `bed_transfers_tenant_id_id_unique` (tenant_id, id)
- Index `ix_57_actor_id` (tenant_id, actor_id)
- Index `ix_57_admission_id` (tenant_id, admission_id)
- Index `ix_57_from_bed_id` (tenant_id, from_bed_id)
- Index `ix_57_to_bed_id` (tenant_id, to_bed_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, actor_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, admission_id) references `admissions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, from_bed_id) references `beds` (tenant_id, id), delete restrict
- Foreign key (tenant_id, to_bed_id) references `beds` (tenant_id, id), delete restrict

## `beds`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `room_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `beds_public_id_unique` (public_id)
- Unique `beds_tenant_id_id_unique` (tenant_id, id)
- Index `ix_54_room_id` (tenant_id, room_id)
- Index `ix_54_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_54_0` (tenant_id, room_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, room_id) references `rooms` (tenant_id, id), delete restrict

## `billing_adjustments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `invoice_id` | `bigint unsigned` | No |  |
| `actor_id` | `bigint unsigned` | No |  |
| `amount` | `decimal(18,4)` | No |  |
| `reason` | `text` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `billing_adjustments_public_id_unique` (public_id)
- Unique `billing_adjustments_tenant_id_id_unique` (tenant_id, id)
- Index `ix_77_actor_id` (tenant_id, actor_id)
- Index `ix_77_invoice_id` (tenant_id, invoice_id)
- Primary key `primary` (id)
- Unique `uq_77_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, actor_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, invoice_id) references `invoices` (tenant_id, id), delete restrict

## `buildings`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `buildings_public_id_unique` (public_id)
- Unique `buildings_tenant_id_id_unique` (tenant_id, id)
- Index `ix_0_facility_id` (tenant_id, facility_id)
- Primary key `primary` (id)
- Unique `uq_0_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict

## `cache`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `key` | `varchar(255)` | No |  |
| `value` | `mediumtext` | No |  |
| `expiration` | `bigint` | No |  |

Indexes and constraints

- Index `cache_expiration_index` (expiration)
- Primary key `primary` (key)

## `cache_locks`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `key` | `varchar(255)` | No |  |
| `owner` | `varchar(255)` | No |  |
| `expiration` | `bigint` | No |  |

Indexes and constraints

- Index `cache_locks_expiration_index` (expiration)
- Primary key `primary` (key)

## `cashier_sessions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `user_id` | `bigint unsigned` | No |  |
| `opened_at` | `datetime` | No |  |
| `closed_at` | `datetime` | Yes |  |
| `opening_amount` | `decimal(18,4)` | No |  |
| `closing_amount` | `decimal(18,4)` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `cashier_sessions_public_id_unique` (public_id)
- Unique `cashier_sessions_tenant_id_id_unique` (tenant_id, id)
- Index `ix_70_facility_id` (tenant_id, facility_id)
- Index `ix_70_user_id` (tenant_id, user_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, user_id) references `tenant_users` (tenant_id, user_id), delete restrict

## `claim_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `insurance_claim_id` | `bigint unsigned` | No |  |
| `invoice_item_id` | `bigint unsigned` | No |  |
| `claimed_amount` | `decimal(18,4)` | No |  |
| `approved_amount` | `decimal(18,4)` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `claim_items_public_id_unique` (public_id)
- Unique `claim_items_tenant_id_id_unique` (tenant_id, id)
- Index `ix_80_insurance_claim_id` (tenant_id, insurance_claim_id)
- Index `ix_80_invoice_item_id` (tenant_id, invoice_item_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, insurance_claim_id) references `insurance_claims` (tenant_id, id), delete restrict
- Foreign key (tenant_id, invoice_item_id) references `invoice_items` (tenant_id, id), delete restrict

## `clinical_note_versions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `clinical_note_id` | `bigint unsigned` | No |  |
| `author_id` | `bigint unsigned` | No |  |
| `version` | `bigint unsigned` | No |  |
| `body` | `text` | No |  |
| `signed_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `clinical_note_versions_public_id_unique` (public_id)
- Unique `clinical_note_versions_tenant_id_id_unique` (tenant_id, id)
- Index `ix_41_author_id` (tenant_id, author_id)
- Index `ix_41_clinical_note_id` (tenant_id, clinical_note_id)
- Primary key `primary` (id)
- Unique `uq_41_0` (tenant_id, clinical_note_id, version)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, author_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, clinical_note_id) references `clinical_notes` (tenant_id, id), delete restrict

## `clinical_notes`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `author_id` | `bigint unsigned` | No |  |
| `type` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `clinical_notes_public_id_unique` (public_id)
- Unique `clinical_notes_tenant_id_id_unique` (tenant_id, id)
- Index `ix_40_author_id` (tenant_id, author_id)
- Index `ix_40_encounter_id` (tenant_id, encounter_id)
- Index `ix_40_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, author_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict

## `clinical_order_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `clinical_order_id` | `bigint unsigned` | No |  |
| `service_id` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `instructions` | `text` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `clinical_order_items_public_id_unique` (public_id)
- Unique `clinical_order_items_tenant_id_id_unique` (tenant_id, id)
- Index `ix_44_clinical_order_id` (tenant_id, clinical_order_id)
- Index `ix_44_service_id` (tenant_id, service_id)
- Index `ix_44_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, clinical_order_id) references `clinical_orders` (tenant_id, id), delete restrict
- Foreign key (tenant_id, service_id) references `services` (tenant_id, id), delete restrict

## `clinical_orders`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `ordered_by` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `ordered_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `clinical_orders_public_id_unique` (public_id)
- Unique `clinical_orders_tenant_id_id_unique` (tenant_id, id)
- Index `ix_43_encounter_id` (tenant_id, encounter_id)
- Index `ix_43_ordered_by` (tenant_id, ordered_by)
- Index `ix_43_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id, ordered_by) references `tenant_users` (tenant_id, user_id), delete restrict

## `corporate_companies`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `corporate_companies_public_id_unique` (public_id)
- Unique `corporate_companies_tenant_id_id_unique` (tenant_id, id)
- Index `ix_23_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_23_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `credit_note_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `credit_note_id` | `bigint unsigned` | No |  |
| `invoice_item_id` | `bigint unsigned` | No |  |
| `amount` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `credit_note_items_public_id_unique` (public_id)
- Unique `credit_note_items_tenant_id_id_unique` (tenant_id, id)
- Index `ix_75_credit_note_id` (tenant_id, credit_note_id)
- Index `ix_75_invoice_item_id` (tenant_id, invoice_item_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, credit_note_id) references `credit_notes` (tenant_id, id), delete restrict
- Foreign key (tenant_id, invoice_item_id) references `invoice_items` (tenant_id, id), delete restrict

## `credit_notes`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `invoice_id` | `bigint unsigned` | No |  |
| `number` | `varchar(191)` | No |  |
| `amount` | `decimal(18,4)` | No |  |
| `reason` | `text` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `credit_notes_public_id_unique` (public_id)
- Unique `credit_notes_tenant_id_id_unique` (tenant_id, id)
- Index `ix_74_invoice_id` (tenant_id, invoice_id)
- Primary key `primary` (id)
- Unique `uq_74_0` (tenant_id, number)
- Unique `uq_74_1` (tenant_id, idempotency_key)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, invoice_id) references `invoices` (tenant_id, id), delete restrict

## `critical_value_alerts`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `lab_result_version_id` | `bigint unsigned` | No |  |
| `critical_value_rule_id` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `acknowledged_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `critical_value_alerts_public_id_unique` (public_id)
- Unique `critical_value_alerts_tenant_id_id_unique` (tenant_id, id)
- Index `ix_110_critical_value_rule_id` (tenant_id, critical_value_rule_id)
- Index `ix_110_lab_result_version_id` (tenant_id, lab_result_version_id)
- Index `ix_110_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, critical_value_rule_id) references `critical_value_rules` (tenant_id, id), delete restrict
- Foreign key (tenant_id, lab_result_version_id) references `lab_result_versions` (tenant_id, id), delete restrict

## `critical_value_rules`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `lab_test_parameter_id` | `bigint unsigned` | No |  |
| `lower_bound` | `decimal(18,4)` | Yes |  |
| `upper_bound` | `decimal(18,4)` | Yes |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `critical_value_rules_public_id_unique` (public_id)
- Unique `critical_value_rules_tenant_id_id_unique` (tenant_id, id)
- Index `ix_109_lab_test_parameter_id` (tenant_id, lab_test_parameter_id)
- Index `ix_109_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, lab_test_parameter_id) references `lab_test_parameters` (tenant_id, id), delete restrict

## `dashboard_definitions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `name` | `varchar(140)` | No |  |
| `slug` | `varchar(100)` | No |  |
| `dashboard_type` | `varchar(40)` | No | executive |
| `visibility` | `varchar(20)` | No | role |
| `is_default` | `tinyint(1)` | No | 0 |
| `status` | `varchar(20)` | No | draft |
| `created_by` | `bigint unsigned` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `dashboard_definitions_created_by_foreign` (created_by)
- Unique `dashboard_definitions_public_id_unique` (public_id)
- Index `dashboard_definitions_tenant_id_dashboard_type_status_index` (tenant_id, dashboard_type, status)
- Unique `dashboard_definitions_tenant_id_id_unique` (tenant_id, id)
- Unique `dashboard_definitions_tenant_slug_unique` (tenant_id, slug)
- Primary key `primary` (id)
- Foreign key (created_by) references `users` (id), delete set null
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `dashboard_widgets`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `dashboard_definition_id` | `bigint unsigned` | No |  |
| `kpi_definition_id` | `bigint unsigned` | Yes |  |
| `widget_type` | `varchar(40)` | No |  |
| `title` | `varchar(140)` | No |  |
| `configuration` | `json` | Yes |  |
| `position_x` | `smallint unsigned` | No | 0 |
| `position_y` | `smallint unsigned` | No | 0 |
| `width` | `smallint unsigned` | No | 4 |
| `height` | `smallint unsigned` | No | 3 |
| `is_visible` | `tinyint(1)` | No | 1 |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `dashboard_widgets_dashboard_definition_id_foreign` (dashboard_definition_id)
- Index `dashboard_widgets_kpi_definition_id_foreign` (kpi_definition_id)
- Unique `dashboard_widgets_public_id_unique` (public_id)
- Index `dashboard_widgets_tenant_id_dashboard_definition_id_index` (tenant_id, dashboard_definition_id)
- Unique `dashboard_widgets_tenant_id_id_unique` (tenant_id, id)
- Index `dashboard_widgets_tenant_id_kpi_definition_id_index` (tenant_id, kpi_definition_id)
- Primary key `primary` (id)
- Foreign key (dashboard_definition_id) references `dashboard_definitions` (id), delete cascade
- Foreign key (kpi_definition_id) references `kpi_definitions` (id), delete set null
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_id, dashboard_definition_id) references `dashboard_definitions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, kpi_definition_id) references `kpi_definitions` (tenant_id, id), delete restrict

## `departments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `name` | `varchar(120)` | No |  |
| `code` | `varchar(40)` | No |  |
| `description` | `varchar(500)` | Yes |  |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Unique `departments_public_id_unique` (public_id)
- Unique `departments_tenant_code_unique` (tenant_id, code)
- Unique `departments_tenant_id_id_unique` (tenant_id, id)
- Index `departments_tenant_id_status_index` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `designations`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `name` | `varchar(120)` | No |  |
| `code` | `varchar(40)` | No |  |
| `description` | `varchar(500)` | Yes |  |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Unique `designations_public_id_unique` (public_id)
- Unique `designations_tenant_code_unique` (tenant_id, code)
- Unique `designations_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `diagnoses`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `diagnosis_code_id` | `bigint unsigned` | No |  |
| `type` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `diagnoses_public_id_unique` (public_id)
- Unique `diagnoses_tenant_id_id_unique` (tenant_id, id)
- Index `ix_42_diagnosis_code_id` (tenant_id, diagnosis_code_id)
- Index `ix_42_encounter_id` (tenant_id, encounter_id)
- Index `ix_42_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, diagnosis_code_id) references `diagnosis_codes` (tenant_id, id), delete restrict
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict

## `diagnosis_codes`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `system` | `varchar(191)` | No |  |
| `code` | `varchar(191)` | No |  |
| `description` | `text` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `diagnosis_codes_public_id_unique` (public_id)
- Unique `diagnosis_codes_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_19_0` (tenant_id, system, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `dicom_studies`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `radiology_order_id` | `bigint unsigned` | No |  |
| `study_instance_uid` | `varchar(191)` | No |  |
| `storage_reference` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `dicom_studies_public_id_unique` (public_id)
- Unique `dicom_studies_tenant_id_id_unique` (tenant_id, id)
- Index `ix_116_radiology_order_id` (tenant_id, radiology_order_id)
- Primary key `primary` (id)
- Unique `uq_116_0` (tenant_id, study_instance_uid)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, radiology_order_id) references `radiology_orders` (tenant_id, id), delete restrict

## `discharge_clearances`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `discharge_request_id` | `bigint unsigned` | No |  |
| `department_id` | `bigint unsigned` | No |  |
| `cleared_by` | `bigint unsigned` | Yes |  |
| `status` | `varchar(191)` | No |  |
| `cleared_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `discharge_clearances_public_id_unique` (public_id)
- Unique `discharge_clearances_tenant_id_id_unique` (tenant_id, id)
- Index `ix_64_cleared_by` (tenant_id, cleared_by)
- Index `ix_64_department_id` (tenant_id, department_id)
- Index `ix_64_discharge_request_id` (tenant_id, discharge_request_id)
- Index `ix_64_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_64_0` (tenant_id, discharge_request_id, department_id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, cleared_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, discharge_request_id) references `discharge_requests` (tenant_id, id), delete restrict

## `discharge_requests`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `admission_id` | `bigint unsigned` | No |  |
| `requested_by` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `requested_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `discharge_requests_public_id_unique` (public_id)
- Unique `discharge_requests_tenant_id_id_unique` (tenant_id, id)
- Index `ix_63_admission_id` (tenant_id, admission_id)
- Index `ix_63_requested_by` (tenant_id, requested_by)
- Index `ix_63_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, admission_id) references `admissions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, requested_by) references `tenant_users` (tenant_id, user_id), delete restrict

## `discharge_summaries`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `admission_id` | `bigint unsigned` | No |  |
| `author_id` | `bigint unsigned` | No |  |
| `version` | `bigint unsigned` | No |  |
| `body` | `text` | No |  |
| `signed_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `discharge_summaries_public_id_unique` (public_id)
- Unique `discharge_summaries_tenant_id_id_unique` (tenant_id, id)
- Index `ix_65_admission_id` (tenant_id, admission_id)
- Index `ix_65_author_id` (tenant_id, author_id)
- Primary key `primary` (id)
- Unique `uq_65_0` (tenant_id, admission_id, version)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, admission_id) references `admissions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, author_id) references `tenant_users` (tenant_id, user_id), delete restrict

## `discount_requests`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `invoice_id` | `bigint unsigned` | No |  |
| `requested_by` | `bigint unsigned` | No |  |
| `amount` | `decimal(18,4)` | No |  |
| `reason` | `text` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `discount_requests_public_id_unique` (public_id)
- Unique `discount_requests_tenant_id_id_unique` (tenant_id, id)
- Index `ix_76_invoice_id` (tenant_id, invoice_id)
- Index `ix_76_requested_by` (tenant_id, requested_by)
- Index `ix_76_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, invoice_id) references `invoices` (tenant_id, id), delete restrict
- Foreign key (tenant_id, requested_by) references `tenant_users` (tenant_id, user_id), delete restrict

## `dispensation_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `dispensation_id` | `bigint unsigned` | No |  |
| `prescription_item_id` | `bigint unsigned` | No |  |
| `medicine_batch_id` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `dispensation_items_public_id_unique` (public_id)
- Unique `dispensation_items_tenant_id_id_unique` (tenant_id, id)
- Index `ix_88_dispensation_id` (tenant_id, dispensation_id)
- Index `ix_88_medicine_batch_id` (tenant_id, medicine_batch_id)
- Index `ix_88_prescription_item_id` (tenant_id, prescription_item_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, dispensation_id) references `dispensations` (tenant_id, id), delete restrict
- Foreign key (tenant_id, medicine_batch_id) references `medicine_batches` (tenant_id, id), delete restrict
- Foreign key (tenant_id, prescription_item_id) references `prescription_items` (tenant_id, id), delete restrict

## `dispensations`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `prescription_id` | `bigint unsigned` | No |  |
| `store_id` | `bigint unsigned` | No |  |
| `dispensed_by` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `dispensed_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `dispensations_public_id_unique` (public_id)
- Unique `dispensations_tenant_id_id_unique` (tenant_id, id)
- Index `ix_87_dispensed_by` (tenant_id, dispensed_by)
- Index `ix_87_prescription_id` (tenant_id, prescription_id)
- Index `ix_87_status` (tenant_id, status)
- Index `ix_87_store_id` (tenant_id, store_id)
- Primary key `primary` (id)
- Unique `uq_87_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, dispensed_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, prescription_id) references `prescriptions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, store_id) references `stores` (tenant_id, id), delete restrict

## `doctor_assignments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `doctor_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `department_id` | `bigint unsigned` | Yes |  |
| `specialty_id` | `bigint unsigned` | Yes |  |
| `effective_from` | `date` | No |  |
| `effective_to` | `date` | Yes |  |
| `is_primary` | `tinyint(1)` | No | 0 |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `doctor_assignment_lookup` (tenant_id, doctor_id, effective_from)
- Index `doctor_assignments_department_id_foreign` (department_id)
- Index `doctor_assignments_doctor_id_foreign` (doctor_id)
- Index `doctor_assignments_facility_id_foreign` (facility_id)
- Unique `doctor_assignments_public_id_unique` (public_id)
- Index `doctor_assignments_specialty_id_foreign` (specialty_id)
- Index `doctor_assignments_tenant_id_facility_id_department_id_index` (tenant_id, facility_id, department_id)
- Unique `doctor_assignments_tenant_id_id_unique` (tenant_id, id)
- Index `legacy_tenant_fk_9_2` (tenant_id, department_id)
- Index `legacy_tenant_fk_9_3` (tenant_id, specialty_id)
- Primary key `primary` (id)
- Foreign key (department_id) references `departments` (id), delete set null
- Foreign key (doctor_id) references `doctors` (id), delete cascade
- Foreign key (facility_id) references `facilities` (id), delete cascade
- Foreign key (specialty_id) references `specialties` (id), delete set null
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_id, doctor_id) references `doctors` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, specialty_id) references `specialties` (tenant_id, id), delete restrict

## `doctor_specialties`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `doctor_id` | `bigint unsigned` | No |  |
| `specialty_id` | `bigint unsigned` | No |  |
| `is_primary` | `tinyint(1)` | No | 0 |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `doctor_specialties_doctor_id_foreign` (doctor_id)
- Unique `doctor_specialties_public_id_unique` (public_id)
- Index `doctor_specialties_specialty_id_foreign` (specialty_id)
- Unique `doctor_specialties_tenant_id_id_unique` (tenant_id, id)
- Index `doctor_specialties_tenant_id_specialty_id_index` (tenant_id, specialty_id)
- Unique `doctor_specialties_unique` (tenant_id, doctor_id, specialty_id)
- Primary key `primary` (id)
- Foreign key (doctor_id) references `doctors` (id), delete cascade
- Foreign key (specialty_id) references `specialties` (id), delete cascade
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_id, doctor_id) references `doctors` (tenant_id, id), delete restrict
- Foreign key (tenant_id, specialty_id) references `specialties` (tenant_id, id), delete restrict

## `doctors`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `employee_id` | `bigint unsigned` | Yes |  |
| `doctor_code` | `varchar(50)` | No |  |
| `registration_number` | `varchar(100)` | Yes |  |
| `display_name` | `varchar(160)` | No |  |
| `doctor_type` | `varchar(40)` | No | consultant |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `doctors_employee_id_foreign` (employee_id)
- Unique `doctors_public_id_unique` (public_id)
- Unique `doctors_tenant_code_unique` (tenant_id, doctor_code)
- Unique `doctors_tenant_id_id_unique` (tenant_id, id)
- Index `doctors_tenant_id_status_index` (tenant_id, status)
- Unique `doctors_tenant_registration_unique` (tenant_id, registration_number)
- Index `legacy_tenant_fk_7_0` (tenant_id, employee_id)
- Primary key `primary` (id)
- Foreign key (employee_id) references `employees` (id), delete set null
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_id, employee_id) references `employees` (tenant_id, id), delete restrict

## `document_templates`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `body` | `text` | No |  |
| `version` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `document_templates_public_id_unique` (public_id)
- Unique `document_templates_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_26_0` (tenant_id, code, version)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `emergency_encounters`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `arrival_at` | `datetime` | No |  |
| `arrival_mode` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `emergency_encounters_public_id_unique` (public_id)
- Unique `emergency_encounters_tenant_id_id_unique` (tenant_id, id)
- Index `ix_59_encounter_id` (tenant_id, encounter_id)
- Index `ix_59_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_59_0` (tenant_id, encounter_id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict

## `employee_assignments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `employee_id` | `bigint unsigned` | No |  |
| `organizational_unit_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | Yes |  |
| `department_id` | `bigint unsigned` | Yes |  |
| `designation_id` | `bigint unsigned` | Yes |  |
| `effective_from` | `date` | No |  |
| `effective_to` | `date` | Yes |  |
| `is_primary` | `tinyint(1)` | No | 0 |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `employee_assignment_lookup` (tenant_id, employee_id, effective_from)
- Index `employee_assignments_department_id_foreign` (department_id)
- Index `employee_assignments_designation_id_foreign` (designation_id)
- Index `employee_assignments_employee_id_foreign` (employee_id)
- Index `employee_assignments_facility_id_foreign` (facility_id)
- Index `employee_assignments_organizational_unit_id_foreign` (organizational_unit_id)
- Unique `employee_assignments_public_id_unique` (public_id)
- Unique `employee_assignments_tenant_id_id_unique` (tenant_id, id)
- Index `employee_assignments_tenant_unit_dept_idx` (tenant_id, organizational_unit_id, department_id)
- Index `legacy_tenant_fk_6_2` (tenant_id, facility_id)
- Index `legacy_tenant_fk_6_3` (tenant_id, department_id)
- Index `legacy_tenant_fk_6_4` (tenant_id, designation_id)
- Primary key `primary` (id)
- Foreign key (department_id) references `departments` (id), delete set null
- Foreign key (designation_id) references `designations` (id), delete set null
- Foreign key (employee_id) references `employees` (id), delete cascade
- Foreign key (facility_id) references `facilities` (id), delete set null
- Foreign key (organizational_unit_id) references `organizational_units` (id), delete cascade
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_id, employee_id) references `employees` (tenant_id, id), delete restrict
- Foreign key (tenant_id, organizational_unit_id) references `organizational_units` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, designation_id) references `designations` (tenant_id, id), delete restrict

## `employees`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `employee_code` | `varchar(50)` | No |  |
| `first_name` | `varchar(100)` | No |  |
| `last_name` | `varchar(100)` | Yes |  |
| `work_email` | `varchar(190)` | Yes |  |
| `phone` | `varchar(30)` | Yes |  |
| `date_of_joining` | `date` | Yes |  |
| `date_of_leaving` | `date` | Yes |  |
| `employment_status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Unique `employees_public_id_unique` (public_id)
- Unique `employees_tenant_code_unique` (tenant_id, employee_code)
- Index `employees_tenant_id_employment_status_index` (tenant_id, employment_status)
- Unique `employees_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `encounter_status_histories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `actor_id` | `bigint unsigned` | No |  |
| `from_status` | `varchar(191)` | No |  |
| `to_status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `encounter_status_histories_public_id_unique` (public_id)
- Unique `encounter_status_histories_tenant_id_id_unique` (tenant_id, id)
- Index `ix_38_actor_id` (tenant_id, actor_id)
- Index `ix_38_encounter_id` (tenant_id, encounter_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, actor_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict

## `encounters`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `doctor_id` | `bigint unsigned` | No |  |
| `department_id` | `bigint unsigned` | No |  |
| `appointment_id` | `bigint unsigned` | Yes |  |
| `type` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `started_at` | `datetime` | No |  |
| `ended_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `encounters_public_id_unique` (public_id)
- Unique `encounters_tenant_id_id_unique` (tenant_id, id)
- Index `ix_37_appointment_id` (tenant_id, appointment_id)
- Index `ix_37_department_id` (tenant_id, department_id)
- Index `ix_37_doctor_id` (tenant_id, doctor_id)
- Index `ix_37_facility_id` (tenant_id, facility_id)
- Index `ix_37_patient_id` (tenant_id, patient_id)
- Index `ix_37_status` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, appointment_id) references `appointments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, doctor_id) references `doctors` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict

## `facilities`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `organization_id` | `bigint unsigned` | No |  |
| `organizational_unit_id` | `bigint unsigned` | No |  |
| `name` | `varchar(160)` | No |  |
| `code` | `varchar(40)` | No |  |
| `facility_type` | `varchar(40)` | No | hospital |
| `phone` | `varchar(30)` | Yes |  |
| `email` | `varchar(160)` | Yes |  |
| `address_line_1` | `varchar(200)` | Yes |  |
| `address_line_2` | `varchar(200)` | Yes |  |
| `city` | `varchar(100)` | Yes |  |
| `state` | `varchar(100)` | Yes |  |
| `postal_code` | `varchar(20)` | Yes |  |
| `country_code` | `char(2)` | No | IN |
| `timezone` | `varchar(64)` | Yes |  |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `facilities_organization_id_foreign` (organization_id)
- Index `facilities_organizational_unit_id_foreign` (organizational_unit_id)
- Unique `facilities_public_id_unique` (public_id)
- Unique `facilities_tenant_code_unique` (tenant_id, code)
- Unique `facilities_tenant_id_id_unique` (tenant_id, id)
- Index `facilities_tenant_id_organizational_unit_id_index` (tenant_id, organizational_unit_id)
- Index `legacy_tenant_fk_1_0` (tenant_id, organization_id)
- Primary key `primary` (id)
- Foreign key (organization_id) references `organizations` (id), delete cascade
- Foreign key (organizational_unit_id) references `organizational_units` (id), delete cascade
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_id, organization_id) references `organizations` (tenant_id, id), delete restrict
- Foreign key (tenant_id, organizational_unit_id) references `organizational_units` (tenant_id, id), delete restrict

## `failed_jobs`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `uuid` | `varchar(255)` | No |  |
| `connection` | `varchar(255)` | No |  |
| `queue` | `varchar(255)` | No |  |
| `payload` | `longtext` | No |  |
| `exception` | `longtext` | No |  |
| `failed_at` | `timestamp` | No | CURRENT_TIMESTAMP |

Indexes and constraints

- Index `failed_jobs_connection_queue_failed_at_index` (connection, queue, failed_at)
- Unique `failed_jobs_uuid_unique` (uuid)
- Primary key `primary` (id)

## `financial_ledger_entries`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `transaction_id` | `varchar(191)` | No |  |
| `account_code` | `varchar(191)` | No |  |
| `debit` | `decimal(18,4)` | No |  |
| `credit` | `decimal(18,4)` | No |  |
| `currency` | `varchar(191)` | No |  |
| `posted_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `financial_ledger_entries_public_id_unique` (public_id)
- Unique `financial_ledger_entries_tenant_id_id_unique` (tenant_id, id)
- Index `ix_78_facility_id` (tenant_id, facility_id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict

## `floors`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `building_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `floors_public_id_unique` (public_id)
- Unique `floors_tenant_id_id_unique` (tenant_id, id)
- Index `ix_1_building_id` (tenant_id, building_id)
- Primary key `primary` (id)
- Unique `uq_1_0` (tenant_id, building_id, code)
- Foreign key (tenant_id, building_id) references `buildings` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `goods_receipt_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `goods_receipt_id` | `bigint unsigned` | No |  |
| `purchase_order_item_id` | `bigint unsigned` | No |  |
| `medicine_batch_id` | `bigint unsigned` | Yes |  |
| `quantity` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `goods_receipt_items_public_id_unique` (public_id)
- Unique `goods_receipt_items_tenant_id_id_unique` (tenant_id, id)
- Index `ix_96_goods_receipt_id` (tenant_id, goods_receipt_id)
- Index `ix_96_medicine_batch_id` (tenant_id, medicine_batch_id)
- Index `ix_96_purchase_order_item_id` (tenant_id, purchase_order_item_id)
- Primary key `primary` (id)
- Foreign key (tenant_id, goods_receipt_id) references `goods_receipts` (tenant_id, id), delete restrict
- Foreign key (tenant_id, medicine_batch_id) references `medicine_batches` (tenant_id, id), delete restrict
- Foreign key (tenant_id, purchase_order_item_id) references `purchase_order_items` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `goods_receipts`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `purchase_order_id` | `bigint unsigned` | No |  |
| `store_id` | `bigint unsigned` | No |  |
| `received_by` | `bigint unsigned` | No |  |
| `number` | `varchar(191)` | No |  |
| `received_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `goods_receipts_public_id_unique` (public_id)
- Unique `goods_receipts_tenant_id_id_unique` (tenant_id, id)
- Index `ix_95_purchase_order_id` (tenant_id, purchase_order_id)
- Index `ix_95_received_by` (tenant_id, received_by)
- Index `ix_95_store_id` (tenant_id, store_id)
- Primary key `primary` (id)
- Unique `uq_95_0` (tenant_id, number)
- Foreign key (tenant_id, purchase_order_id) references `purchase_orders` (tenant_id, id), delete restrict
- Foreign key (tenant_id, received_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, store_id) references `stores` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `insurance_claims`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `invoice_id` | `bigint unsigned` | No |  |
| `insurance_company_id` | `bigint unsigned` | No |  |
| `claim_number` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `amount` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `insurance_claims_public_id_unique` (public_id)
- Unique `insurance_claims_tenant_id_id_unique` (tenant_id, id)
- Index `ix_79_insurance_company_id` (tenant_id, insurance_company_id)
- Index `ix_79_invoice_id` (tenant_id, invoice_id)
- Index `ix_79_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_79_0` (tenant_id, claim_number)
- Foreign key (tenant_id, insurance_company_id) references `insurance_companies` (tenant_id, id), delete restrict
- Foreign key (tenant_id, invoice_id) references `invoices` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `insurance_companies`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `insurance_companies_public_id_unique` (public_id)
- Unique `insurance_companies_tenant_id_id_unique` (tenant_id, id)
- Index `ix_22_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_22_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `integration_endpoints`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `configuration` | `json` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `integration_endpoints_public_id_unique` (public_id)
- Unique `integration_endpoints_tenant_id_id_unique` (tenant_id, id)
- Index `ix_120_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_120_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `invoice_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `invoice_id` | `bigint unsigned` | No |  |
| `service_id` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `unit_price` | `decimal(18,4)` | No |  |
| `discount` | `decimal(18,4)` | No |  |
| `tax` | `decimal(18,4)` | No |  |
| `total` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `invoice_items_public_id_unique` (public_id)
- Unique `invoice_items_tenant_id_id_unique` (tenant_id, id)
- Index `ix_67_invoice_id` (tenant_id, invoice_id)
- Index `ix_67_service_id` (tenant_id, service_id)
- Primary key `primary` (id)
- Foreign key (tenant_id, invoice_id) references `invoices` (tenant_id, id), delete restrict
- Foreign key (tenant_id, service_id) references `services` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `invoice_status_histories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `invoice_id` | `bigint unsigned` | No |  |
| `actor_id` | `bigint unsigned` | No |  |
| `from_status` | `varchar(191)` | No |  |
| `to_status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `invoice_status_histories_public_id_unique` (public_id)
- Unique `invoice_status_histories_tenant_id_id_unique` (tenant_id, id)
- Index `ix_68_actor_id` (tenant_id, actor_id)
- Index `ix_68_invoice_id` (tenant_id, invoice_id)
- Primary key `primary` (id)
- Foreign key (tenant_id, actor_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, invoice_id) references `invoices` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `invoices`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | Yes |  |
| `number` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `currency` | `varchar(191)` | No |  |
| `total` | `decimal(18,4)` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `invoices_public_id_unique` (public_id)
- Unique `invoices_tenant_id_id_unique` (tenant_id, id)
- Index `ix_66_encounter_id` (tenant_id, encounter_id)
- Index `ix_66_facility_id` (tenant_id, facility_id)
- Index `ix_66_patient_id` (tenant_id, patient_id)
- Index `ix_66_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_66_0` (tenant_id, facility_id, number)
- Unique `uq_66_1` (tenant_id, idempotency_key)
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `item_categories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `item_categories_public_id_unique` (public_id)
- Unique `item_categories_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_45_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `item_category_id` | `bigint unsigned` | No |  |
| `unit_of_measure_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `items_public_id_unique` (public_id)
- Unique `items_tenant_id_id_unique` (tenant_id, id)
- Index `ix_46_item_category_id` (tenant_id, item_category_id)
- Index `ix_46_status` (tenant_id, status)
- Index `ix_46_unit_of_measure_id` (tenant_id, unit_of_measure_id)
- Primary key `primary` (id)
- Unique `uq_46_0` (tenant_id, code)
- Foreign key (tenant_id, item_category_id) references `item_categories` (tenant_id, id), delete restrict
- Foreign key (tenant_id, unit_of_measure_id) references `units_of_measure` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `job_batches`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `varchar(255)` | No |  |
| `name` | `varchar(255)` | No |  |
| `total_jobs` | `int` | No |  |
| `pending_jobs` | `int` | No |  |
| `failed_jobs` | `int` | No |  |
| `failed_job_ids` | `longtext` | No |  |
| `options` | `mediumtext` | Yes |  |
| `cancelled_at` | `int` | Yes |  |
| `created_at` | `int` | No |  |
| `finished_at` | `int` | Yes |  |

Indexes and constraints

- Primary key `primary` (id)

## `jobs`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `queue` | `varchar(255)` | No |  |
| `payload` | `longtext` | No |  |
| `attempts` | `smallint unsigned` | No |  |
| `reserved_at` | `int unsigned` | Yes |  |
| `available_at` | `int unsigned` | No |  |
| `created_at` | `int unsigned` | No |  |

Indexes and constraints

- Index `jobs_queue_index` (queue)
- Primary key `primary` (id)

## `kpi_categories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `name` | `varchar(100)` | No |  |
| `code` | `varchar(50)` | No |  |
| `description` | `varchar(500)` | Yes |  |
| `sort_order` | `int unsigned` | No | 0 |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Unique `kpi_categories_public_id_unique` (public_id)
- Unique `kpi_categories_tenant_code_unique` (tenant_id, code)
- Unique `kpi_categories_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `kpi_definitions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `kpi_category_id` | `bigint unsigned` | Yes |  |
| `name` | `varchar(140)` | No |  |
| `code` | `varchar(80)` | No |  |
| `description` | `text` | Yes |  |
| `unit` | `varchar(30)` | No | number |
| `aggregation_method` | `varchar(30)` | No | sum |
| `visualization_type` | `varchar(30)` | No | kpi_card |
| `data_source_type` | `varchar(30)` | No | internal |
| `is_higher_better` | `tinyint(1)` | No | 1 |
| `status` | `varchar(20)` | No | draft |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `kpi_definitions_kpi_category_id_foreign` (kpi_category_id)
- Unique `kpi_definitions_public_id_unique` (public_id)
- Unique `kpi_definitions_tenant_code_unique` (tenant_id, code)
- Unique `kpi_definitions_tenant_id_id_unique` (tenant_id, id)
- Index `kpi_definitions_tenant_id_kpi_category_id_status_index` (tenant_id, kpi_category_id, status)
- Primary key `primary` (id)
- Foreign key (kpi_category_id) references `kpi_categories` (id), delete set null
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_id, kpi_category_id) references `kpi_categories` (tenant_id, id), delete restrict

## `lab_order_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `lab_order_id` | `bigint unsigned` | No |  |
| `lab_test_id` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_104_lab_order_id` (tenant_id, lab_order_id)
- Index `ix_104_lab_test_id` (tenant_id, lab_test_id)
- Index `ix_104_status` (tenant_id, status)
- Unique `lab_order_items_public_id_unique` (public_id)
- Unique `lab_order_items_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, lab_order_id) references `lab_orders` (tenant_id, id), delete restrict
- Foreign key (tenant_id, lab_test_id) references `lab_tests` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `lab_orders`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `clinical_order_id` | `bigint unsigned` | Yes |  |
| `status` | `varchar(191)` | No |  |
| `ordered_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_103_clinical_order_id` (tenant_id, clinical_order_id)
- Index `ix_103_encounter_id` (tenant_id, encounter_id)
- Index `ix_103_status` (tenant_id, status)
- Unique `lab_orders_public_id_unique` (public_id)
- Unique `lab_orders_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, clinical_order_id) references `clinical_orders` (tenant_id, id), delete restrict
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `lab_reference_ranges`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `lab_test_parameter_id` | `bigint unsigned` | No |  |
| `sex` | `varchar(191)` | Yes |  |
| `min_age_days` | `bigint unsigned` | Yes |  |
| `max_age_days` | `bigint unsigned` | Yes |  |
| `lower_bound` | `decimal(18,4)` | Yes |  |
| `upper_bound` | `decimal(18,4)` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_102_lab_test_parameter_id` (tenant_id, lab_test_parameter_id)
- Unique `lab_reference_ranges_public_id_unique` (public_id)
- Unique `lab_reference_ranges_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, lab_test_parameter_id) references `lab_test_parameters` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `lab_result_versions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `lab_result_id` | `bigint unsigned` | No |  |
| `author_id` | `bigint unsigned` | No |  |
| `version` | `bigint unsigned` | No |  |
| `value` | `text` | No |  |
| `signed_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_108_author_id` (tenant_id, author_id)
- Index `ix_108_lab_result_id` (tenant_id, lab_result_id)
- Unique `lab_result_versions_public_id_unique` (public_id)
- Unique `lab_result_versions_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_108_0` (tenant_id, lab_result_id, version)
- Foreign key (tenant_id, author_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, lab_result_id) references `lab_results` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `lab_results`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `lab_order_item_id` | `bigint unsigned` | No |  |
| `lab_test_parameter_id` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_107_lab_order_item_id` (tenant_id, lab_order_item_id)
- Index `ix_107_lab_test_parameter_id` (tenant_id, lab_test_parameter_id)
- Index `ix_107_status` (tenant_id, status)
- Unique `lab_results_public_id_unique` (public_id)
- Unique `lab_results_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, lab_order_item_id) references `lab_order_items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, lab_test_parameter_id) references `lab_test_parameters` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `lab_test_parameters`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `lab_test_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `unit` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_101_lab_test_id` (tenant_id, lab_test_id)
- Unique `lab_test_parameters_public_id_unique` (public_id)
- Unique `lab_test_parameters_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_101_0` (tenant_id, lab_test_id, code)
- Foreign key (tenant_id, lab_test_id) references `lab_tests` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `lab_tests`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `service_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_100_service_id` (tenant_id, service_id)
- Index `ix_100_status` (tenant_id, status)
- Unique `lab_tests_public_id_unique` (public_id)
- Unique `lab_tests_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_100_0` (tenant_id, code)
- Foreign key (tenant_id, service_id) references `services` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `locations`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `floor_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `type` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_2_floor_id` (tenant_id, floor_id)
- Unique `locations_public_id_unique` (public_id)
- Unique `locations_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_2_0` (tenant_id, code)
- Foreign key (tenant_id, floor_id) references `floors` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `medical_record_documents`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | Yes |  |
| `storage_reference` | `varchar(191)` | No |  |
| `content_hash` | `varchar(191)` | No |  |
| `type` | `varchar(191)` | No |  |
| `version` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_119_encounter_id` (tenant_id, encounter_id)
- Index `ix_119_patient_id` (tenant_id, patient_id)
- Unique `medical_record_documents_public_id_unique` (public_id)
- Unique `medical_record_documents_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `medication_administrations`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `prescription_item_id` | `bigint unsigned` | No |  |
| `administered_by` | `bigint unsigned` | No |  |
| `dose` | `varchar(191)` | No |  |
| `administered_at` | `datetime` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_51_administered_by` (tenant_id, administered_by)
- Index `ix_51_prescription_item_id` (tenant_id, prescription_item_id)
- Index `ix_51_status` (tenant_id, status)
- Unique `medication_administrations_public_id_unique` (public_id)
- Unique `medication_administrations_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, administered_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, prescription_item_id) references `prescription_items` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `medication_indent_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `medication_indent_id` | `bigint unsigned` | No |  |
| `medicine_id` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_86_medication_indent_id` (tenant_id, medication_indent_id)
- Index `ix_86_medicine_id` (tenant_id, medicine_id)
- Unique `medication_indent_items_public_id_unique` (public_id)
- Unique `medication_indent_items_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, medication_indent_id) references `medication_indents` (tenant_id, id), delete restrict
- Foreign key (tenant_id, medicine_id) references `medicines` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `medication_indents`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `store_id` | `bigint unsigned` | No |  |
| `requested_by` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `requested_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_85_facility_id` (tenant_id, facility_id)
- Index `ix_85_requested_by` (tenant_id, requested_by)
- Index `ix_85_status` (tenant_id, status)
- Index `ix_85_store_id` (tenant_id, store_id)
- Unique `medication_indents_public_id_unique` (public_id)
- Unique `medication_indents_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, requested_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, store_id) references `stores` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `medicine_batches`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `medicine_id` | `bigint unsigned` | No |  |
| `batch_number` | `varchar(191)` | No |  |
| `expiry_date` | `date` | No |  |
| `manufacture_date` | `date` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_81_medicine_id` (tenant_id, medicine_id)
- Unique `medicine_batches_public_id_unique` (public_id)
- Unique `medicine_batches_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_81_0` (tenant_id, medicine_id, batch_number)
- Foreign key (tenant_id, medicine_id) references `medicines` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `medicine_generics`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `name` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `medicine_generics_public_id_unique` (public_id)
- Unique `medicine_generics_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_47_0` (tenant_id, name)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `medicines`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `item_id` | `bigint unsigned` | No |  |
| `medicine_generic_id` | `bigint unsigned` | No |  |
| `strength` | `varchar(191)` | No |  |
| `dosage_form` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_48_item_id` (tenant_id, item_id)
- Index `ix_48_medicine_generic_id` (tenant_id, medicine_generic_id)
- Unique `medicines_public_id_unique` (public_id)
- Unique `medicines_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_48_0` (tenant_id, item_id)
- Foreign key (tenant_id, item_id) references `items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, medicine_generic_id) references `medicine_generics` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `migrations`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `int unsigned` | No |  |
| `migration` | `varchar(255)` | No |  |
| `batch` | `int` | No |  |

Indexes and constraints

- Primary key `primary` (id)

## `model_has_permissions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `tenant_id` | `bigint unsigned` | No |  |
| `permission_id` | `bigint unsigned` | No |  |
| `model_id` | `bigint unsigned` | No |  |
| `model_type` | `varchar(160)` | No |  |

Indexes and constraints

- Index `model_has_permissions_model_id_model_type_index` (model_id, model_type)
- Index `model_has_permissions_permission_id_foreign` (permission_id)
- Index `model_has_permissions_tenant_id_model_id_foreign` (tenant_id, model_id)
- Primary key `primary` (tenant_id, permission_id, model_id, model_type)
- Foreign key (permission_id) references `permissions` (id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, model_id) references `tenant_users` (tenant_id, user_id), delete restrict

## `model_has_roles`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `tenant_id` | `bigint unsigned` | No |  |
| `role_id` | `bigint unsigned` | No |  |
| `model_id` | `bigint unsigned` | No |  |
| `model_type` | `varchar(160)` | No |  |

Indexes and constraints

- Index `model_has_roles_model_id_model_type_index` (model_id, model_type)
- Index `model_has_roles_tenant_id_model_id_foreign` (tenant_id, model_id)
- Primary key `primary` (tenant_id, role_id, model_id, model_type)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, model_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, role_id) references `roles` (tenant_id, id), delete restrict

## `notifications`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `user_id` | `bigint unsigned` | No |  |
| `type` | `varchar(120)` | No |  |
| `data` | `json` | No |  |
| `read_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `notifications_public_id_unique` (public_id)
- Index `notifications_tenant_id_user_id_read_at_index` (tenant_id, user_id, read_at)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, user_id) references `tenant_users` (tenant_id, user_id), delete restrict

## `number_sequences`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `name` | `varchar(191)` | No |  |
| `next_value` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_4_facility_id` (tenant_id, facility_id)
- Unique `number_sequences_public_id_unique` (public_id)
- Unique `number_sequences_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_4_0` (tenant_id, facility_id, name)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `nursing_assessments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `admission_id` | `bigint unsigned` | No |  |
| `nurse_id` | `bigint unsigned` | No |  |
| `assessment` | `text` | No |  |
| `recorded_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_61_admission_id` (tenant_id, admission_id)
- Index `ix_61_nurse_id` (tenant_id, nurse_id)
- Unique `nursing_assessments_public_id_unique` (public_id)
- Unique `nursing_assessments_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, admission_id) references `admissions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, nurse_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `nursing_notes`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `admission_id` | `bigint unsigned` | No |  |
| `nurse_id` | `bigint unsigned` | No |  |
| `body` | `text` | No |  |
| `recorded_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_62_admission_id` (tenant_id, admission_id)
- Index `ix_62_nurse_id` (tenant_id, nurse_id)
- Unique `nursing_notes_public_id_unique` (public_id)
- Unique `nursing_notes_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, admission_id) references `admissions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, nurse_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `operation_theatres`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_117_facility_id` (tenant_id, facility_id)
- Index `ix_117_status` (tenant_id, status)
- Unique `operation_theatres_public_id_unique` (public_id)
- Unique `operation_theatres_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_117_0` (tenant_id, facility_id, code)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `organizational_units`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `organization_id` | `bigint unsigned` | No |  |
| `parent_id` | `bigint unsigned` | Yes |  |
| `name` | `varchar(160)` | No |  |
| `code` | `varchar(40)` | No |  |
| `unit_type` | `varchar(40)` | No | hospital |
| `sort_order` | `int unsigned` | No | 0 |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Unique `org_units_tenant_org_code_unique` (tenant_id, organization_id, code)
- Index `organizational_units_organization_id_foreign` (organization_id)
- Index `organizational_units_parent_id_foreign` (parent_id)
- Unique `organizational_units_public_id_unique` (public_id)
- Unique `organizational_units_tenant_id_id_unique` (tenant_id, id)
- Index `organizational_units_tenant_id_parent_id_index` (tenant_id, parent_id)
- Index `organizational_units_tenant_id_unit_type_status_index` (tenant_id, unit_type, status)
- Primary key `primary` (id)
- Foreign key (tenant_id, organization_id) references `organizations` (tenant_id, id), delete restrict
- Foreign key (tenant_id, parent_id) references `organizational_units` (tenant_id, id), delete restrict
- Foreign key (organization_id) references `organizations` (id), delete cascade
- Foreign key (parent_id) references `organizational_units` (id), delete set null
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `organizations`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `name` | `varchar(160)` | No |  |
| `code` | `varchar(40)` | No |  |
| `organization_type` | `varchar(40)` | No | healthcare_group |
| `legal_name` | `varchar(200)` | Yes |  |
| `registration_number` | `varchar(100)` | Yes |  |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Unique `organizations_public_id_unique` (public_id)
- Unique `organizations_tenant_code_unique` (tenant_id, code)
- Unique `organizations_tenant_id_id_unique` (tenant_id, id)
- Index `organizations_tenant_id_status_index` (tenant_id, status)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `outbox_events`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `event_type` | `varchar(191)` | No |  |
| `aggregate_id` | `varchar(191)` | No |  |
| `payload` | `json` | No |  |
| `published_at` | `datetime` | Yes |  |
| `attempts` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Unique `outbox_events_public_id_unique` (public_id)
- Unique `outbox_events_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `package_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `package_id` | `bigint unsigned` | No |  |
| `service_id` | `bigint unsigned` | No |  |
| `quantity` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_18_package_id` (tenant_id, package_id)
- Index `ix_18_service_id` (tenant_id, service_id)
- Unique `package_items_public_id_unique` (public_id)
- Unique `package_items_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_18_0` (tenant_id, package_id, service_id)
- Foreign key (tenant_id, package_id) references `packages` (tenant_id, id), delete restrict
- Foreign key (tenant_id, service_id) references `services` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `packages`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `price` | `decimal(18,4)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_17_status` (tenant_id, status)
- Unique `packages_public_id_unique` (public_id)
- Unique `packages_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_17_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `password_reset_tokens`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `email` | `varchar(255)` | No |  |
| `token` | `varchar(255)` | No |  |
| `created_at` | `timestamp` | Yes |  |

Indexes and constraints

- Primary key `primary` (email)

## `patient_addresses`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `type` | `varchar(191)` | No |  |
| `line_1` | `varchar(191)` | No |  |
| `line_2` | `varchar(191)` | Yes |  |
| `city` | `varchar(191)` | No |  |
| `state` | `varchar(191)` | No |  |
| `postal_code` | `varchar(191)` | No |  |
| `country_code` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_29_patient_id` (tenant_id, patient_id)
- Unique `patient_addresses_public_id_unique` (public_id)
- Unique `patient_addresses_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `patient_advances`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `amount` | `decimal(18,4)` | No |  |
| `currency` | `varchar(191)` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_69_facility_id` (tenant_id, facility_id)
- Index `ix_69_patient_id` (tenant_id, patient_id)
- Unique `patient_advances_public_id_unique` (public_id)
- Unique `patient_advances_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_69_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `patient_allergies`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `substance` | `varchar(191)` | No |  |
| `reaction` | `text` | Yes |  |
| `severity` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_32_patient_id` (tenant_id, patient_id)
- Index `ix_32_status` (tenant_id, status)
- Unique `patient_allergies_public_id_unique` (public_id)
- Unique `patient_allergies_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `patient_consents`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `purpose` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `recorded_at` | `datetime` | No |  |
| `expires_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_31_patient_id` (tenant_id, patient_id)
- Index `ix_31_status` (tenant_id, status)
- Unique `patient_consents_public_id_unique` (public_id)
- Unique `patient_consents_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `patient_contacts`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `name` | `varchar(191)` | No |  |
| `relationship` | `varchar(191)` | No |  |
| `phone` | `varchar(191)` | Yes |  |
| `email` | `varchar(191)` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_30_patient_id` (tenant_id, patient_id)
- Unique `patient_contacts_public_id_unique` (public_id)
- Unique `patient_contacts_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `patient_identifiers`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `type` | `varchar(191)` | No |  |
| `value` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_28_patient_id` (tenant_id, patient_id)
- Unique `patient_identifiers_public_id_unique` (public_id)
- Unique `patient_identifiers_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_28_0` (tenant_id, type, value)
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `patient_medical_histories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `condition` | `varchar(191)` | No |  |
| `details` | `text` | Yes |  |
| `recorded_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_33_patient_id` (tenant_id, patient_id)
- Unique `patient_medical_histories_public_id_unique` (public_id)
- Unique `patient_medical_histories_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `patients`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `uhid` | `varchar(191)` | No |  |
| `given_name` | `varchar(191)` | No |  |
| `family_name` | `varchar(191)` | Yes |  |
| `birth_date` | `date` | Yes |  |
| `sex` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_27_facility_id` (tenant_id, facility_id)
- Index `ix_27_status` (tenant_id, status)
- Unique `patients_public_id_unique` (public_id)
- Unique `patients_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_27_0` (tenant_id, uhid)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `payment_allocations`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `payment_id` | `bigint unsigned` | No |  |
| `invoice_id` | `bigint unsigned` | No |  |
| `amount` | `decimal(18,4)` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_72_invoice_id` (tenant_id, invoice_id)
- Index `ix_72_payment_id` (tenant_id, payment_id)
- Unique `payment_allocations_public_id_unique` (public_id)
- Unique `payment_allocations_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_72_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id, invoice_id) references `invoices` (tenant_id, id), delete restrict
- Foreign key (tenant_id, payment_id) references `payments` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `payment_methods`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_21_status` (tenant_id, status)
- Unique `payment_methods_public_id_unique` (public_id)
- Unique `payment_methods_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_21_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `payments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `patient_id` | `bigint unsigned` | No |  |
| `payment_method_id` | `bigint unsigned` | No |  |
| `cashier_session_id` | `bigint unsigned` | Yes |  |
| `amount` | `decimal(18,4)` | No |  |
| `currency` | `varchar(191)` | No |  |
| `reference` | `varchar(191)` | Yes |  |
| `paid_at` | `datetime` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_71_cashier_session_id` (tenant_id, cashier_session_id)
- Index `ix_71_facility_id` (tenant_id, facility_id)
- Index `ix_71_patient_id` (tenant_id, patient_id)
- Index `ix_71_payment_method_id` (tenant_id, payment_method_id)
- Unique `payments_public_id_unique` (public_id)
- Unique `payments_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_71_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id, cashier_session_id) references `cashier_sessions` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, patient_id) references `patients` (tenant_id, id), delete restrict
- Foreign key (tenant_id, payment_method_id) references `payment_methods` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `performance_targets`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `kpi_definition_id` | `bigint unsigned` | No |  |
| `period_type` | `varchar(20)` | No |  |
| `period_start` | `date` | No |  |
| `period_end` | `date` | No |  |
| `scope_key` | `varchar(120)` | No | tenant |
| `target_value` | `decimal(18,4)` | No |  |
| `currency` | `char(3)` | Yes |  |
| `status` | `varchar(20)` | No | active |
| `created_by` | `bigint unsigned` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Index `performance_targets_created_by_foreign` (created_by)
- Index `performance_targets_kpi_definition_id_foreign` (kpi_definition_id)
- Unique `performance_targets_public_id_unique` (public_id)
- Unique `performance_targets_scope_unique` (tenant_id, kpi_definition_id, period_type, period_start, scope_key)
- Unique `performance_targets_tenant_id_id_unique` (tenant_id, id)
- Index `performance_targets_tenant_id_period_start_period_end_index` (tenant_id, period_start, period_end)
- Primary key `primary` (id)
- Foreign key (tenant_id, kpi_definition_id) references `kpi_definitions` (tenant_id, id), delete restrict
- Foreign key (created_by) references `users` (id), delete set null
- Foreign key (kpi_definition_id) references `kpi_definitions` (id), delete cascade
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `permissions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `module` | `varchar(80)` | No |  |
| `name` | `varchar(120)` | No |  |
| `code` | `varchar(140)` | No |  |
| `action` | `varchar(40)` | No |  |
| `description` | `varchar(500)` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |
| `guard_name` | `varchar(40)` | No | api |

Indexes and constraints

- Unique `permissions_code_guard_name_unique` (code, guard_name)
- Unique `permissions_code_unique` (code)
- Index `permissions_module_action_index` (module, action)
- Unique `permissions_public_id_unique` (public_id)
- Primary key `primary` (id)

## `pharmacy_returns`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `dispensation_item_id` | `bigint unsigned` | No |  |
| `received_by` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `reason` | `text` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_89_dispensation_item_id` (tenant_id, dispensation_item_id)
- Index `ix_89_received_by` (tenant_id, received_by)
- Unique `pharmacy_returns_public_id_unique` (public_id)
- Unique `pharmacy_returns_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Unique `uq_89_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id, dispensation_item_id) references `dispensation_items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, received_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `practitioner_schedules`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `doctor_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `department_id` | `bigint unsigned` | No |  |
| `starts_at` | `datetime` | No |  |
| `ends_at` | `datetime` | No |  |
| `slot_minutes` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_12_department_id` (tenant_id, department_id)
- Index `ix_12_doctor_id` (tenant_id, doctor_id)
- Index `ix_12_facility_id` (tenant_id, facility_id)
- Unique `practitioner_schedules_public_id_unique` (public_id)
- Unique `practitioner_schedules_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, doctor_id) references `doctors` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `prescription_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `prescription_id` | `bigint unsigned` | No |  |
| `medicine_id` | `bigint unsigned` | No |  |
| `dose` | `varchar(191)` | No |  |
| `route` | `varchar(191)` | No |  |
| `frequency` | `varchar(191)` | No |  |
| `duration_days` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_50_medicine_id` (tenant_id, medicine_id)
- Index `ix_50_prescription_id` (tenant_id, prescription_id)
- Unique `prescription_items_public_id_unique` (public_id)
- Unique `prescription_items_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, medicine_id) references `medicines` (tenant_id, id), delete restrict
- Foreign key (tenant_id, prescription_id) references `prescriptions` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `prescriptions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `prescribed_by` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `prescribed_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_49_encounter_id` (tenant_id, encounter_id)
- Index `ix_49_prescribed_by` (tenant_id, prescribed_by)
- Index `ix_49_status` (tenant_id, status)
- Unique `prescriptions_public_id_unique` (public_id)
- Unique `prescriptions_tenant_id_id_unique` (tenant_id, id)
- Primary key `primary` (id)
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id, prescribed_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `procedure_codes`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `system` | `varchar(191)` | No |  |
| `code` | `varchar(191)` | No |  |
| `description` | `text` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `procedure_codes_public_id_unique` (public_id)
- Unique `procedure_codes_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_20_0` (tenant_id, system, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `purchase_order_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `purchase_order_id` | `bigint unsigned` | No |  |
| `item_id` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `unit_price` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_94_item_id` (tenant_id, item_id)
- Index `ix_94_purchase_order_id` (tenant_id, purchase_order_id)
- Primary key `primary` (id)
- Unique `purchase_order_items_public_id_unique` (public_id)
- Unique `purchase_order_items_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, item_id) references `items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, purchase_order_id) references `purchase_orders` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `purchase_orders`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `vendor_id` | `bigint unsigned` | No |  |
| `purchase_request_id` | `bigint unsigned` | Yes |  |
| `number` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `currency` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_93_facility_id` (tenant_id, facility_id)
- Index `ix_93_purchase_request_id` (tenant_id, purchase_request_id)
- Index `ix_93_status` (tenant_id, status)
- Index `ix_93_vendor_id` (tenant_id, vendor_id)
- Primary key `primary` (id)
- Unique `purchase_orders_public_id_unique` (public_id)
- Unique `purchase_orders_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_93_0` (tenant_id, number)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, purchase_request_id) references `purchase_requests` (tenant_id, id), delete restrict
- Foreign key (tenant_id, vendor_id) references `vendors` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `purchase_request_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `purchase_request_id` | `bigint unsigned` | No |  |
| `item_id` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_92_item_id` (tenant_id, item_id)
- Index `ix_92_purchase_request_id` (tenant_id, purchase_request_id)
- Primary key `primary` (id)
- Unique `purchase_request_items_public_id_unique` (public_id)
- Unique `purchase_request_items_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, item_id) references `items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, purchase_request_id) references `purchase_requests` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `purchase_requests`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `requested_by` | `bigint unsigned` | No |  |
| `number` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_91_facility_id` (tenant_id, facility_id)
- Index `ix_91_requested_by` (tenant_id, requested_by)
- Index `ix_91_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `purchase_requests_public_id_unique` (public_id)
- Unique `purchase_requests_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_91_0` (tenant_id, number)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, requested_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `queue_tokens`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `appointment_id` | `bigint unsigned` | No |  |
| `token_number` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `issued_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_36_appointment_id` (tenant_id, appointment_id)
- Index `ix_36_facility_id` (tenant_id, facility_id)
- Index `ix_36_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `queue_tokens_public_id_unique` (public_id)
- Unique `queue_tokens_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, appointment_id) references `appointments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `radiology_modalities`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_111_facility_id` (tenant_id, facility_id)
- Index `ix_111_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `radiology_modalities_public_id_unique` (public_id)
- Unique `radiology_modalities_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_111_0` (tenant_id, facility_id, code)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `radiology_orders`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `service_id` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `ordered_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_112_encounter_id` (tenant_id, encounter_id)
- Index `ix_112_service_id` (tenant_id, service_id)
- Index `ix_112_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `radiology_orders_public_id_unique` (public_id)
- Unique `radiology_orders_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id, service_id) references `services` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `radiology_report_versions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `radiology_report_id` | `bigint unsigned` | No |  |
| `author_id` | `bigint unsigned` | No |  |
| `version` | `bigint unsigned` | No |  |
| `body` | `text` | No |  |
| `signed_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_115_author_id` (tenant_id, author_id)
- Index `ix_115_radiology_report_id` (tenant_id, radiology_report_id)
- Primary key `primary` (id)
- Unique `radiology_report_versions_public_id_unique` (public_id)
- Unique `radiology_report_versions_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_115_0` (tenant_id, radiology_report_id, version)
- Foreign key (tenant_id, author_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, radiology_report_id) references `radiology_reports` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `radiology_reports`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `radiology_order_id` | `bigint unsigned` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_114_radiology_order_id` (tenant_id, radiology_order_id)
- Index `ix_114_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `radiology_reports_public_id_unique` (public_id)
- Unique `radiology_reports_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, radiology_order_id) references `radiology_orders` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `radiology_schedules`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `radiology_order_id` | `bigint unsigned` | No |  |
| `radiology_modality_id` | `bigint unsigned` | No |  |
| `starts_at` | `datetime` | No |  |
| `ends_at` | `datetime` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_113_radiology_modality_id` (tenant_id, radiology_modality_id)
- Index `ix_113_radiology_order_id` (tenant_id, radiology_order_id)
- Index `ix_113_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `radiology_schedules_public_id_unique` (public_id)
- Unique `radiology_schedules_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, radiology_modality_id) references `radiology_modalities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, radiology_order_id) references `radiology_orders` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `refunds`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `payment_id` | `bigint unsigned` | No |  |
| `approved_by` | `bigint unsigned` | No |  |
| `amount` | `decimal(18,4)` | No |  |
| `reason` | `text` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_73_approved_by` (tenant_id, approved_by)
- Index `ix_73_payment_id` (tenant_id, payment_id)
- Primary key `primary` (id)
- Unique `refunds_public_id_unique` (public_id)
- Unique `refunds_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_73_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id, approved_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, payment_id) references `payments` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `role_permissions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `role_id` | `bigint unsigned` | No |  |
| `permission_id` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Primary key `primary` (id)
- Index `role_permissions_permission_id_foreign` (permission_id)
- Unique `role_permissions_unique` (role_id, permission_id)
- Foreign key (permission_id) references `permissions` (id), delete cascade
- Foreign key (role_id) references `roles` (id), delete cascade

## `roles`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `name` | `varchar(100)` | No |  |
| `slug` | `varchar(100)` | No |  |
| `description` | `varchar(500)` | Yes |  |
| `is_system` | `tinyint(1)` | No | 0 |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |
| `guard_name` | `varchar(40)` | No | api |

Indexes and constraints

- Primary key `primary` (id)
- Unique `roles_public_id_unique` (public_id)
- Unique `roles_tenant_id_id_unique` (tenant_id, id)
- Unique `roles_tenant_id_name_guard_name_unique` (tenant_id, name, guard_name)
- Index `roles_tenant_id_status_index` (tenant_id, status)
- Unique `roles_tenant_slug_unique` (tenant_id, slug)
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `rooms`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `ward_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_53_status` (tenant_id, status)
- Index `ix_53_ward_id` (tenant_id, ward_id)
- Primary key `primary` (id)
- Unique `rooms_public_id_unique` (public_id)
- Unique `rooms_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_53_0` (tenant_id, ward_id, code)
- Foreign key (tenant_id, ward_id) references `wards` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `service_categories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_13_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `service_categories_public_id_unique` (public_id)
- Unique `service_categories_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_13_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `services`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `service_category_id` | `bigint unsigned` | No |  |
| `department_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_14_department_id` (tenant_id, department_id)
- Index `ix_14_service_category_id` (tenant_id, service_category_id)
- Index `ix_14_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `services_public_id_unique` (public_id)
- Unique `services_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_14_0` (tenant_id, code)
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, service_category_id) references `service_categories` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `sessions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `varchar(255)` | No |  |
| `user_id` | `bigint unsigned` | Yes |  |
| `ip_address` | `varchar(45)` | Yes |  |
| `user_agent` | `text` | Yes |  |
| `payload` | `longtext` | No |  |
| `last_activity` | `int` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Index `sessions_last_activity_index` (last_activity)
- Index `sessions_user_id_index` (user_id)

## `specialties`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `department_id` | `bigint unsigned` | Yes |  |
| `name` | `varchar(120)` | No |  |
| `code` | `varchar(40)` | No |  |
| `description` | `varchar(500)` | Yes |  |
| `status` | `varchar(20)` | No | active |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Index `specialties_department_id_foreign` (department_id)
- Unique `specialties_public_id_unique` (public_id)
- Unique `specialties_tenant_code_unique` (tenant_id, code)
- Index `specialties_tenant_id_department_id_index` (tenant_id, department_id)
- Unique `specialties_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (department_id) references `departments` (id), delete set null
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `specimen_status_histories`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `specimen_id` | `bigint unsigned` | No |  |
| `actor_id` | `bigint unsigned` | No |  |
| `from_status` | `varchar(191)` | No |  |
| `to_status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_106_actor_id` (tenant_id, actor_id)
- Index `ix_106_specimen_id` (tenant_id, specimen_id)
- Primary key `primary` (id)
- Unique `specimen_status_histories_public_id_unique` (public_id)
- Unique `specimen_status_histories_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, actor_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, specimen_id) references `specimens` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `specimens`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `lab_order_item_id` | `bigint unsigned` | No |  |
| `barcode` | `varchar(191)` | No |  |
| `type` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `collected_at` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_105_lab_order_item_id` (tenant_id, lab_order_item_id)
- Index `ix_105_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `specimens_public_id_unique` (public_id)
- Unique `specimens_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_105_0` (tenant_id, barcode)
- Foreign key (tenant_id, lab_order_item_id) references `lab_order_items` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `stock_adjustments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `store_id` | `bigint unsigned` | No |  |
| `item_id` | `bigint unsigned` | No |  |
| `actor_id` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `reason` | `text` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_99_actor_id` (tenant_id, actor_id)
- Index `ix_99_item_id` (tenant_id, item_id)
- Index `ix_99_store_id` (tenant_id, store_id)
- Primary key `primary` (id)
- Unique `stock_adjustments_public_id_unique` (public_id)
- Unique `stock_adjustments_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_99_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id, actor_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, item_id) references `items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, store_id) references `stores` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `stock_balances`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `store_id` | `bigint unsigned` | No |  |
| `item_id` | `bigint unsigned` | No |  |
| `quantity` | `decimal(18,4)` | No |  |
| `medicine_batch_id` | `bigint unsigned` | Yes |  |
| `batch_key` | `bigint unsigned` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_83_item_id` (tenant_id, item_id)
- Index `ix_83_store_id` (tenant_id, store_id)
- Primary key `primary` (id)
- Unique `stock_balances_public_id_unique` (public_id)
- Unique `stock_balances_tenant_id_id_unique` (tenant_id, id)
- Index `stock_balances_tenant_id_medicine_batch_id_foreign` (tenant_id, medicine_batch_id)
- Unique `uq_83_0` (tenant_id, store_id, item_id, batch_key)
- Foreign key (tenant_id, item_id) references `items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, store_id) references `stores` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict
- Foreign key (tenant_id, medicine_batch_id) references `medicine_batches` (tenant_id, id), delete restrict

## `stock_movements`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `store_id` | `bigint unsigned` | No |  |
| `item_id` | `bigint unsigned` | No |  |
| `medicine_batch_id` | `bigint unsigned` | Yes |  |
| `quantity` | `decimal(18,4)` | No |  |
| `unit_cost` | `decimal(18,4)` | No |  |
| `type` | `varchar(191)` | No |  |
| `idempotency_key` | `varchar(191)` | No |  |
| `occurred_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_84_item_id` (tenant_id, item_id)
- Index `ix_84_medicine_batch_id` (tenant_id, medicine_batch_id)
- Index `ix_84_store_id` (tenant_id, store_id)
- Primary key `primary` (id)
- Unique `stock_movements_public_id_unique` (public_id)
- Unique `stock_movements_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_84_0` (tenant_id, idempotency_key)
- Foreign key (tenant_id, item_id) references `items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, medicine_batch_id) references `medicine_batches` (tenant_id, id), delete restrict
- Foreign key (tenant_id, store_id) references `stores` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `stock_transfer_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `stock_transfer_id` | `bigint unsigned` | No |  |
| `item_id` | `bigint unsigned` | No |  |
| `medicine_batch_id` | `bigint unsigned` | Yes |  |
| `quantity` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_98_item_id` (tenant_id, item_id)
- Index `ix_98_medicine_batch_id` (tenant_id, medicine_batch_id)
- Index `ix_98_stock_transfer_id` (tenant_id, stock_transfer_id)
- Primary key `primary` (id)
- Unique `stock_transfer_items_public_id_unique` (public_id)
- Unique `stock_transfer_items_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, item_id) references `items` (tenant_id, id), delete restrict
- Foreign key (tenant_id, medicine_batch_id) references `medicine_batches` (tenant_id, id), delete restrict
- Foreign key (tenant_id, stock_transfer_id) references `stock_transfers` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `stock_transfers`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `from_store_id` | `bigint unsigned` | No |  |
| `to_store_id` | `bigint unsigned` | No |  |
| `number` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_97_from_store_id` (tenant_id, from_store_id)
- Index `ix_97_status` (tenant_id, status)
- Index `ix_97_to_store_id` (tenant_id, to_store_id)
- Primary key `primary` (id)
- Unique `stock_transfers_public_id_unique` (public_id)
- Unique `stock_transfers_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_97_0` (tenant_id, number)
- Foreign key (tenant_id, from_store_id) references `stores` (tenant_id, id), delete restrict
- Foreign key (tenant_id, to_store_id) references `stores` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `stores`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_82_facility_id` (tenant_id, facility_id)
- Index `ix_82_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `stores_public_id_unique` (public_id)
- Unique `stores_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_82_0` (tenant_id, facility_id, code)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `surgical_cases`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `operation_theatre_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `doctor_id` | `bigint unsigned` | No |  |
| `starts_at` | `datetime` | No |  |
| `ends_at` | `datetime` | Yes |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_118_doctor_id` (tenant_id, doctor_id)
- Index `ix_118_encounter_id` (tenant_id, encounter_id)
- Index `ix_118_operation_theatre_id` (tenant_id, operation_theatre_id)
- Index `ix_118_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `surgical_cases_public_id_unique` (public_id)
- Unique `surgical_cases_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, doctor_id) references `doctors` (tenant_id, id), delete restrict
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id, operation_theatre_id) references `operation_theatres` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `system_settings`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `key` | `varchar(191)` | No |  |
| `value` | `json` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `system_settings_public_id_unique` (public_id)
- Unique `system_settings_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_3_0` (tenant_id, facility_id, key)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `tariff_items`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `tariff_plan_id` | `bigint unsigned` | No |  |
| `service_id` | `bigint unsigned` | No |  |
| `price` | `decimal(18,4)` | No |  |
| `effective_from` | `datetime` | No |  |
| `effective_until` | `datetime` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_16_service_id` (tenant_id, service_id)
- Index `ix_16_tariff_plan_id` (tenant_id, tariff_plan_id)
- Primary key `primary` (id)
- Unique `tariff_items_public_id_unique` (public_id)
- Unique `tariff_items_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_16_0` (tenant_id, tariff_plan_id, service_id, effective_from)
- Foreign key (tenant_id, service_id) references `services` (tenant_id, id), delete restrict
- Foreign key (tenant_id, tariff_plan_id) references `tariff_plans` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `tariff_plans`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `currency` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_15_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `tariff_plans_public_id_unique` (public_id)
- Unique `tariff_plans_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_15_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `tax_rates`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `rate` | `decimal(18,4)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `tax_rates_public_id_unique` (public_id)
- Unique `tax_rates_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_25_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `tenant_settings`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `setting_group` | `varchar(80)` | No | general |
| `setting_key` | `varchar(120)` | No |  |
| `setting_value` | `longtext` | Yes |  |
| `value_type` | `varchar(20)` | No | string |
| `is_encrypted` | `tinyint(1)` | No | 0 |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `tenant_settings_public_id_unique` (public_id)
- Unique `tenant_settings_tenant_id_id_unique` (tenant_id, id)
- Index `tenant_settings_tenant_id_setting_group_index` (tenant_id, setting_group)
- Unique `tenant_settings_unique` (tenant_id, setting_group, setting_key)
- Foreign key (tenant_id) references `tenants` (id), delete cascade

## `tenant_users`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `user_id` | `bigint unsigned` | No |  |
| `membership_status` | `varchar(20)` | No | active |
| `joined_at` | `timestamp` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `tenant_users_public_id_unique` (public_id)
- Unique `tenant_users_tenant_id_id_unique` (tenant_id, id)
- Index `tenant_users_tenant_id_membership_status_index` (tenant_id, membership_status)
- Unique `tenant_users_tenant_user_unique` (tenant_id, user_id)
- Index `tenant_users_user_id_foreign` (user_id)
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (user_id) references `users` (id), delete cascade

## `tenants`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `name` | `varchar(160)` | No |  |
| `slug` | `varchar(100)` | No |  |
| `code` | `varchar(40)` | No |  |
| `tenant_type` | `varchar(40)` | No | hospital_group |
| `status` | `varchar(20)` | No | active |
| `timezone` | `varchar(64)` | No | Asia/Kolkata |
| `currency` | `char(3)` | No | INR |
| `financial_year_start_month` | `tinyint unsigned` | No | 4 |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `tenants_code_unique` (code)
- Unique `tenants_public_id_unique` (public_id)
- Unique `tenants_slug_unique` (slug)
- Index `tenants_status_index` (status)

## `triage_assessments`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `emergency_encounter_id` | `bigint unsigned` | No |  |
| `assessed_by` | `bigint unsigned` | No |  |
| `acuity` | `bigint unsigned` | No |  |
| `observations` | `text` | No |  |
| `assessed_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_60_assessed_by` (tenant_id, assessed_by)
- Index `ix_60_emergency_encounter_id` (tenant_id, emergency_encounter_id)
- Primary key `primary` (id)
- Unique `triage_assessments_public_id_unique` (public_id)
- Unique `triage_assessments_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, assessed_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id, emergency_encounter_id) references `emergency_encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `units_of_measure`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `units_of_measure_public_id_unique` (public_id)
- Unique `units_of_measure_tenant_id_id_unique` (tenant_id, id)
- Unique `uq_24_0` (tenant_id, code)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `user_department_access`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `tenant_user_id` | `bigint unsigned` | No |  |
| `department_id` | `bigint unsigned` | No |  |
| `access_level` | `varchar(20)` | No | read |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Index `user_department_access_department_id_foreign` (department_id)
- Unique `user_department_access_public_id_unique` (public_id)
- Index `user_department_access_tenant_id_department_id_index` (tenant_id, department_id)
- Unique `user_department_access_tenant_id_id_unique` (tenant_id, id)
- Index `user_department_access_tenant_user_id_foreign` (tenant_user_id)
- Unique `user_dept_access_unique` (tenant_id, tenant_user_id, department_id)
- Foreign key (tenant_id, tenant_user_id) references `tenant_users` (tenant_id, id), delete restrict
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (department_id) references `departments` (id), delete cascade
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_user_id) references `tenant_users` (id), delete cascade

## `user_facilities`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `user_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_10_facility_id` (tenant_id, facility_id)
- Index `ix_10_user_id` (tenant_id, user_id)
- Primary key `primary` (id)
- Unique `uq_10_0` (tenant_id, user_id, facility_id)
- Unique `user_facilities_public_id_unique` (public_id)
- Unique `user_facilities_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id, user_id) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `user_organization_access`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `tenant_user_id` | `bigint unsigned` | No |  |
| `organizational_unit_id` | `bigint unsigned` | No |  |
| `access_level` | `varchar(20)` | No | read |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `user_org_access_unique` (tenant_id, tenant_user_id, organizational_unit_id)
- Index `user_organization_access_organizational_unit_id_foreign` (organizational_unit_id)
- Unique `user_organization_access_public_id_unique` (public_id)
- Unique `user_organization_access_tenant_id_id_unique` (tenant_id, id)
- Index `user_organization_access_tenant_id_organizational_unit_id_index` (tenant_id, organizational_unit_id)
- Index `user_organization_access_tenant_user_id_foreign` (tenant_user_id)
- Foreign key (tenant_id, tenant_user_id) references `tenant_users` (tenant_id, id), delete restrict
- Foreign key (tenant_id, organizational_unit_id) references `organizational_units` (tenant_id, id), delete restrict
- Foreign key (organizational_unit_id) references `organizational_units` (id), delete cascade
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_user_id) references `tenant_users` (id), delete cascade

## `user_roles`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `tenant_user_id` | `bigint unsigned` | No |  |
| `role_id` | `bigint unsigned` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `user_roles_membership_role_unique` (tenant_id, tenant_user_id, role_id)
- Unique `user_roles_public_id_unique` (public_id)
- Index `user_roles_role_id_foreign` (role_id)
- Unique `user_roles_tenant_id_id_unique` (tenant_id, id)
- Index `user_roles_tenant_id_role_id_index` (tenant_id, role_id)
- Index `user_roles_tenant_user_id_foreign` (tenant_user_id)
- Foreign key (tenant_id, tenant_user_id) references `tenant_users` (tenant_id, id), delete restrict
- Foreign key (tenant_id, role_id) references `roles` (tenant_id, id), delete restrict
- Foreign key (role_id) references `roles` (id), delete cascade
- Foreign key (tenant_id) references `tenants` (id), delete cascade
- Foreign key (tenant_user_id) references `tenant_users` (id), delete cascade

## `users`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `name` | `varchar(255)` | No |  |
| `email` | `varchar(255)` | No |  |
| `email_verified_at` | `timestamp` | Yes |  |
| `password` | `varchar(255)` | No |  |
| `remember_token` | `varchar(100)` | Yes |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |
| `phone` | `varchar(30)` | Yes |  |
| `status` | `varchar(20)` | No | active |
| `last_login_at` | `timestamp` | Yes |  |
| `deleted_at` | `timestamp` | Yes |  |
| `public_id` | `char(26)` | No |  |

Indexes and constraints

- Primary key `primary` (id)
- Unique `users_email_unique` (email)
- Index `users_phone_index` (phone)
- Unique `users_public_id_unique` (public_id)
- Index `users_status_index` (status)

## `vendors`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `tax_number` | `varchar(191)` | Yes |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_90_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_90_0` (tenant_id, code)
- Unique `vendors_public_id_unique` (public_id)
- Unique `vendors_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `vital_signs`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `encounter_id` | `bigint unsigned` | No |  |
| `recorded_by` | `bigint unsigned` | No |  |
| `type` | `varchar(191)` | No |  |
| `value` | `decimal(18,4)` | No |  |
| `unit` | `varchar(191)` | No |  |
| `recorded_at` | `datetime` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_39_encounter_id` (tenant_id, encounter_id)
- Index `ix_39_recorded_by` (tenant_id, recorded_by)
- Primary key `primary` (id)
- Unique `vital_signs_public_id_unique` (public_id)
- Unique `vital_signs_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, encounter_id) references `encounters` (tenant_id, id), delete restrict
- Foreign key (tenant_id, recorded_by) references `tenant_users` (tenant_id, user_id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `wards`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `facility_id` | `bigint unsigned` | No |  |
| `department_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_52_department_id` (tenant_id, department_id)
- Index `ix_52_facility_id` (tenant_id, facility_id)
- Index `ix_52_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_52_0` (tenant_id, facility_id, code)
- Unique `wards_public_id_unique` (public_id)
- Unique `wards_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, department_id) references `departments` (tenant_id, id), delete restrict
- Foreign key (tenant_id, facility_id) references `facilities` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `workflow_definitions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `code` | `varchar(191)` | No |  |
| `name` | `varchar(191)` | No |  |
| `status` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_5_status` (tenant_id, status)
- Primary key `primary` (id)
- Unique `uq_5_0` (tenant_id, code)
- Unique `workflow_definitions_public_id_unique` (public_id)
- Unique `workflow_definitions_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id) references `tenants` (id), delete restrict

## `workflow_transitions`

| Column | Type | Nullable | Default |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | No |  |
| `public_id` | `char(26)` | No |  |
| `tenant_id` | `bigint unsigned` | No |  |
| `workflow_definition_id` | `bigint unsigned` | No |  |
| `from_status` | `varchar(191)` | No |  |
| `to_status` | `varchar(191)` | No |  |
| `permission_code` | `varchar(191)` | No |  |
| `created_at` | `timestamp` | Yes |  |
| `updated_at` | `timestamp` | Yes |  |

Indexes and constraints

- Index `ix_6_workflow_definition_id` (tenant_id, workflow_definition_id)
- Primary key `primary` (id)
- Unique `uq_6_0` (tenant_id, workflow_definition_id, from_status, to_status)
- Unique `workflow_transitions_public_id_unique` (public_id)
- Unique `workflow_transitions_tenant_id_id_unique` (tenant_id, id)
- Foreign key (tenant_id, workflow_definition_id) references `workflow_definitions` (tenant_id, id), delete restrict
- Foreign key (tenant_id) references `tenants` (id), delete restrict

