<?php
/**
 * Database Setup Script
 * Run this file once to create the database and tables
 */

// Database connection parameters
$host = 'localhost';
$user = 'root';
$pass = '';

// Create connection (without specifying database)
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("❌ Koneksi gagal: " . $conn->connect_error);
}

echo "✓ Koneksi berhasil\n\n";

// Read schema file
$schema_file = __DIR__ . '/database/schema.sql';
if (!file_exists($schema_file)) {
    die("❌ File schema.sql tidak ditemukan!");
}

$schema = file_get_contents($schema_file);

// Split queries by semicolon and execute
$queries = array_filter(array_map('trim', explode(';', $schema)));

foreach ($queries as $query) {
    if (empty($query)) continue;
    
    if ($conn->multi_query($query)) {
        // Process result set
        do {
            if ($res = $conn->store_result()) {
                $res->free();
            }
        } while ($conn->next_result());
        echo "✓ Query berhasil\n";
    } else {
        echo "❌ Query gagal: " . $conn->error . "\n";
    }
}

echo "\n✅ Setup database selesai!\n";
echo "📧 Email admin: admin@sdnusantara.sch.id\n";
echo "🔐 Password admin: admin123\n";

$conn->close();
?>
