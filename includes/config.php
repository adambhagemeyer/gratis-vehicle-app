<?php
// Enable error reporting
// Would disable this in a prod environment
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// db config
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // no pw for XAMPP default
define('DB_NAME', 'gratis_vehicles');

// create db connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// start session if not already
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>