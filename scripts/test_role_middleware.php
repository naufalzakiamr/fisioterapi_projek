<?php
require __DIR__ . '/../vendor/autoload.php';
$c = new \Spatie\Permission\Middleware\RoleMiddleware();
echo get_class($c) . PHP_EOL;
