<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\BedAllocation;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Encounter;
use App\Models\Facility;
use App\Models\FinancialLedgerEntry;
use App\Models\InsuranceCompany;
use App\Models\LabTest;
use App\Models\Medicine;
use App\Models\Organization;
use App\Models\OrganizationalUnit;
use App\Models\Package;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Permission;
use App\Models\RadiologyModality;
use App\Models\Role;
use App\Models\Room;
use App\Models\Service;
use App\Models\TariffPlan;
use App\Models\Tenant;
use App\Models\Vendor;
use App\Models\Ward;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_scope_requires_context_and_isolates_reads(): void
    {
        $first = Tenant::factory()->create();
        $second = Tenant::factory()->create();

        $patient = $this->within($first, fn () => Patient::factory()->create());
        $this->within($second, fn () => Patient::factory()->create());

        $this->assertTrue(Str::isUlid($patient->public_id));
        $this->assertSame(0, Patient::count());
        $this->assertSame(1, $this->within($first, fn () => Patient::count()));
        $this->assertNull($this->within($second, fn () => Patient::find($patient->id)));
        $this->assertSame($patient->facility_id, $this->within($first, fn () => $patient->facility->id));
    }

    public function test_cross_tenant_relationship_is_rejected_by_database(): void
    {
        $first = Tenant::factory()->create();
        $second = Tenant::factory()->create();
        $facility = $this->within($first, fn () => Facility::factory()->create());

        $this->expectException(QueryException::class);

        $this->within($second, fn () => Patient::factory()->create(['facility_id' => $facility->id]));
    }

    public function test_loaded_model_cannot_be_moved_to_another_tenant(): void
    {
        $first = Tenant::factory()->create();
        $second = Tenant::factory()->create();
        $patient = $this->within($first, fn () => Patient::factory()->create());

        $this->expectException(\LogicException::class);
        $this->within($second, function () use ($patient, $second): void {
            $patient->tenant_id = $second->id;
            $patient->save();
        });
    }

    public function test_loaded_model_cannot_be_deleted_in_another_tenant(): void
    {
        $first = Tenant::factory()->create();
        $second = Tenant::factory()->create();
        $patient = $this->within($first, fn () => Patient::factory()->create());

        $this->expectException(\LogicException::class);
        $this->within($second, fn () => $patient->delete());
    }

    public function test_master_factories_create_valid_synthetic_records(): void
    {
        $tenant = Tenant::factory()->create();

        $this->within($tenant, function () use ($tenant): void {
            foreach ([
                Organization::class,
                OrganizationalUnit::class,
                Facility::class,
                Department::class,
                Doctor::class,
                Service::class,
                TariffPlan::class,
                Package::class,
                Ward::class,
                Room::class,
                Bed::class,
                Medicine::class,
                LabTest::class,
                RadiologyModality::class,
                InsuranceCompany::class,
                Vendor::class,
                Role::class,
                PaymentMethod::class,
            ] as $model) {
                $record = $model::factory()->create();
                $this->assertEquals($tenant->id, $record->tenant_id);
                $this->assertTrue(Str::isUlid($record->public_id));
            }
            $this->assertTrue(Str::isUlid(Permission::factory()->create()->public_id));
        });
    }

    public function test_declared_model_relationships_resolve_to_migrated_tables(): void
    {
        $tables = Schema::getTableListing(Schema::getCurrentSchemaListing(), false);

        foreach (glob(app_path('Models/*.php')) as $file) {
            $class = 'App\\Models\\'.pathinfo($file, PATHINFO_FILENAME);
            $reflection = new \ReflectionClass($class);
            if ($reflection->isAbstract()) {
                continue;
            }

            $model = $reflection->newInstance();
            $this->assertContains($model->getTable(), $tables, $class);

            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                $type = $method->getReturnType();
                if ($method->getDeclaringClass()->getName() !== $class
                    || ! $type instanceof \ReflectionNamedType
                    || ! is_a($type->getName(), Relation::class, true)
                    || $method->getNumberOfRequiredParameters() !== 0) {
                    continue;
                }

                $relation = $method->invoke($model);
                $this->assertContains($relation->getRelated()->getTable(), $tables, $class.'::'.$method->getName());
            }
        }
    }

    public function test_duplicate_uhid_is_rejected_within_tenant(): void
    {
        $tenant = Tenant::factory()->create();

        $this->within($tenant, function (): void {
            $patient = Patient::factory()->create(['uhid' => 'TEST-UHID']);
            $this->expectException(QueryException::class);
            Patient::factory()->create(['uhid' => 'TEST-UHID', 'facility_id' => $patient->facility_id]);
        });
    }

    public function test_bed_cannot_have_two_active_allocations(): void
    {
        $tenant = Tenant::factory()->create();

        $this->within($tenant, function (): void {
            $facility = Facility::factory()->create();
            $department = Department::create(['name' => 'Synthetic Ward', 'code' => 'WARD']);
            $doctor = Doctor::factory()->create();
            $ward = Ward::create(['facility_id' => $facility->id, 'department_id' => $department->id, 'name' => 'Ward', 'code' => 'W1', 'status' => 'active']);
            $room = Room::create(['ward_id' => $ward->id, 'name' => 'Room', 'code' => 'R1', 'status' => 'active']);
            $bed = Bed::create(['room_id' => $room->id, 'code' => 'B1', 'status' => 'available']);

            $admissions = [];
            foreach (range(1, 2) as $number) {
                $patient = Patient::factory()->create(['facility_id' => $facility->id]);
                $encounter = Encounter::create([
                    'facility_id' => $facility->id,
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'department_id' => $department->id,
                    'type' => 'ipd',
                    'status' => 'in_progress',
                    'started_at' => now(),
                ]);
                $admissions[] = Admission::create(['facility_id' => $facility->id, 'encounter_id' => $encounter->id, 'status' => 'admitted', 'admitted_at' => now()]);
            }

            BedAllocation::create(['admission_id' => $admissions[0]->id, 'bed_id' => $bed->id, 'allocated_at' => now()]);
            $this->expectException(QueryException::class);
            BedAllocation::create(['admission_id' => $admissions[1]->id, 'bed_id' => $bed->id, 'allocated_at' => now()]);
        });
    }

    public function test_payment_idempotency_key_is_unique_in_tenant(): void
    {
        $tenant = Tenant::factory()->create();

        $this->within($tenant, function (): void {
            $patient = Patient::factory()->create();
            $method = PaymentMethod::create(['code' => 'CASH', 'name' => 'Cash', 'status' => 'active']);
            $payment = [
                'facility_id' => $patient->facility_id,
                'patient_id' => $patient->id,
                'payment_method_id' => $method->id,
                'amount' => '100.2500',
                'currency' => 'INR',
                'paid_at' => now(),
                'idempotency_key' => 'synthetic-payment',
            ];
            $this->assertSame('100.2500', Payment::create($payment)->amount);
            $this->expectException(QueryException::class);
            Payment::create($payment);
        });
    }

    public function test_financial_history_cannot_be_changed_with_query_builder(): void
    {
        $tenant = Tenant::factory()->create();

        $this->within($tenant, function (): void {
            $facility = Facility::factory()->create();
            $entry = FinancialLedgerEntry::create([
                'facility_id' => $facility->id,
                'transaction_id' => 'TEST-LEDGER',
                'account_code' => 'CASH',
                'debit' => '50.0000',
                'credit' => '0.0000',
                'currency' => 'INR',
                'posted_at' => now(),
            ]);

            $this->expectException(QueryException::class);
            DB::table('financial_ledger_entries')->where('id', $entry->id)->update(['debit' => 0]);
        });
    }

    private function within(Tenant $tenant, callable $callback): mixed
    {
        return app(TenantContext::class)->run($tenant->id, $callback);
    }
}
