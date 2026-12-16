<?php
// Utility (not counted in the 25 pages): log out
require_once __DIR__ . '/includes/functions.php';
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
