<?php
declare(strict_types=1);

// Validate input exists
if (!isset($_GET['test'])) {
    die('Invalid input');
}

// Convert to string and apply strict XSS protection
$input = (string)$_GET['test'];
$sanitized = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5 | ENT_SUBSTITUTE, 'UTF-8', true);
echo $sanitized;

?>
