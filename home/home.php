<?php
// This file is included by the main index.php, which is in the root folder.
echo "<!-- DEBUG home.php START -->";

$mainPage = $_GET['page'] ?? 'pumpboy'; // Get the main module requested
echo "<!-- DEBUG home.php: mainPage=" . $mainPage . " -->";

$moduleRoutes = [
    'pumpboy' => 'pumpboy/pumpboy.php',
    'cashier' => 'cashier/cashier.php'
];

$moduleFile = $moduleRoutes[$mainPage] ?? $moduleRoutes['pumpboy'];
echo "<!-- DEBUG home.php: including " . $moduleFile . " -->";

include $moduleFile;

echo "<!-- DEBUG home.php END -->";
?>