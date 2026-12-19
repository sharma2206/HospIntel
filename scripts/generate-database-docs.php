<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

if (! isset($schema)) {
    require __DIR__.'/../vendor/autoload.php';
    $app = require __DIR__.'/../bootstrap/app.php';
    $app->make(Kernel::class)->bootstrap();

    // Introspect the migration result in a new in-memory database.
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null]);
    DB::purge('sqlite');
    if (Artisan::call('migrate', ['--force' => true]) !== 0) {
        throw new RuntimeException(Artisan::output());
    }
    $schema = DB::connection()->getSchemaBuilder();
    $schemaName = 'main';
    $databaseType = 'SQLite';
}

$tables = $schema->getTables($schemaName);
usort($tables, fn ($left, $right) => strcmp($left['name'], $right['name']));
$dictionary = "# Database data dictionary\n\nGenerated from executable migrations using an isolated {$databaseType} database. MySQL is the deployment database. Datetime values are stored in UTC. Financial and stock quantities use decimal(18,4) in MySQL. Internal keys are numeric, exposed entity identifiers are ULIDs.\n\n";
$diagram = "# Entity relationship diagram\n\nAll migrated tables and declared foreign keys are represented below. The data dictionary records composite foreign keys and unique constraints.\n\n```mermaid\nerDiagram\n";

foreach ($tables as $table) {
    $name = $table['name'];
    $tableColumns = $schema->getColumns($name);
    $foreignKeys = $schema->getForeignKeys($name);
    $indexes = $schema->getIndexes($name);
    $dictionary .= "## `{$name}`\n\n| Column | Type | Nullable | Default |\n| --- | --- | --- | --- |\n";
    $diagram .= "    {$name} {\n";
    foreach ($tableColumns as $column) {
        $columnName = $column['name'];
        $type = $column['type'];
        $nullable = $column['nullable'] ? 'Yes' : 'No';
        $default = str_replace(['|', "\n"], ['\\|', ' '], (string) ($column['default'] ?? ''));
        $dictionary .= "| `{$columnName}` | `{$type}` | {$nullable} | {$default} |\n";
        $diagramType = preg_replace('/[^a-zA-Z0-9_]/', '_', $column['type_name']);
        $keys = [];
        if (collect($indexes)->contains(fn ($index) => $index['primary'] && in_array($columnName, $index['columns'], true))) {
            $keys[] = 'PK';
        }
        if (collect($foreignKeys)->contains(fn ($foreign) => in_array($columnName, $foreign['columns'], true))) {
            $keys[] = 'FK';
        }
        if (collect($indexes)->contains(fn ($index) => ! $index['primary'] && $index['unique'] && $index['columns'] === [$columnName])) {
            $keys[] = 'UK';
        }
        $diagram .= "        {$diagramType} {$columnName}".($keys ? ' '.implode(', ', $keys) : '')."\n";
    }
    $diagram .= "    }\n";
    $dictionary .= "\nIndexes and constraints\n\n";
    foreach ($indexes as $index) {
        $kind = $index['primary'] ? 'Primary key' : ($index['unique'] ? 'Unique' : 'Index');
        $columns = implode(', ', $index['columns']);
        $dictionary .= "- {$kind} `{$index['name']}` ({$columns})\n";
    }
    foreach ($foreignKeys as $foreign) {
        $columns = implode(', ', $foreign['columns']);
        $foreignColumns = implode(', ', $foreign['foreign_columns']);
        $target = $foreign['foreign_table'];
        $optional = collect($tableColumns)->contains(fn ($column) => in_array($column['name'], $foreign['columns'], true) && $column['nullable']);
        $parent = $optional ? 'o|' : '||';
        $unique = collect($indexes)->contains(fn ($index) => $index['unique'] && ! array_diff($index['columns'], $foreign['columns']));
        $child = $unique ? 'o|' : 'o{';
        $diagram .= "    {$target} {$parent}--{$child} {$name} : \"{$columns}\"\n";
        $dictionary .= "- Foreign key ({$columns}) references `{$target}` ({$foreignColumns}), delete {$foreign['on_delete']}\n";
    }
    $dictionary .= "\n";
}
$diagram .= "```\n";
file_put_contents(__DIR__.'/../docs/database-dictionary.md', $dictionary);
file_put_contents(__DIR__.'/../docs/database-erd.md', $diagram);
echo 'Documented '.count($tables).' tables.'.PHP_EOL;
