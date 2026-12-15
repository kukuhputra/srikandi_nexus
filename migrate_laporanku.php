<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== MIGRATING DATA FROM MYSQL (laporanku) TO POSTGRESQL (nexus_db) ===\n";

// Connect to MySQL
$mysqlHost = '127.0.0.1';
$mysqlUser = 'root';
$mysqlPass = '';
$mysqlDb = 'laporanku';

$mysqli = @new mysqli($mysqlHost, $mysqlUser, $mysqlPass, $mysqlDb);
if ($mysqli->connect_error) {
    die("MySQL Connection failed: " . $mysqli->connect_error . "\n");
}

// Get tables in MySQL
$tablesRes = $mysqli->query("SHOW TABLES");
$tables = [];
while ($row = $tablesRes->fetch_array()) {
    $tables[] = $row[0];
}
echo "MySQL Tables found: " . implode(', ', $tables) . "\n";

// Let's inspect data in MySQL tables
foreach ($tables as $table) {
    $res = $mysqli->query("SELECT * FROM `$table`");
    echo "Table [$table] has " . $res->num_rows . " rows.\n";
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
}
$mysqli->close();
