<?php

// Creates and removes only a uniquely named local verification schema.
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$config = config('database.connections.mysql');
if (! in_array($config['host'], ['127.0.0.1', 'localhost', '::1'], true)) {
    throw new RuntimeException('Schema verification requires a local MySQL server.');
}

$name = 'hospintel_verify_'.bin2hex(random_bytes(8));
$host = $config['host'];
$port = $config['port'];
$server = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $config['username'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$server->exec("CREATE DATABASE `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

try {
    config(['database.default' => 'mysql', 'database.connections.mysql.database' => $name, 'database.connections.mysql.url' => null]);
    DB::purge('mysql');
    if (in_array('--tests', $argv, true)) {
        $process = new Process([PHP_BINARY, 'artisan', 'test'], dirname(__DIR__), [
            'APP_ENV' => 'testing',
            'DB_CONNECTION' => 'mysql',
            'DB_DATABASE' => $name,
            'DB_URL' => '',
            'DB_HOST' => $host,
            'DB_PORT' => $port,
            'DB_USERNAME' => $config['username'],
            'DB_PASSWORD' => $config['password'],
        ]);
        $process->setTimeout(300);
        $process->mustRun(fn ($type, $buffer) => print $buffer);
        echo 'MySQL tests completed in an isolated schema.'.PHP_EOL;
    } else {
        $exit = Artisan::call('migrate', ['--force' => true]);
        if ($exit !== 0) {
            throw new RuntimeException(Artisan::output());
        }
        app()->detectEnvironment(fn () => 'testing');
        $exit = Artisan::call('db:seed', ['--force' => true]);
        if ($exit !== 0) {
            throw new RuntimeException(Artisan::output());
        }
        echo 'Local server: '.$server->query('SELECT VERSION()')->fetchColumn().PHP_EOL;
        echo 'Migrated and seeded '.count(DB::connection()->getSchemaBuilder()->getTables($name)).' tables.'.PHP_EOL;
    }

    if (in_array('--docs', $argv, true)) {
        (static function (string $schemaName): void {
            $schema = DB::connection()->getSchemaBuilder();
            $databaseType = 'MySQL';
            require __DIR__.'/generate-database-docs.php';
        })($name);
    }
} finally {
    DB::disconnect('mysql');
    $server->exec("DROP DATABASE `{$name}`");
}
