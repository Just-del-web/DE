<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/../config/database.php';

$maxAttempts = 5;
$pdo = null;

for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
    try {
        $pdo = db();
        break;
    } catch (Throwable $e) {
        fwrite(STDERR, "DB connection attempt {$attempt}/{$maxAttempts} failed: {$e->getMessage()}\n");
        if ($attempt < $maxAttempts) {
            sleep(2);
        }
    }
}

if (!$pdo instanceof PDO) {
    fwrite(STDERR, "Skipping automatic schema initialization: database unreachable.\n");
    exit(0);
}

$driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
if ($driver === 'pgsql') {
    $sql = file_get_contents(__DIR__ . '/schema.pgsql.sql');
    if ($sql !== false) {
        $pdo->exec($sql);
        fwrite(STDOUT, "PostgreSQL schema verified/initialized.\n");
    }
}
