<?php
// Disable error reporting untuk clean JSON output
error_reporting(0);
ini_set('display_errors', 0);

// Start output buffering
ob_start();

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Koneksi database
$host = "localhost";
$username = "root";
$password = "";
$dbname = "db_ecommerce";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Connection failed: " . $conn->connect_error
    ]);
    exit();
}

// Ambil data dari POST
$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Validasi input
if (empty($nama) || empty($email) || empty($password)) {
    echo json_encode([
        "success" => false,
        "message" => "Semua field harus diisi!"
    ]);
    exit();
}

// Hash password
$hashed_password = md5($password);

// Cek apakah email sudah ada
$check_email = "SELECT id FROM users WHERE email = ?";
$stmt = $conn->prepare($check_email);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Email sudah terdaftar!"
    ]);
    exit();
}

// Insert user baru
$sql = "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nama, $email, $hashed_password);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Registrasi berhasil!"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Registrasi gagal: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();

// Clean output buffer dan send JSON
ob_end_flush();