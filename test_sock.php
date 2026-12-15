<?php
$fp = @fsockopen('192.168.88.13', 3306, $errno, $errstr, 2);
if ($fp) {
    echo "Port 3306 on 192.168.88.13 is OPEN!\n";
    fclose($fp);
    $mysqli = @new mysqli('192.168.88.13', 'root', '', 'laporanku');
    if ($mysqli->connect_error) {
        echo "MySQL connect error with empty pass: " . $mysqli->connect_error . "\n";
        // try aaPanel default root pass or others
        $mysqli2 = @new mysqli('192.168.88.13', 'root', 'root', 'laporanku');
        if (!$mysqli2->connect_error) {
            echo "Connected with password 'root'!\n";
        }
    } else {
        echo "Connected with empty password!\n";
    }
} else {
    echo "Port 3306 on 192.168.88.13 is CLOSED or unreachable ($errstr).\n";
}
