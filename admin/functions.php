<?php
require 'db.php';
// ✅ Create base URL dynamically
function baseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];

    // Remove /admin or any subfolder beyond /qr/
    $path = $_SERVER['PHP_SELF'];
    $basePath = preg_replace('#/admin.*#', '', dirname($path));

    return rtrim($protocol . $host . $basePath, '/') . '/';
}


// ✅ Create full URL for uploaded image
function fullImageUrl($fileName) {
    if (empty($fileName)) return null;
    
    // If image already contains full URL (e.g. from external link), keep it
    if (preg_match('/^https?:\/\//', $fileName)) {
        return $fileName;
    }

    // Otherwise, prepend your server base URL
    return baseUrl() . "uploads/" . basename($fileName);
}

