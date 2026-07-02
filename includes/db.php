<?php
// =====================================================
// Database Connection Configuration
// =====================================================
// The script auto-detects if it's running locally (XAMPP)
// or on the live InfinityFree server.
// =====================================================

// Detect environment: localhost vs live server
$is_local = ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_ADDR'] === '127.0.0.1' || $_SERVER['SERVER_ADDR'] === '::1');

if ($is_local) {
    // ── LOCAL XAMPP SETTINGS ──
    $host    = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "iteca_marketplace";
} else {
    // ── LIVE INFINITYFREE SETTINGS ──
    $host    = "sql207.infinityfree.com";
    $db_user = "if0_42254012";
    $db_pass = "Vmjfa2PVdK";
    $db_name = "if0_42254012_database";
}

// Connect to MySQL
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

// Check if connection failed
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>