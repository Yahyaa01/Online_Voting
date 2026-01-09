<?php
// config/functions.php

session_start();

/**
 * Sanitize user input
 */
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect to a specific URL
 */
function redirect($url)
{
    header("Location: $url");
    exit();
}

/**
 * Set a flash message
 */
function set_flash_message($message, $type = 'success')
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Display flash message
 */
function display_flash_message()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . $flash['type'] . ' alert-dismissible fade show" role="alert">
                ' . $flash['message'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

/**
 * Check if user is logged in
 */
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Required Login check
 */
function require_login()
{
    if (!is_logged_in()) {
        set_flash_message("Please login to access this page.", "warning");
        redirect("login.php");
    }
}

/**
 * Required Admin check
 */
function require_admin()
{
    require_login();
    if (!is_admin()) {
        set_flash_message("Access denied. Admin privileges required.", "danger");
        redirect("index.php");
    }
}
?>