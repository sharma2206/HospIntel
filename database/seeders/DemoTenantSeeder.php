<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoTenantSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        DB::transaction(function (): void {
            $tenant = Tenant::firstOrCreate(['code' => 'DEMO'], [
                'name' => 'Synthetic Demo Hospital',
                'slug' => 'synthetic-demo',
            ]);

            app(TenantContext::class)->run($tenant->id, function (): void {
                if (Facility::where('code', 'DEMO-FAC')->exists()) {
                    return;
                }

                $facility = Facility::factory()->create(['code' => 'DEMO-FAC']);
                Department::create(['code' => 'OPD', 'name' => 'Outpatient']);
                Doctor::factory()->create();
                Patient::factory()->count(3)->create(['facility_id' => $facility->id]);
            });
        });
    }
}
