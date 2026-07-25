<?php
/**
 * Customer Logout
 */
require_once __DIR__ . '/includes/functions.php';
unset($_SESSION['customer_id'], $_SESSION['customer_name']);
setFlash('success', 'You have been logged out.');
redirect(SITE_URL . '/index.php');
