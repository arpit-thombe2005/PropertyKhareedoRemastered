<?php
// db.php — Neon PostgreSQL Database connection using connection string

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get connection string from environment variable
// Format: "host=hostname port=5432 dbname=database user=username password=password"
// Or Neon connection string format: "postgresql://user:password@host:port/database?sslmode=require"
$connectionString = getenv('DATABASE_URL') ?: '';

if (empty($connectionString)) {
    http_response_code(500);
    die(json_encode([
        'error' => 'Database connection string not configured',
        'details' => 'Please set DATABASE_URL environment variable'
    ]));
}

// If connection string is in URI format, convert it to pg_connect format
if (strpos($connectionString, 'postgresql://') === 0 || strpos($connectionString, 'postgres://') === 0) {
    // Parse URI format: postgresql://user:password@host:port/database?params
    $parsed = parse_url($connectionString);
    
    $host = $parsed['host'] ?? 'localhost';
    $port = $parsed['port'] ?? 5432;
    $database = ltrim($parsed['path'] ?? '', '/');
    $user = $parsed['user'] ?? '';
    $password = $parsed['pass'] ?? '';
    
    // Extract query parameters
    $query = [];
    if (isset($parsed['query'])) {
        parse_str($parsed['query'], $query);
    }
    
    // Build pg_connect format
    $connectionString = "host={$host} port={$port} dbname={$database} user={$user} password={$password}";
    
    // Add SSL mode if specified
    if (isset($query['sslmode'])) {
        $connectionString .= " sslmode={$query['sslmode']}";
    } else {
        $connectionString .= " sslmode=require";
    }
}

// Connect to PostgreSQL
$conn = pg_connect($connectionString);

if ($conn === false) {
    $error = pg_last_error();
    file_put_contents(__DIR__ . '/db_error.log', $error . PHP_EOL, FILE_APPEND);
    http_response_code(500);
    die(json_encode([
        'error' => 'Database connection failed',
        'details' => $error
    ]));
}
// Connection resource is $conn to be used in other scripts
?>
