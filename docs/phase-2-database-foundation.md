# Phase 2 database foundation

## Existing schema and compatibility

The local Laravel database was configured as MySQL, and `hospintel` did not exist when queried. Existing migration filenames and the administration, doctor, KPI and audit tables are retained. The second users migration extends the first users table. The employee assignment index has a shorter name compatible with MySQL's 64-character identifier limit.

All new business tables use separate ordered migration files. The legacy Laravel infrastructure migrations retain their grouped password reset, session, cache and job tables for migration history compatibility.

The application uses existing `doctors` for the practitioner master, `role_permissions` for the role-to-permission mapping, and `user_department_access` for department access. Existing `tenant_settings` holds tenant-wide settings and `system_settings` holds facility-specific settings. Existing `user_roles` is retained for historical compatibility and its assignments are copied to `model_has_roles`. Phase 3 must switch authorization to a single canonical Spatie configuration and prevent writes to the legacy assignment path.

## Data conventions

- Numeric internal primary keys and unique ULID public identifiers for business entities.
- UTC database session timezone. Tenant timezones and currency remain in the tenant master.
- Tenant-owned models require an explicit scoped `TenantContext`. Without a context, reads return no records and model writes fail. Context assignment is reserved for trusted application code.
- Tenant-owned foreign keys include the tenant ID wherever the parent is tenant-owned. User actor references in new tables resolve through the tenant membership key.
- Facility-level resources use facility foreign keys. Child records inherit their facility through the parent. Facility membership enforcement and authenticated context switching belong in Phase 3.
- Financial amounts and stock quantities use decimal(18,4).
- UHID uniqueness is tenant-wide. Financial posting records and stock movements have unique tenant idempotency keys.
- Active bed allocations use generated keys with unique indexes for both bed and admission. Released records retain history.
- Stock balances distinguish batches and non-batched items. Batch/item and same-facility validation are obligations of transaction services.
- Clinical note, lab result, radiology report and discharge summary revisions are immutable and versioned. Financial ledger entries and stock movements are protected by database triggers. Corrections append compensating records.
- JSON is reserved for flexible values, notification payloads, outbox payloads and integration configuration. Integration secrets must be referenced through encrypted configuration in a later phase.

## Module boundaries and dependencies

The following boundaries describe database ownership and service dependencies. Business workflows are pending unless implemented in a later phase.

| Module | Primary records | Depends on |
| --- | --- | --- |
| Authentication | users, sessions, password reset tokens | tenancy, authorization |
| User management | users, tenant_users, employees | organization, facilities |
| Roles and permissions | roles, permissions, role_permissions, model_has_roles, model_has_permissions | users, tenancy |
| Organization | tenants, organizations, organizational_units | tenancy |
| Hospital and facilities | facilities, buildings, floors, locations | organization |
| Departments | departments, user_department_access | organization, users |
| Master configuration | services, service_categories, tariff_plans, tariff_items, packages, package_items, diagnosis_codes, procedure_codes, tax_rates, units_of_measure, document_templates | departments, organization |
| Patient management | patients, patient identifiers, contacts, addresses, consents, allergies, medical histories | facilities, tenancy |
| Doctor management | doctors, specialties, doctor assignments, practitioner schedules | employees, departments, facilities |
| Appointment management | appointments, appointment_slots | patients, doctor schedules |
| Queue management | queue_tokens | appointments, facilities |
| OPD | encounters, encounter_status_histories | patients, appointments, doctors |
| IPD | admissions, admission_status_histories | encounters, bed management |
| Emergency | emergency_encounters, triage_assessments | encounters, nursing |
| Bed management | wards, rooms, beds, bed_allocations, bed_transfers | facilities, admissions |
| EMR/EHR | vital_signs, clinical_notes, clinical_note_versions, diagnoses | encounters, patients |
| Nursing | nursing_assessments, nursing_notes, medication_administrations | admissions, prescriptions |
| Clinical orders | clinical_orders, clinical_order_items | encounters, services |
| Prescriptions | prescriptions, prescription_items | encounters, medicines |
| Billing and revenue cycle | invoices, invoice_items, payments, allocations, advances, refunds, adjustments, ledger entries, cashier sessions | patients, tariffs, facilities |
| Pharmacy | medicines, medicine_generics, medicine_batches, indents, dispensations, returns | prescriptions, inventory |
| Laboratory | lab_tests, lab parameters, reference ranges, lab orders, specimens, results, versions, critical alerts | services, clinical orders |
| Radiology and PACS | radiology modalities, schedules, orders, reports, versions, DICOM studies | services, clinical orders, secure storage |
| Operation theatre | operation_theatres, surgical_cases | facilities, encounters, doctors |
| Inventory | items, categories, stores, balances, movements, transfers, adjustments | facilities, units of measure |
| Purchase | purchase requests, orders, receipts and items | inventory, vendors |
| Vendors | vendors | tenancy |
| Insurance and TPA | insurance_companies, corporate_companies, claims, claim_items | patients, billing |
| Discharge | discharge_requests, clearances, summaries | admissions, billing, nursing |
| Medical records | medical_record_documents, signed document versions | patients, clinical encounters, secure storage |
| Reports and MIS | KPI definitions, performance targets | all authorized source modules |
| Executive dashboard | dashboard_definitions, dashboard_widgets | reports and MIS |
| Notifications | notifications | users, events |
| Workflow and approvals | workflow_definitions, transitions, approval_requests, histories | users, authorization |
| Audit | audit_logs | authenticated context, protected actions |
| System settings | tenant_settings, system_settings, number_sequences | tenants, facilities |
| External integrations | integration_endpoints, outbox_events | authorized module events |

