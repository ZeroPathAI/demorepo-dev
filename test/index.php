<?php
declare(strict_types=1);

// Validate input exists
if (!isset($_GET['test'])) {
    die('Invalid input');
}

// Convert to string and apply both XSS and SQL injection protection
$input = (string)$_GET['test'];
$input = addslashes($input); // Add SQL injection protection
echo htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8', true);

?>
