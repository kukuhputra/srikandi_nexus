<?php
$hosts = ['127.0.0.1', '192.168.88.13', 'localhost'];
foreach ($hosts as $h) {
    $mysqli = @new mysqli($h, 'root', '', 'laporanku');
    if (!$mysqli->connect_error) {
        echo "Successfully connected to MySQL at $h!\n";
        $res = $mysqli->query("SHOW TABLES");
        while ($row = $res->fetch_array()) {
            echo " - Table: " . $row[0] . "\n";
            $sub = $mysqli->query("SELECT * FROM `" . $row[0] . "`");
            while ($r = $sub->fetch_assoc()) {
                print_r($r);
            }
        }
        exit;
    } else {
        echo "Failed at $h: " . $mysqli->connect_error . "\n";
    }
}
echo "Could not connect to MySQL anywhere.\n";