## Follow-up requirements

Priority 1 (Phase 3) - JWT, verified tenant/facility membership, Spatie configuration and role seeding, audited access, permission policies and encrypted storage. Model scope is a database access foundation and must be coupled to verified identity and membership in middleware.

Priority 2 (Phase 4) - Validation, API resources, transactions, business status transitions, authorization, idempotent responses, row locking, outbox dispatch, stock and financial reconciliation. Some statuses have enum casts already. The remaining workflow state machines must be finalized by their respective services.

Priority 3 (Phases 5–7) - frontend layout, master screens, patient registration, appointment capacity and OPD.

Priority 4 (Phase 8 and subsequent module releases) - dashboard, expanded factories and tests, clinical signature workflow, retention/consent policies, external interoperability and operational verification.

## Verification commands

```powershell
$env:Path = 'C:\laragon\bin\php\php-8.5.12-1-Win32-vs17-x64;' + $env:Path
php artisan test
php scripts/verify-mysql-schema.php
php scripts/verify-mysql-schema.php --tests --docs
php scripts/generate-database-docs.php
```

The verification script creates a random local MySQL schema, migrates/seeds or runs tests within that schema, and removes only the temporary schema. The dictionary generator reads schema metadata only. Use --docs with MySQL verification to generate the MySQL dictionary, or run the standalone generator for an in-memory SQLite version.

See [data dictionary](database-dictionary.md) and [entity relationship diagram](database-erd.md).

## Phase verification results

| Check | Result |
| --- | --- |
| Migration inventory | 200 migration files, including existing migrations and constraint/backfill migrations |
| Executed schema | 158 tables on MySQL 8.4.3 and SQLite |
| Eloquent inventory | 148 concrete model classes, plus 2 shared base models |
| Synthetic factories | 27 |
| SQLite test suite | 12 passed, 772 assertions |
| MySQL test suite | 12 passed, 772 assertions |
| Synthetic seeding | Passed on MySQL and SQLite |
| Pint formatting | Passed |
| Composer validation and PHP 8.5 platform requirements | Passed |
| Relationship resolution | All declared Eloquent relations in the model files resolved to migrated tables |

The MySQL data dictionary was generated from the temporary test schema. Temporary verification schemas were removed when each run finished. The configured application database was not migrated or reset. Full workflow concurrency tests, signed-document services, facility authorization, static type analysis and deployment verification are still pending.
