<?php
/*
 * File: src/db-config.php
 * Description: Handles the database connection.
 * This file is included by all logic files that need to talk to the DB.
 */

// 1. Set Your Database Credentials
// (Replace with your own settings)
define('DB_HOST', '127.0.0.1'); // 'localhost'
define('DB_NAME', 'thesis_system');
define('DB_USER', 'root');
define('DB_PASS', ''); // Your MySQL password (often empty in XAMPP)
define('DB_CHAR', 'utf8mb4');

// 2. Set up the "DSN" (Data Source Name)
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHAR;

// 3. Set PDO options for error handling and fetching
$options = [
    // Throw an exception if an error occurs
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    
    // Fetch results as an associative array (e.g., $row['name'])
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    
    // Use real prepared statements for security
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// 4. Create the PDO connection object
try {
    // This is the variable you will use in all other files
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (\PDOException $e) {
    // If connection fails, stop the script and show the error.
    // In production, you'd log this error and show a generic message.
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>