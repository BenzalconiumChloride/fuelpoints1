<?php
require_once 'global-library/database.php';
require_once 'include/functions.php';

checkUser();

if (isset($_SESSION['user_id'])) {
	$userId = $_SESSION['user_id'];
} else {
	// Handle not logged in
}

echo "<!-- DEBUG index.php: page=" . ($_GET['page'] ?? 'none') . ", pump=" . ($_GET['pump'] ?? 'none') . " -->";

$currentPage = 'Home';
$content = 'home/home.php';
$pageTitle = 'Home';

require_once 'include/template.php';
?>