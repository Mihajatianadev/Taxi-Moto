<?php

use flight\Engine;
use flight\database\PdoWrapper;
use flight\debug\database\PdoQueryCapture;
use flight\debug\tracy\TracyExtensionLoader;
use Tracy\Debugger;

/*********************************************
 *         FlightPHP Service Setup           *
 **********************************************/
Debugger::enable();
Debugger::$logDirectory = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'log';
Debugger::$strictMode = true;

if (Debugger::$showBar === true && php_sapi_name() !== 'cli') {
    (new TracyExtensionLoader($app));
}

/**********************************************
 *           Database Service Setup           *
 **********************************************/
$dsn = 'mysql:host=' . $config['database']['host'] .
       ';dbname=' . $config['database']['dbname'] .
       ';charset=utf8mb4';

$pdoClass = Debugger::$showBar === true ? PdoQueryCapture::class : PdoWrapper::class;

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

$app->register('db', $pdoClass, [
    $dsn,
    $config['database']['user'] ?? null,
    $config['database']['password'] ?? null,
    $options
]);

/**********************************************
 *         Third-Party Integrations           *
 **********************************************/
// Exemple Google OAuth:
// $app->register('google_oauth', Google_Client::class, [ $config['google_oauth'] ]);

// Exemple Redis:
// $app->register('redis', Redis::class, [ $config['redis']['host'], $config['redis']['port'] ]);
