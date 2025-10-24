<?php
// App configuration
// Adjust these to match your MySQL setup
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'redbite_app');

// General app settings
define('APP_NAME', 'RedBite');
// If hosting under a subfolder, set BASE_PATH like '/myapp/'. Keep trailing slash.
define('BASE_PATH', '/');
// Session name for admin login
define('SESSION_NAME', 'redbite_admin');

// Default timezone
date_default_timezone_set('UTC');
