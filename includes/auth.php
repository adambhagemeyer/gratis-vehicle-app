<?php
// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// login required. Redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../public/login.php');
        exit();
    }
}

// logout user
function logout() {
    session_unset();
    session_destroy();
    header('Location: ../public/login.php');
    exit();
}
?>