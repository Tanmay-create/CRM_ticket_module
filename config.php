<?php
// Database configuration - change these to match your WAMP MySQL credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'crm_ticket_module');
define('DB_USER', 'root');
define('DB_PASS', 'TANMAY@55@tt');

// Base URL (adjust if you place project in a subfolder)
define('BASE_URL', '/'); // e.g. '/crm/' if placed in http://localhost/crm/

/* PDO database connection helper */
function pdo() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
    }
    return $pdo;
}
