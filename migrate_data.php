<?php
/**
 * Data Migration Script
 * 
 * This script helps migrate data from Azure SQL Database to Neon PostgreSQL
 * 
 * IMPORTANT: 
 * 1. Update the Azure SQL connection details below
 * 2. Update the Neon PostgreSQL connection details in db.php or use environment variables
 * 3. Run this script once to transfer data
 * 4. Delete this file after migration is complete
 */

// Azure SQL Database connection (source)
$azureServer = "propertykhareedobackup.database.windows.net";
$azureDatabase = "PropertyKhareedoBackup";
$azureUsername = "basil.shaikh@vit.edu.in";
$azurePassword = "Act786786";

// Check if sqlsrv extension is available (for source database)
if (!function_exists('sqlsrv_connect')) {
    die("Error: sqlsrv extension is required for migration. Install Microsoft Drivers for PHP for SQL Server.\n");
}

$azureConnectionInfo = [
    "Database" => $azureDatabase,
    "UID" => $azureUsername,
    "PWD" => $azurePassword,
    "Authentication" => "ActiveDirectoryPassword"
];

$azureConn = sqlsrv_connect($azureServer, $azureConnectionInfo);

if ($azureConn === false) {
    die("Error connecting to Azure SQL: " . print_r(sqlsrv_errors(), true) . "\n");
}

echo "Connected to Azure SQL Database\n";

// Neon PostgreSQL connection (destination)
require 'db.php';

if ($conn === false) {
    die("Error connecting to Neon PostgreSQL\n");
}

echo "Connected to Neon PostgreSQL\n\n";

// Migrate users table
echo "Migrating users table...\n";
$sqlUsers = "SELECT Fname, Mname, Lname, email, username, password_hash, gender, phone, altPhone, reset_token, reset_expiry FROM users";
$stmtUsers = sqlsrv_query($azureConn, $sqlUsers);

if ($stmtUsers === false) {
    die("Error fetching users: " . print_r(sqlsrv_errors(), true) . "\n");
}

$userCount = 0;
while ($row = sqlsrv_fetch_array($stmtUsers, SQLSRV_FETCH_ASSOC)) {
    // Handle datetime objects
    $resetExpiry = null;
    if (isset($row['reset_expiry']) && $row['reset_expiry'] instanceof DateTime) {
        $resetExpiry = $row['reset_expiry']->format('Y-m-d H:i:s');
    } elseif (isset($row['reset_expiry'])) {
        $resetExpiry = $row['reset_expiry'];
    }
    
    $insertSql = "INSERT INTO users (Fname, Mname, Lname, email, username, password_hash, gender, phone, altPhone, reset_token, reset_expiry) 
                  VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11)
                  ON CONFLICT (email) DO NOTHING";
    
    $params = [
        $row['Fname'] ?? null,
        $row['Mname'] ?? null,
        $row['Lname'] ?? null,
        $row['email'],
        $row['username'],
        $row['password_hash'],
        $row['gender'] ?? null,
        $row['phone'] ?? null,
        $row['altPhone'] ?? null,
        $row['reset_token'] ?? null,
        $resetExpiry
    ];
    
    $result = pg_query_params($conn, $insertSql, $params);
    if ($result !== false) {
        $userCount++;
    } else {
        echo "Warning: Failed to insert user " . $row['email'] . ": " . pg_last_error($conn) . "\n";
    }
}

echo "Migrated $userCount users\n\n";

// Migrate Properties table
echo "Migrating Properties table...\n";
$sqlProperties = "SELECT city, p_type, p_name, price_lakhs, image_url, p_address, p_status FROM Properties";
$stmtProperties = sqlsrv_query($azureConn, $sqlProperties);

if ($stmtProperties === false) {
    die("Error fetching properties: " . print_r(sqlsrv_errors(), true) . "\n");
}

$propertyCount = 0;
while ($row = sqlsrv_fetch_array($stmtProperties, SQLSRV_FETCH_ASSOC)) {
    $insertSql = "INSERT INTO Properties (city, p_type, p_name, price_lakhs, image_url, p_address, p_status) 
                  VALUES ($1, $2, $3, $4, $5, $6, $7)";
    
    $params = [
        $row['city'] ?? null,
        $row['p_type'] ?? null,
        $row['p_name'] ?? null,
        $row['price_lakhs'] ?? null,
        $row['image_url'] ?? null,
        $row['p_address'] ?? null,
        $row['p_status'] ?? null
    ];
    
    $result = pg_query_params($conn, $insertSql, $params);
    if ($result !== false) {
        $propertyCount++;
    } else {
        echo "Warning: Failed to insert property " . ($row['p_name'] ?? 'unknown') . ": " . pg_last_error($conn) . "\n";
    }
}

echo "Migrated $propertyCount properties\n\n";

// Close connections
sqlsrv_close($azureConn);
pg_close($conn);

echo "Migration completed successfully!\n";
echo "Total users migrated: $userCount\n";
echo "Total properties migrated: $propertyCount\n";
echo "\nPlease delete this file (migrate_data.php) after verifying the migration.\n";

