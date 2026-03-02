<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    view('cliente.mis-solicitudes', ['solicitudes' => []])->render();
    echo "NO ERROR\n";
}
catch (\Throwable $e) {
    echo "ERROR MESSAGE:\n";
    echo $e->getMessage() . "\n\n";
    echo "ERROR FILE:\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n\n";
    echo "TRACE:\n";
    echo $e->getTraceAsString() . "\n";
}
