<?php

$page = $_GET['page'] ?? 'pumpboy';

$routes = [
    'pumpboy' => 'home/pumpboy/pumpboy.php',
    'cashier' => 'home/cashier/cashier.php'
];

$module = $routes[$page] ?? $routes['pumpboy'];

include $_SERVER['DOCUMENT_ROOT'] . '/' . $webRoot . '/' . $module;
?>