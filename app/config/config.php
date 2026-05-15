<?php
// =========================================
// Application Configuration
// =========================================
define('APP_NAME', 'BarangayHub');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/barangay-system/public');
// define('ROOT_PATH', dirname(__DIR__, 2));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads/facility_images');
define('UPLOAD_URL', BASE_URL . '/uploads/facility_images');

// =========================================
// Database Configuration
// =========================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'barangay_scheduling_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// =========================================
// Session Configuration
// =========================================
define('SESSION_NAME', 'barangay_session');
define('SESSION_LIFETIME', 7200); // 2 hours

// =========================================
// App Settings
// =========================================
define('ITEMS_PER_PAGE', 10);
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
