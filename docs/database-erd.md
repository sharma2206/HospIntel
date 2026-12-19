# Entity relationship diagram

All migrated tables and declared foreign keys are represented below. The data dictionary records composite foreign keys and unique constraints.

```mermaid
erDiagram
    admission_status_histories {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint admission_id FK
        bigint actor_id FK
        varchar from_status
        varchar to_status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ admission_status_histories : "tenant_id"
    tenant_users ||--o{ admission_status_histories : "tenant_id, actor_id"
    admissions ||--o{ admission_status_histories : "tenant_id, admission_id"
    admissions {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint encounter_id FK
        varchar status
        datetime admitted_at
        datetime discharged_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ admissions : "tenant_id"
    encounters ||--o| admissions : "tenant_id, encounter_id"
    facilities ||--o{ admissions : "tenant_id, facility_id"
    appointment_slots {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint practitioner_schedule_id FK
        datetime starts_at
        datetime ends_at
        bigint capacity
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ appointment_slots : "tenant_id"
    practitioner_schedules ||--o{ appointment_slots : "tenant_id, practitioner_schedule_id"
    appointments {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint patient_id FK
        bigint doctor_id FK
        bigint appointment_slot_id FK
        varchar status
        text reason
        datetime booked_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ appointments : "tenant_id"
    appointment_slots ||--o{ appointments : "tenant_id, appointment_slot_id"
    doctors ||--o{ appointments : "tenant_id, doctor_id"
    facilities ||--o{ appointments : "tenant_id, facility_id"
    patients ||--o{ appointments : "tenant_id, patient_id"
    approval_histories {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint approval_request_id FK
        bigint actor_id FK
        varchar from_status
        varchar to_status
        text remarks
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ approval_histories : "tenant_id"
    tenant_users ||--o{ approval_histories : "tenant_id, actor_id"
    approval_requests ||--o{ approval_histories : "tenant_id, approval_request_id"
    approval_requests {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint workflow_definition_id FK
        bigint requested_by FK
        varchar subject_type
        varchar subject_id
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ approval_requests : "tenant_id"
    facilities ||--o{ approval_requests : "tenant_id, facility_id"
    tenant_users ||--o{ approval_requests : "tenant_id, requested_by"
    workflow_definitions ||--o{ approval_requests : "tenant_id, workflow_definition_id"
    audit_logs {
        bigint id PK
        bigint tenant_id FK
        bigint actor_user_id FK
        varchar action
        varchar auditable_type
        bigint auditable_id
        json old_values
        json new_values
        varchar ip_address
        varchar user_agent
        char request_id
        timestamp occurred_at
        char public_id UK
    }
    users o|--o{ audit_logs : "actor_user_id"
    tenants o|--o{ audit_logs : "tenant_id"
    bed_allocations {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint admission_id FK
        bigint bed_id FK
        datetime allocated_at
        datetime released_at
        bigint active_bed_id
        bigint active_admission_id
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ bed_allocations : "tenant_id"
    admissions ||--o{ bed_allocations : "tenant_id, admission_id"
    beds ||--o{ bed_allocations : "tenant_id, bed_id"
    bed_transfers {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint admission_id FK
        bigint from_bed_id FK
        bigint to_bed_id FK
        bigint actor_id FK
        datetime transferred_at
        text reason
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ bed_transfers : "tenant_id"
    tenant_users ||--o{ bed_transfers : "tenant_id, actor_id"
    admissions ||--o{ bed_transfers : "tenant_id, admission_id"
    beds ||--o{ bed_transfers : "tenant_id, from_bed_id"
    beds ||--o{ bed_transfers : "tenant_id, to_bed_id"
    beds {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint room_id FK
        varchar code
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ beds : "tenant_id"
    rooms ||--o{ beds : "tenant_id, room_id"
    billing_adjustments {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint invoice_id FK
        bigint actor_id FK
        decimal amount
        text reason
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ billing_adjustments : "tenant_id"
    tenant_users ||--o{ billing_adjustments : "tenant_id, actor_id"
    invoices ||--o{ billing_adjustments : "tenant_id, invoice_id"
    buildings {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        varchar code
        varchar name
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ buildings : "tenant_id"
    facilities ||--o{ buildings : "tenant_id, facility_id"
    cache {
        varchar key PK
        mediumtext value
        bigint expiration
    }
    cache_locks {
        varchar key PK
        varchar owner
        bigint expiration
    }
    cashier_sessions {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint user_id FK
        datetime opened_at
        datetime closed_at
        decimal opening_amount
        decimal closing_amount
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ cashier_sessions : "tenant_id"
    facilities ||--o{ cashier_sessions : "tenant_id, facility_id"
    tenant_users ||--o{ cashier_sessions : "tenant_id, user_id"
    claim_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint insurance_claim_id FK
        bigint invoice_item_id FK
        decimal claimed_amount
        decimal approved_amount
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ claim_items : "tenant_id"
    insurance_claims ||--o{ claim_items : "tenant_id, insurance_claim_id"
    invoice_items ||--o{ claim_items : "tenant_id, invoice_item_id"
    clinical_note_versions {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint clinical_note_id FK
        bigint author_id FK
        bigint version
        text body
        datetime signed_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ clinical_note_versions : "tenant_id"
    tenant_users ||--o{ clinical_note_versions : "tenant_id, author_id"
    clinical_notes ||--o{ clinical_note_versions : "tenant_id, clinical_note_id"
    clinical_notes {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        bigint author_id FK
        varchar type
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ clinical_notes : "tenant_id"
    tenant_users ||--o{ clinical_notes : "tenant_id, author_id"
    encounters ||--o{ clinical_notes : "tenant_id, encounter_id"
    clinical_order_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint clinical_order_id FK
        bigint service_id FK
        varchar status
        text instructions
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ clinical_order_items : "tenant_id"
    clinical_orders ||--o{ clinical_order_items : "tenant_id, clinical_order_id"
    services ||--o{ clinical_order_items : "tenant_id, service_id"
    clinical_orders {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        bigint ordered_by FK
        varchar status
        datetime ordered_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ clinical_orders : "tenant_id"
    encounters ||--o{ clinical_orders : "tenant_id, encounter_id"
    tenant_users ||--o{ clinical_orders : "tenant_id, ordered_by"
    corporate_companies {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ corporate_companies : "tenant_id"
    credit_note_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint credit_note_id FK
        bigint invoice_item_id FK
        decimal amount
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ credit_note_items : "tenant_id"
    credit_notes ||--o{ credit_note_items : "tenant_id, credit_note_id"
    invoice_items ||--o{ credit_note_items : "tenant_id, invoice_item_id"
    credit_notes {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint invoice_id FK
        varchar number
        decimal amount
        text reason
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ credit_notes : "tenant_id"
    invoices ||--o{ credit_notes : "tenant_id, invoice_id"
    critical_value_alerts {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint lab_result_version_id FK
        bigint critical_value_rule_id FK
        varchar status
        datetime acknowledged_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ critical_value_alerts : "tenant_id"
    critical_value_rules ||--o{ critical_value_alerts : "tenant_id, critical_value_rule_id"
    lab_result_versions ||--o{ critical_value_alerts : "tenant_id, lab_result_version_id"
    critical_value_rules {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint lab_test_parameter_id FK
        decimal lower_bound
        decimal upper_bound
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ critical_value_rules : "tenant_id"
    lab_test_parameters ||--o{ critical_value_rules : "tenant_id, lab_test_parameter_id"
    dashboard_definitions {
        bigint id PK
        bigint tenant_id FK
        varchar name
        varchar slug
        varchar dashboard_type
        varchar visibility
        tinyint is_default
        varchar status
        bigint created_by FK
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    users o|--o{ dashboard_definitions : "created_by"
    tenants ||--o{ dashboard_definitions : "tenant_id"
    dashboard_widgets {
        bigint id PK
        bigint tenant_id FK
        bigint dashboard_definition_id FK
        bigint kpi_definition_id FK
        varchar widget_type
        varchar title
        json configuration
        smallint position_x
        smallint position_y
        smallint width
        smallint height
        tinyint is_visible
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    dashboard_definitions ||--o{ dashboard_widgets : "dashboard_definition_id"
    kpi_definitions o|--o{ dashboard_widgets : "kpi_definition_id"
    tenants ||--o{ dashboard_widgets : "tenant_id"
    dashboard_definitions ||--o{ dashboard_widgets : "tenant_id, dashboard_definition_id"
    kpi_definitions o|--o{ dashboard_widgets : "tenant_id, kpi_definition_id"
    departments {
        bigint id PK
        bigint tenant_id FK
        varchar name
        varchar code
        varchar description
        varchar status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    tenants ||--o{ departments : "tenant_id"
    designations {
        bigint id PK
        bigint tenant_id FK
        varchar name
        varchar code
        varchar description
        varchar status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    tenants ||--o{ designations : "tenant_id"
    diagnoses {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        bigint diagnosis_code_id FK
        varchar type
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ diagnoses : "tenant_id"
    diagnosis_codes ||--o{ diagnoses : "tenant_id, diagnosis_code_id"
    encounters ||--o{ diagnoses : "tenant_id, encounter_id"
    diagnosis_codes {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar system
        varchar code
        text description
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ diagnosis_codes : "tenant_id"
    dicom_studies {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint radiology_order_id FK
        varchar study_instance_uid
        varchar storage_reference
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ dicom_studies : "tenant_id"
    radiology_orders ||--o{ dicom_studies : "tenant_id, radiology_order_id"
    discharge_clearances {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint discharge_request_id FK
        bigint department_id FK
        bigint cleared_by FK
        varchar status
        datetime cleared_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ discharge_clearances : "tenant_id"
    tenant_users o|--o{ discharge_clearances : "tenant_id, cleared_by"
    departments ||--o{ discharge_clearances : "tenant_id, department_id"
    discharge_requests ||--o{ discharge_clearances : "tenant_id, discharge_request_id"
    discharge_requests {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint admission_id FK
        bigint requested_by FK
        varchar status
        datetime requested_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ discharge_requests : "tenant_id"
    admissions ||--o{ discharge_requests : "tenant_id, admission_id"
    tenant_users ||--o{ discharge_requests : "tenant_id, requested_by"
    discharge_summaries {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint admission_id FK
        bigint author_id FK
        bigint version
        text body
        datetime signed_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ discharge_summaries : "tenant_id"
    admissions ||--o{ discharge_summaries : "tenant_id, admission_id"
    tenant_users ||--o{ discharge_summaries : "tenant_id, author_id"
    discount_requests {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint invoice_id FK
        bigint requested_by FK
        decimal amount
        text reason
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ discount_requests : "tenant_id"
    invoices ||--o{ discount_requests : "tenant_id, invoice_id"
    tenant_users ||--o{ discount_requests : "tenant_id, requested_by"
    dispensation_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint dispensation_id FK
        bigint prescription_item_id FK
        bigint medicine_batch_id FK
        decimal quantity
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ dispensation_items : "tenant_id"
    dispensations ||--o{ dispensation_items : "tenant_id, dispensation_id"
    medicine_batches ||--o{ dispensation_items : "tenant_id, medicine_batch_id"
    prescription_items ||--o{ dispensation_items : "tenant_id, prescription_item_id"
    dispensations {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint prescription_id FK
        bigint store_id FK
        bigint dispensed_by FK
        varchar status
        varchar idempotency_key
        datetime dispensed_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ dispensations : "tenant_id"
    tenant_users ||--o{ dispensations : "tenant_id, dispensed_by"
    prescriptions ||--o{ dispensations : "tenant_id, prescription_id"
    stores ||--o{ dispensations : "tenant_id, store_id"
    doctor_assignments {
        bigint id PK
        bigint tenant_id FK
        bigint doctor_id FK
        bigint facility_id FK
        bigint department_id FK
        bigint specialty_id FK
        date effective_from
        date effective_to
        tinyint is_primary
        varchar status
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    departments o|--o{ doctor_assignments : "department_id"
    doctors ||--o{ doctor_assignments : "doctor_id"
    facilities ||--o{ doctor_assignments : "facility_id"
    specialties o|--o{ doctor_assignments : "specialty_id"
    tenants ||--o{ doctor_assignments : "tenant_id"
    doctors ||--o{ doctor_assignments : "tenant_id, doctor_id"
    facilities ||--o{ doctor_assignments : "tenant_id, facility_id"
    departments o|--o{ doctor_assignments : "tenant_id, department_id"
    specialties o|--o{ doctor_assignments : "tenant_id, specialty_id"
    doctor_specialties {
        bigint id PK
        bigint tenant_id FK
        bigint doctor_id FK
        bigint specialty_id FK
        tinyint is_primary
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    doctors ||--o{ doctor_specialties : "doctor_id"
    specialties ||--o{ doctor_specialties : "specialty_id"
    tenants ||--o{ doctor_specialties : "tenant_id"
    doctors ||--o{ doctor_specialties : "tenant_id, doctor_id"
    specialties ||--o{ doctor_specialties : "tenant_id, specialty_id"
    doctors {
        bigint id PK
        bigint tenant_id FK
        bigint employee_id FK
        varchar doctor_code
        varchar registration_number
        varchar display_name
        varchar doctor_type
        varchar status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    employees o|--o{ doctors : "employee_id"
    tenants ||--o{ doctors : "tenant_id"
    employees o|--o{ doctors : "tenant_id, employee_id"
    document_templates {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        text body
        bigint version
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ document_templates : "tenant_id"
    emergency_encounters {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        datetime arrival_at
        varchar arrival_mode
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ emergency_encounters : "tenant_id"
    encounters ||--o| emergency_encounters : "tenant_id, encounter_id"
    employee_assignments {
        bigint id PK
        bigint tenant_id FK
        bigint employee_id FK
        bigint organizational_unit_id FK
        bigint facility_id FK
        bigint department_id FK
        bigint designation_id FK
        date effective_from
        date effective_to
        tinyint is_primary
        varchar status
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    departments o|--o{ employee_assignments : "department_id"
    designations o|--o{ employee_assignments : "designation_id"
    employees ||--o{ employee_assignments : "employee_id"
    facilities o|--o{ employee_assignments : "facility_id"
    organizational_units ||--o{ employee_assignments : "organizational_unit_id"
    tenants ||--o{ employee_assignments : "tenant_id"
    employees ||--o{ employee_assignments : "tenant_id, employee_id"
    organizational_units ||--o{ employee_assignments : "tenant_id, organizational_unit_id"
    facilities o|--o{ employee_assignments : "tenant_id, facility_id"
    departments o|--o{ employee_assignments : "tenant_id, department_id"
    designations o|--o{ employee_assignments : "tenant_id, designation_id"
    employees {
        bigint id PK
        bigint tenant_id FK
        varchar employee_code
        varchar first_name
        varchar last_name
        varchar work_email
        varchar phone
        date date_of_joining
        date date_of_leaving
        varchar employment_status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    tenants ||--o{ employees : "tenant_id"
    encounter_status_histories {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        bigint actor_id FK
        varchar from_status
        varchar to_status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ encounter_status_histories : "tenant_id"
    tenant_users ||--o{ encounter_status_histories : "tenant_id, actor_id"
    encounters ||--o{ encounter_status_histories : "tenant_id, encounter_id"
    encounters {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint patient_id FK
        bigint doctor_id FK
        bigint department_id FK
        bigint appointment_id FK
        varchar type
        varchar status
        datetime started_at
        datetime ended_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ encounters : "tenant_id"
    appointments o|--o{ encounters : "tenant_id, appointment_id"
    departments ||--o{ encounters : "tenant_id, department_id"
    doctors ||--o{ encounters : "tenant_id, doctor_id"
    facilities ||--o{ encounters : "tenant_id, facility_id"
    patients ||--o{ encounters : "tenant_id, patient_id"
    facilities {
        bigint id PK
        bigint tenant_id FK
        bigint organization_id FK
        bigint organizational_unit_id FK
        varchar name
        varchar code
        varchar facility_type
        varchar phone
        varchar email
        varchar address_line_1
        varchar address_line_2
        varchar city
        varchar state
        varchar postal_code
        char country_code
        varchar timezone
        varchar status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    organizations ||--o{ facilities : "organization_id"
    organizational_units ||--o{ facilities : "organizational_unit_id"
    tenants ||--o{ facilities : "tenant_id"
    organizations ||--o{ facilities : "tenant_id, organization_id"
    organizational_units ||--o{ facilities : "tenant_id, organizational_unit_id"
    failed_jobs {
        bigint id PK
        varchar uuid UK
        varchar connection
        varchar queue
        longtext payload
        longtext exception
        timestamp failed_at
    }
    financial_ledger_entries {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        varchar transaction_id
        varchar account_code
        decimal debit
        decimal credit
        varchar currency
        datetime posted_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ financial_ledger_entries : "tenant_id"
    facilities ||--o{ financial_ledger_entries : "tenant_id, facility_id"
    floors {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint building_id FK
        varchar code
        varchar name
        timestamp created_at
        timestamp updated_at
    }
    buildings ||--o{ floors : "tenant_id, building_id"
    tenants ||--o{ floors : "tenant_id"
    goods_receipt_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint goods_receipt_id FK
        bigint purchase_order_item_id FK
        bigint medicine_batch_id FK
        decimal quantity
        timestamp created_at
        timestamp updated_at
    }
    goods_receipts ||--o{ goods_receipt_items : "tenant_id, goods_receipt_id"
    medicine_batches o|--o{ goods_receipt_items : "tenant_id, medicine_batch_id"
    purchase_order_items ||--o{ goods_receipt_items : "tenant_id, purchase_order_item_id"
    tenants ||--o{ goods_receipt_items : "tenant_id"
    goods_receipts {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint purchase_order_id FK
        bigint store_id FK
        bigint received_by FK
        varchar number
        datetime received_at
        timestamp created_at
        timestamp updated_at
    }
    purchase_orders ||--o{ goods_receipts : "tenant_id, purchase_order_id"
    tenant_users ||--o{ goods_receipts : "tenant_id, received_by"
    stores ||--o{ goods_receipts : "tenant_id, store_id"
    tenants ||--o{ goods_receipts : "tenant_id"
    insurance_claims {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint invoice_id FK
        bigint insurance_company_id FK
        varchar claim_number
        varchar status
        decimal amount
        timestamp created_at
        timestamp updated_at
    }
    insurance_companies ||--o{ insurance_claims : "tenant_id, insurance_company_id"
    invoices ||--o{ insurance_claims : "tenant_id, invoice_id"
    tenants ||--o{ insurance_claims : "tenant_id"
    insurance_companies {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ insurance_companies : "tenant_id"
    integration_endpoints {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        varchar status
        json configuration
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ integration_endpoints : "tenant_id"
    invoice_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint invoice_id FK
        bigint service_id FK
        decimal quantity
        decimal unit_price
        decimal discount
        decimal tax
        decimal total
        timestamp created_at
        timestamp updated_at
    }
    invoices ||--o{ invoice_items : "tenant_id, invoice_id"
    services ||--o{ invoice_items : "tenant_id, service_id"
    tenants ||--o{ invoice_items : "tenant_id"
    invoice_status_histories {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint invoice_id FK
        bigint actor_id FK
        varchar from_status
        varchar to_status
        timestamp created_at
        timestamp updated_at
    }
    tenant_users ||--o{ invoice_status_histories : "tenant_id, actor_id"
    invoices ||--o{ invoice_status_histories : "tenant_id, invoice_id"
    tenants ||--o{ invoice_status_histories : "tenant_id"
    invoices {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint patient_id FK
        bigint encounter_id FK
        varchar number
        varchar status
        varchar currency
        decimal total
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    encounters o|--o{ invoices : "tenant_id, encounter_id"
    facilities ||--o{ invoices : "tenant_id, facility_id"
    patients ||--o{ invoices : "tenant_id, patient_id"
    tenants ||--o{ invoices : "tenant_id"
    item_categories {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ item_categories : "tenant_id"
    items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint item_category_id FK
        bigint unit_of_measure_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    item_categories ||--o{ items : "tenant_id, item_category_id"
    units_of_measure ||--o{ items : "tenant_id, unit_of_measure_id"
    tenants ||--o{ items : "tenant_id"
    job_batches {
        varchar id PK
        varchar name
        int total_jobs
        int pending_jobs
        int failed_jobs
        longtext failed_job_ids
        mediumtext options
        int cancelled_at
        int created_at
        int finished_at
    }
    jobs {
        bigint id PK
        varchar queue
        longtext payload
        smallint attempts
        int reserved_at
        int available_at
        int created_at
    }
    kpi_categories {
        bigint id PK
        bigint tenant_id FK
        varchar name
        varchar code
        varchar description
        int sort_order
        varchar status
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    tenants ||--o{ kpi_categories : "tenant_id"
    kpi_definitions {
        bigint id PK
        bigint tenant_id FK
        bigint kpi_category_id FK
        varchar name
        varchar code
        text description
        varchar unit
        varchar aggregation_method
        varchar visualization_type
        varchar data_source_type
        tinyint is_higher_better
        varchar status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    kpi_categories o|--o{ kpi_definitions : "kpi_category_id"
    tenants ||--o{ kpi_definitions : "tenant_id"
    kpi_categories o|--o{ kpi_definitions : "tenant_id, kpi_category_id"
    lab_order_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint lab_order_id FK
        bigint lab_test_id FK
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    lab_orders ||--o{ lab_order_items : "tenant_id, lab_order_id"
    lab_tests ||--o{ lab_order_items : "tenant_id, lab_test_id"
    tenants ||--o{ lab_order_items : "tenant_id"
    lab_orders {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        bigint clinical_order_id FK
        varchar status
        datetime ordered_at
        timestamp created_at
        timestamp updated_at
    }
    clinical_orders o|--o{ lab_orders : "tenant_id, clinical_order_id"
    encounters ||--o{ lab_orders : "tenant_id, encounter_id"
    tenants ||--o{ lab_orders : "tenant_id"
    lab_reference_ranges {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint lab_test_parameter_id FK
        varchar sex
        bigint min_age_days
        bigint max_age_days
        decimal lower_bound
        decimal upper_bound
        timestamp created_at
        timestamp updated_at
    }
    lab_test_parameters ||--o{ lab_reference_ranges : "tenant_id, lab_test_parameter_id"
    tenants ||--o{ lab_reference_ranges : "tenant_id"
    lab_result_versions {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint lab_result_id FK
        bigint author_id FK
        bigint version
        text value
        datetime signed_at
        timestamp created_at
        timestamp updated_at
    }
    tenant_users ||--o{ lab_result_versions : "tenant_id, author_id"
    lab_results ||--o{ lab_result_versions : "tenant_id, lab_result_id"
    tenants ||--o{ lab_result_versions : "tenant_id"
    lab_results {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint lab_order_item_id FK
        bigint lab_test_parameter_id FK
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    lab_order_items ||--o{ lab_results : "tenant_id, lab_order_item_id"
    lab_test_parameters ||--o{ lab_results : "tenant_id, lab_test_parameter_id"
    tenants ||--o{ lab_results : "tenant_id"
    lab_test_parameters {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint lab_test_id FK
        varchar code
        varchar name
        varchar unit
        timestamp created_at
        timestamp updated_at
    }
    lab_tests ||--o{ lab_test_parameters : "tenant_id, lab_test_id"
    tenants ||--o{ lab_test_parameters : "tenant_id"
    lab_tests {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint service_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    services ||--o{ lab_tests : "tenant_id, service_id"
    tenants ||--o{ lab_tests : "tenant_id"
    locations {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint floor_id FK
        varchar code
        varchar name
        varchar type
        timestamp created_at
        timestamp updated_at
    }
    floors ||--o{ locations : "tenant_id, floor_id"
    tenants ||--o{ locations : "tenant_id"
    medical_record_documents {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint patient_id FK
        bigint encounter_id FK
        varchar storage_reference
        varchar content_hash
        varchar type
        bigint version
        timestamp created_at
        timestamp updated_at
    }
    encounters o|--o{ medical_record_documents : "tenant_id, encounter_id"
    patients ||--o{ medical_record_documents : "tenant_id, patient_id"
    tenants ||--o{ medical_record_documents : "tenant_id"
    medication_administrations {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint prescription_item_id FK
        bigint administered_by FK
        varchar dose
        datetime administered_at
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenant_users ||--o{ medication_administrations : "tenant_id, administered_by"
    prescription_items ||--o{ medication_administrations : "tenant_id, prescription_item_id"
    tenants ||--o{ medication_administrations : "tenant_id"
    medication_indent_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint medication_indent_id FK
        bigint medicine_id FK
        decimal quantity
        timestamp created_at
        timestamp updated_at
    }
    medication_indents ||--o{ medication_indent_items : "tenant_id, medication_indent_id"
    medicines ||--o{ medication_indent_items : "tenant_id, medicine_id"
    tenants ||--o{ medication_indent_items : "tenant_id"
    medication_indents {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint store_id FK
        bigint requested_by FK
        varchar status
        datetime requested_at
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ medication_indents : "tenant_id, facility_id"
    tenant_users ||--o{ medication_indents : "tenant_id, requested_by"
    stores ||--o{ medication_indents : "tenant_id, store_id"
    tenants ||--o{ medication_indents : "tenant_id"
    medicine_batches {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint medicine_id FK
        varchar batch_number
        date expiry_date
        date manufacture_date
        timestamp created_at
        timestamp updated_at
    }
    medicines ||--o{ medicine_batches : "tenant_id, medicine_id"
    tenants ||--o{ medicine_batches : "tenant_id"
    medicine_generics {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar name
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ medicine_generics : "tenant_id"
    medicines {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint item_id FK
        bigint medicine_generic_id FK
        varchar strength
        varchar dosage_form
        timestamp created_at
        timestamp updated_at
    }
    items ||--o| medicines : "tenant_id, item_id"
    medicine_generics ||--o{ medicines : "tenant_id, medicine_generic_id"
    tenants ||--o{ medicines : "tenant_id"
    migrations {
        int id PK
        varchar migration
        int batch
    }
    model_has_permissions {
        bigint tenant_id PK, FK
        bigint permission_id PK, FK
        bigint model_id PK, FK
        varchar model_type PK
    }
    permissions ||--o{ model_has_permissions : "permission_id"
    tenants ||--o{ model_has_permissions : "tenant_id"
    tenant_users ||--o{ model_has_permissions : "tenant_id, model_id"
    model_has_roles {
        bigint tenant_id PK, FK
        bigint role_id PK, FK
        bigint model_id PK, FK
        varchar model_type PK
    }
    tenants ||--o{ model_has_roles : "tenant_id"
    tenant_users ||--o{ model_has_roles : "tenant_id, model_id"
    roles ||--o{ model_has_roles : "tenant_id, role_id"
    notifications {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint user_id FK
        varchar type
        json data
        datetime read_at
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ notifications : "tenant_id"
    tenant_users ||--o{ notifications : "tenant_id, user_id"
    number_sequences {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        varchar name
        bigint next_value
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ number_sequences : "tenant_id, facility_id"
    tenants ||--o{ number_sequences : "tenant_id"
    nursing_assessments {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint admission_id FK
        bigint nurse_id FK
        text assessment
        datetime recorded_at
        timestamp created_at
        timestamp updated_at
    }
    admissions ||--o{ nursing_assessments : "tenant_id, admission_id"
    tenant_users ||--o{ nursing_assessments : "tenant_id, nurse_id"
    tenants ||--o{ nursing_assessments : "tenant_id"
    nursing_notes {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint admission_id FK
        bigint nurse_id FK
        text body
        datetime recorded_at
        timestamp created_at
        timestamp updated_at
    }
    admissions ||--o{ nursing_notes : "tenant_id, admission_id"
    tenant_users ||--o{ nursing_notes : "tenant_id, nurse_id"
    tenants ||--o{ nursing_notes : "tenant_id"
    operation_theatres {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ operation_theatres : "tenant_id, facility_id"
    tenants ||--o{ operation_theatres : "tenant_id"
    organizational_units {
        bigint id PK
        bigint tenant_id FK
        bigint organization_id FK
        bigint parent_id FK
        varchar name
        varchar code
        varchar unit_type
        int sort_order
        varchar status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    organizations ||--o{ organizational_units : "tenant_id, organization_id"
    organizational_units o|--o{ organizational_units : "tenant_id, parent_id"
    organizations ||--o{ organizational_units : "organization_id"
    organizational_units o|--o{ organizational_units : "parent_id"
    tenants ||--o{ organizational_units : "tenant_id"
    organizations {
        bigint id PK
        bigint tenant_id FK
        varchar name
        varchar code
        varchar organization_type
        varchar legal_name
        varchar registration_number
        varchar status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    tenants ||--o{ organizations : "tenant_id"
    outbox_events {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar event_type
        varchar aggregate_id
        json payload
        datetime published_at
        bigint attempts
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ outbox_events : "tenant_id"
    package_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint package_id FK
        bigint service_id FK
        bigint quantity
        timestamp created_at
        timestamp updated_at
    }
    packages ||--o{ package_items : "tenant_id, package_id"
    services ||--o{ package_items : "tenant_id, service_id"
    tenants ||--o{ package_items : "tenant_id"
    packages {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        decimal price
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ packages : "tenant_id"
    password_reset_tokens {
        varchar email PK
        varchar token
        timestamp created_at
    }
    patient_addresses {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint patient_id FK
        varchar type
        varchar line_1
        varchar line_2
        varchar city
        varchar state
        varchar postal_code
        varchar country_code
        timestamp created_at
        timestamp updated_at
    }
    patients ||--o{ patient_addresses : "tenant_id, patient_id"
    tenants ||--o{ patient_addresses : "tenant_id"
    patient_advances {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint patient_id FK
        decimal amount
        varchar currency
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ patient_advances : "tenant_id, facility_id"
    patients ||--o{ patient_advances : "tenant_id, patient_id"
    tenants ||--o{ patient_advances : "tenant_id"
    patient_allergies {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint patient_id FK
        varchar substance
        text reaction
        varchar severity
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    patients ||--o{ patient_allergies : "tenant_id, patient_id"
    tenants ||--o{ patient_allergies : "tenant_id"
    patient_consents {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint patient_id FK
        varchar purpose
        varchar status
        datetime recorded_at
        datetime expires_at
        timestamp created_at
        timestamp updated_at
    }
    patients ||--o{ patient_consents : "tenant_id, patient_id"
    tenants ||--o{ patient_consents : "tenant_id"
    patient_contacts {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint patient_id FK
        varchar name
        varchar relationship
        varchar phone
        varchar email
        timestamp created_at
        timestamp updated_at
    }
    patients ||--o{ patient_contacts : "tenant_id, patient_id"
    tenants ||--o{ patient_contacts : "tenant_id"
    patient_identifiers {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint patient_id FK
        varchar type
        varchar value
        timestamp created_at
        timestamp updated_at
    }
    patients ||--o{ patient_identifiers : "tenant_id, patient_id"
    tenants ||--o{ patient_identifiers : "tenant_id"
    patient_medical_histories {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint patient_id FK
        varchar condition
        text details
        datetime recorded_at
        timestamp created_at
        timestamp updated_at
    }
    patients ||--o{ patient_medical_histories : "tenant_id, patient_id"
    tenants ||--o{ patient_medical_histories : "tenant_id"
    patients {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        varchar uhid
        varchar given_name
        varchar family_name
        date birth_date
        varchar sex
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ patients : "tenant_id, facility_id"
    tenants ||--o{ patients : "tenant_id"
    payment_allocations {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint payment_id FK
        bigint invoice_id FK
        decimal amount
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    invoices ||--o{ payment_allocations : "tenant_id, invoice_id"
    payments ||--o{ payment_allocations : "tenant_id, payment_id"
    tenants ||--o{ payment_allocations : "tenant_id"
    payment_methods {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ payment_methods : "tenant_id"
    payments {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint patient_id FK
        bigint payment_method_id FK
        bigint cashier_session_id FK
        decimal amount
        varchar currency
        varchar reference
        datetime paid_at
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    cashier_sessions o|--o{ payments : "tenant_id, cashier_session_id"
    facilities ||--o{ payments : "tenant_id, facility_id"
    patients ||--o{ payments : "tenant_id, patient_id"
    payment_methods ||--o{ payments : "tenant_id, payment_method_id"
    tenants ||--o{ payments : "tenant_id"
    performance_targets {
        bigint id PK
        bigint tenant_id FK
        bigint kpi_definition_id FK
        varchar period_type
        date period_start
        date period_end
        varchar scope_key
        decimal target_value
        char currency
        varchar status
        bigint created_by FK
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    kpi_definitions ||--o{ performance_targets : "tenant_id, kpi_definition_id"
    users o|--o{ performance_targets : "created_by"
    kpi_definitions ||--o{ performance_targets : "kpi_definition_id"
    tenants ||--o{ performance_targets : "tenant_id"
    permissions {
        bigint id PK
        varchar module
        varchar name
        varchar code UK
        varchar action
        varchar description
        timestamp created_at
        timestamp updated_at
        char public_id UK
        varchar guard_name
    }
    pharmacy_returns {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint dispensation_item_id FK
        bigint received_by FK
        decimal quantity
        text reason
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    dispensation_items ||--o{ pharmacy_returns : "tenant_id, dispensation_item_id"
    tenant_users ||--o{ pharmacy_returns : "tenant_id, received_by"
    tenants ||--o{ pharmacy_returns : "tenant_id"
    practitioner_schedules {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint doctor_id FK
        bigint facility_id FK
        bigint department_id FK
        datetime starts_at
        datetime ends_at
        bigint slot_minutes
        timestamp created_at
        timestamp updated_at
    }
    departments ||--o{ practitioner_schedules : "tenant_id, department_id"
    doctors ||--o{ practitioner_schedules : "tenant_id, doctor_id"
    facilities ||--o{ practitioner_schedules : "tenant_id, facility_id"
    tenants ||--o{ practitioner_schedules : "tenant_id"
    prescription_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint prescription_id FK
        bigint medicine_id FK
        varchar dose
        varchar route
        varchar frequency
        bigint duration_days
        decimal quantity
        timestamp created_at
        timestamp updated_at
    }
    medicines ||--o{ prescription_items : "tenant_id, medicine_id"
    prescriptions ||--o{ prescription_items : "tenant_id, prescription_id"
    tenants ||--o{ prescription_items : "tenant_id"
    prescriptions {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        bigint prescribed_by FK
        varchar status
        datetime prescribed_at
        timestamp created_at
        timestamp updated_at
    }
    encounters ||--o{ prescriptions : "tenant_id, encounter_id"
    tenant_users ||--o{ prescriptions : "tenant_id, prescribed_by"
    tenants ||--o{ prescriptions : "tenant_id"
    procedure_codes {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar system
        varchar code
        text description
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ procedure_codes : "tenant_id"
    purchase_order_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint purchase_order_id FK
        bigint item_id FK
        decimal quantity
        decimal unit_price
        timestamp created_at
        timestamp updated_at
    }
    items ||--o{ purchase_order_items : "tenant_id, item_id"
    purchase_orders ||--o{ purchase_order_items : "tenant_id, purchase_order_id"
    tenants ||--o{ purchase_order_items : "tenant_id"
    purchase_orders {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint vendor_id FK
        bigint purchase_request_id FK
        varchar number
        varchar status
        varchar currency
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ purchase_orders : "tenant_id, facility_id"
    purchase_requests o|--o{ purchase_orders : "tenant_id, purchase_request_id"
    vendors ||--o{ purchase_orders : "tenant_id, vendor_id"
    tenants ||--o{ purchase_orders : "tenant_id"
    purchase_request_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint purchase_request_id FK
        bigint item_id FK
        decimal quantity
        timestamp created_at
        timestamp updated_at
    }
    items ||--o{ purchase_request_items : "tenant_id, item_id"
    purchase_requests ||--o{ purchase_request_items : "tenant_id, purchase_request_id"
    tenants ||--o{ purchase_request_items : "tenant_id"
    purchase_requests {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint requested_by FK
        varchar number
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ purchase_requests : "tenant_id, facility_id"
    tenant_users ||--o{ purchase_requests : "tenant_id, requested_by"
    tenants ||--o{ purchase_requests : "tenant_id"
    queue_tokens {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint appointment_id FK
        varchar token_number
        varchar status
        datetime issued_at
        timestamp created_at
        timestamp updated_at
    }
    appointments ||--o{ queue_tokens : "tenant_id, appointment_id"
    facilities ||--o{ queue_tokens : "tenant_id, facility_id"
    tenants ||--o{ queue_tokens : "tenant_id"
    radiology_modalities {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ radiology_modalities : "tenant_id, facility_id"
    tenants ||--o{ radiology_modalities : "tenant_id"
    radiology_orders {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        bigint service_id FK
        varchar status
        datetime ordered_at
        timestamp created_at
        timestamp updated_at
    }
    encounters ||--o{ radiology_orders : "tenant_id, encounter_id"
    services ||--o{ radiology_orders : "tenant_id, service_id"
    tenants ||--o{ radiology_orders : "tenant_id"
    radiology_report_versions {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint radiology_report_id FK
        bigint author_id FK
        bigint version
        text body
        datetime signed_at
        timestamp created_at
        timestamp updated_at
    }
    tenant_users ||--o{ radiology_report_versions : "tenant_id, author_id"
    radiology_reports ||--o{ radiology_report_versions : "tenant_id, radiology_report_id"
    tenants ||--o{ radiology_report_versions : "tenant_id"
    radiology_reports {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint radiology_order_id FK
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    radiology_orders ||--o{ radiology_reports : "tenant_id, radiology_order_id"
    tenants ||--o{ radiology_reports : "tenant_id"
    radiology_schedules {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint radiology_order_id FK
        bigint radiology_modality_id FK
        datetime starts_at
        datetime ends_at
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    radiology_modalities ||--o{ radiology_schedules : "tenant_id, radiology_modality_id"
    radiology_orders ||--o{ radiology_schedules : "tenant_id, radiology_order_id"
    tenants ||--o{ radiology_schedules : "tenant_id"
    refunds {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint payment_id FK
        bigint approved_by FK
        decimal amount
        text reason
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    tenant_users ||--o{ refunds : "tenant_id, approved_by"
    payments ||--o{ refunds : "tenant_id, payment_id"
    tenants ||--o{ refunds : "tenant_id"
    role_permissions {
        bigint id PK
        bigint role_id FK
        bigint permission_id FK
        timestamp created_at
        timestamp updated_at
    }
    permissions ||--o{ role_permissions : "permission_id"
    roles ||--o{ role_permissions : "role_id"
    roles {
        bigint id PK
        bigint tenant_id FK
        varchar name
        varchar slug
        varchar description
        tinyint is_system
        varchar status
        timestamp created_at
        timestamp updated_at
        char public_id UK
        varchar guard_name
    }
    tenants ||--o{ roles : "tenant_id"
    rooms {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint ward_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    wards ||--o{ rooms : "tenant_id, ward_id"
    tenants ||--o{ rooms : "tenant_id"
    service_categories {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ service_categories : "tenant_id"
    services {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint service_category_id FK
        bigint department_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    departments ||--o{ services : "tenant_id, department_id"
    service_categories ||--o{ services : "tenant_id, service_category_id"
    tenants ||--o{ services : "tenant_id"
    sessions {
        varchar id PK
        bigint user_id
        varchar ip_address
        text user_agent
        longtext payload
        int last_activity
    }
    specialties {
        bigint id PK
        bigint tenant_id FK
        bigint department_id FK
        varchar name
        varchar code
        varchar description
        varchar status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    departments o|--o{ specialties : "tenant_id, department_id"
    departments o|--o{ specialties : "department_id"
    tenants ||--o{ specialties : "tenant_id"
    specimen_status_histories {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint specimen_id FK
        bigint actor_id FK
        varchar from_status
        varchar to_status
        timestamp created_at
        timestamp updated_at
    }
    tenant_users ||--o{ specimen_status_histories : "tenant_id, actor_id"
    specimens ||--o{ specimen_status_histories : "tenant_id, specimen_id"
    tenants ||--o{ specimen_status_histories : "tenant_id"
    specimens {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint lab_order_item_id FK
        varchar barcode
        varchar type
        varchar status
        datetime collected_at
        timestamp created_at
        timestamp updated_at
    }
    lab_order_items ||--o{ specimens : "tenant_id, lab_order_item_id"
    tenants ||--o{ specimens : "tenant_id"
    stock_adjustments {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint store_id FK
        bigint item_id FK
        bigint actor_id FK
        decimal quantity
        text reason
        varchar idempotency_key
        timestamp created_at
        timestamp updated_at
    }
    tenant_users ||--o{ stock_adjustments : "tenant_id, actor_id"
    items ||--o{ stock_adjustments : "tenant_id, item_id"
    stores ||--o{ stock_adjustments : "tenant_id, store_id"
    tenants ||--o{ stock_adjustments : "tenant_id"
    stock_balances {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint store_id FK
        bigint item_id FK
        decimal quantity
        bigint medicine_batch_id FK
        bigint batch_key
        timestamp created_at
        timestamp updated_at
    }
    items ||--o{ stock_balances : "tenant_id, item_id"
    stores ||--o{ stock_balances : "tenant_id, store_id"
    tenants ||--o{ stock_balances : "tenant_id"
    medicine_batches o|--o{ stock_balances : "tenant_id, medicine_batch_id"
    stock_movements {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint store_id FK
        bigint item_id FK
        bigint medicine_batch_id FK
        decimal quantity
        decimal unit_cost
        varchar type
        varchar idempotency_key
        datetime occurred_at
        timestamp created_at
        timestamp updated_at
    }
    items ||--o{ stock_movements : "tenant_id, item_id"
    medicine_batches o|--o{ stock_movements : "tenant_id, medicine_batch_id"
    stores ||--o{ stock_movements : "tenant_id, store_id"
    tenants ||--o{ stock_movements : "tenant_id"
    stock_transfer_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint stock_transfer_id FK
        bigint item_id FK
        bigint medicine_batch_id FK
        decimal quantity
        timestamp created_at
        timestamp updated_at
    }
    items ||--o{ stock_transfer_items : "tenant_id, item_id"
    medicine_batches o|--o{ stock_transfer_items : "tenant_id, medicine_batch_id"
    stock_transfers ||--o{ stock_transfer_items : "tenant_id, stock_transfer_id"
    tenants ||--o{ stock_transfer_items : "tenant_id"
    stock_transfers {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint from_store_id FK
        bigint to_store_id FK
        varchar number
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    stores ||--o{ stock_transfers : "tenant_id, from_store_id"
    stores ||--o{ stock_transfers : "tenant_id, to_store_id"
    tenants ||--o{ stock_transfers : "tenant_id"
    stores {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ stores : "tenant_id, facility_id"
    tenants ||--o{ stores : "tenant_id"
    surgical_cases {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint operation_theatre_id FK
        bigint encounter_id FK
        bigint doctor_id FK
        datetime starts_at
        datetime ends_at
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    doctors ||--o{ surgical_cases : "tenant_id, doctor_id"
    encounters ||--o{ surgical_cases : "tenant_id, encounter_id"
    operation_theatres ||--o{ surgical_cases : "tenant_id, operation_theatre_id"
    tenants ||--o{ surgical_cases : "tenant_id"
    system_settings {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        varchar key
        json value
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ system_settings : "tenant_id, facility_id"
    tenants ||--o{ system_settings : "tenant_id"
    tariff_items {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint tariff_plan_id FK
        bigint service_id FK
        decimal price
        datetime effective_from
        datetime effective_until
        timestamp created_at
        timestamp updated_at
    }
    services ||--o{ tariff_items : "tenant_id, service_id"
    tariff_plans ||--o{ tariff_items : "tenant_id, tariff_plan_id"
    tenants ||--o{ tariff_items : "tenant_id"
    tariff_plans {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        varchar currency
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ tariff_plans : "tenant_id"
    tax_rates {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        decimal rate
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ tax_rates : "tenant_id"
    tenant_settings {
        bigint id PK
        bigint tenant_id FK
        varchar setting_group
        varchar setting_key
        longtext setting_value
        varchar value_type
        tinyint is_encrypted
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    tenants ||--o{ tenant_settings : "tenant_id"
    tenant_users {
        bigint id PK
        bigint tenant_id FK
        bigint user_id FK
        varchar membership_status
        timestamp joined_at
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    tenants ||--o{ tenant_users : "tenant_id"
    users ||--o{ tenant_users : "user_id"
    tenants {
        bigint id PK
        varchar name
        varchar slug UK
        varchar code UK
        varchar tenant_type
        varchar status
        varchar timezone
        char currency
        tinyint financial_year_start_month
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
        char public_id UK
    }
    triage_assessments {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint emergency_encounter_id FK
        bigint assessed_by FK
        bigint acuity
        text observations
        datetime assessed_at
        timestamp created_at
        timestamp updated_at
    }
    tenant_users ||--o{ triage_assessments : "tenant_id, assessed_by"
    emergency_encounters ||--o{ triage_assessments : "tenant_id, emergency_encounter_id"
    tenants ||--o{ triage_assessments : "tenant_id"
    units_of_measure {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ units_of_measure : "tenant_id"
    user_department_access {
        bigint id PK
        bigint tenant_id FK
        bigint tenant_user_id FK
        bigint department_id FK
        varchar access_level
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    tenant_users ||--o{ user_department_access : "tenant_id, tenant_user_id"
    departments ||--o{ user_department_access : "tenant_id, department_id"
    departments ||--o{ user_department_access : "department_id"
    tenants ||--o{ user_department_access : "tenant_id"
    tenant_users ||--o{ user_department_access : "tenant_user_id"
    user_facilities {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint user_id FK
        bigint facility_id FK
        timestamp created_at
        timestamp updated_at
    }
    facilities ||--o{ user_facilities : "tenant_id, facility_id"
    tenant_users ||--o{ user_facilities : "tenant_id, user_id"
    tenants ||--o{ user_facilities : "tenant_id"
    user_organization_access {
        bigint id PK
        bigint tenant_id FK
        bigint tenant_user_id FK
        bigint organizational_unit_id FK
        varchar access_level
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    tenant_users ||--o{ user_organization_access : "tenant_id, tenant_user_id"
    organizational_units ||--o{ user_organization_access : "tenant_id, organizational_unit_id"
    organizational_units ||--o{ user_organization_access : "organizational_unit_id"
    tenants ||--o{ user_organization_access : "tenant_id"
    tenant_users ||--o{ user_organization_access : "tenant_user_id"
    user_roles {
        bigint id PK
        bigint tenant_id FK
        bigint tenant_user_id FK
        bigint role_id FK
        timestamp created_at
        timestamp updated_at
        char public_id UK
    }
    tenant_users ||--o{ user_roles : "tenant_id, tenant_user_id"
    roles ||--o{ user_roles : "tenant_id, role_id"
    roles ||--o{ user_roles : "role_id"
    tenants ||--o{ user_roles : "tenant_id"
    tenant_users ||--o{ user_roles : "tenant_user_id"
    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        varchar remember_token
        timestamp created_at
        timestamp updated_at
        varchar phone
        varchar status
        timestamp last_login_at
        timestamp deleted_at
        char public_id UK
    }
    vendors {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        varchar tax_number
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ vendors : "tenant_id"
    vital_signs {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint encounter_id FK
        bigint recorded_by FK
        varchar type
        decimal value
        varchar unit
        datetime recorded_at
        timestamp created_at
        timestamp updated_at
    }
    encounters ||--o{ vital_signs : "tenant_id, encounter_id"
    tenant_users ||--o{ vital_signs : "tenant_id, recorded_by"
    tenants ||--o{ vital_signs : "tenant_id"
    wards {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint facility_id FK
        bigint department_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    departments ||--o{ wards : "tenant_id, department_id"
    facilities ||--o{ wards : "tenant_id, facility_id"
    tenants ||--o{ wards : "tenant_id"
    workflow_definitions {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        varchar code
        varchar name
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    tenants ||--o{ workflow_definitions : "tenant_id"
    workflow_transitions {
        bigint id PK
        char public_id UK
        bigint tenant_id FK
        bigint workflow_definition_id FK
        varchar from_status
        varchar to_status
        varchar permission_code
        timestamp created_at
        timestamp updated_at
    }
    workflow_definitions ||--o{ workflow_transitions : "tenant_id, workflow_definition_id"
    tenants ||--o{ workflow_transitions : "tenant_id"
```
