<?php
declare(strict_types=1);

define('APP_NAME', getenv('APP_NAME') ?: 'Charite Krankenhaus');
define('BASE_URL', getenv('BASE_URL') ?: ''); // Example: '/charite' when installed in a subfolder
define('DB_DRIVER', getenv('DB_DRIVER') ?: 'mysql');
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'charite_hospital');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DATABASE_URL', getenv('DATABASE_URL') ?: '');

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Europe/Berlin');
