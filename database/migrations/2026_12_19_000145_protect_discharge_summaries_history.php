<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['UPDATE', 'DELETE'] as $operation) {
            $trigger = 'immutable_discharge_summaries_'.strtolower($operation);
            $statement = match (DB::getDriverName()) {
                'mysql', 'mariadb' => "CREATE TRIGGER {$trigger} BEFORE {$operation} ON discharge_summaries FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Historical records are immutable'",
                'sqlite' => "CREATE TRIGGER {$trigger} BEFORE {$operation} ON discharge_summaries BEGIN SELECT RAISE(ABORT, 'Historical records are immutable'); END",
                default => throw new LogicException('Unsupported history protection database.'),
            };
            DB::unprepared($statement);
        }
    }

    public function down(): void
    {
        foreach (['update', 'delete'] as $operation) {
            DB::unprepared("DROP TRIGGER IF EXISTS immutable_discharge_summaries_{$operation}");
        }
    }
};
