<?php

// $host = 'localhost';
// $user = 'root';
// $pass = '';
// $db   = 'db_ecommerce';

// $conn = new mysqli($host, $user, $pass, $db);

// if ($conn->connect_error) {
//     die("Koneksi Gagal: " . $conn->connect_error);
// }
// 

$host = 'shinkansen.proxy.rlwy.net';
$user = 'root';
$pass = 'ZoEGgFDJifJlVyaPlxDDhAwmUTOMBwJA';
$db   = 'railway';
$port = '30714';

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}
