<?php
declare(strict_types=1);

// Validate input exists
if (!isset($_GET['test'])) {
    die('Invalid input');
}

// Convert to string and apply strict XSS protection
$input = (string)$_GET['test'];
echo htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8', true);

?>
