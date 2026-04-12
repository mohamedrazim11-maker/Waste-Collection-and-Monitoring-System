<?php
require_once __DIR__ . '/conn.php';

// Keep backward compatibility for files that use $conn.
$conn = $con;

session_start();
