<?php
$hosts = ['192.168.88.13', '192.168.88.10', '127.0.0.1'];
$users = ['root', 'sa', 'bigbearcasaos'];
$passes = ['', 'infosys123#', 'bigbearcasaos', 'root'];

foreach ($hosts as $host) {
    foreach ($users as $user) {
        foreach ($passes as $pass) {
            $mysqli = @new mysqli($host, $user, $pass, 'laporanku');
            if (!$mysqli->connect_error) {
                echo "SUCCESS connecting to MySQL at $host with user=$user, pass=$pass\n";
                $res = $mysqli->query("SHOW TABLES");
                while ($row = $res->fetch_array()) {
                    $tbl = $row[0];
                    echo "Table: $tbl\n";
                    $dataRes = $mysqli->query("SELECT * FROM `$tbl`");
                    while ($r = $dataRes->fetch_assoc()) {
                        print_r($r);
                    }
                }
                exit;
            }
        }
    }
}
echo "Could not connect to MySQL laporanku anywhere.\n";
