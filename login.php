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
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Validasi input
if (empty($email) || empty($password)) {
    echo json_encode([
        "success" => false,
        "message" => "Email dan password harus diisi!"
    ]);
    exit();
}

// Hash password untuk pencocokan
$hashed_password = md5($password);

// Cek login
$sql = "SELECT * FROM users WHERE email = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $hashed_password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode([
        "success" => true,
        "message" => "Login berhasil!",
        "user" => [
            "id" => $user['id'],
            "nama" => $user['nama'],
            "email" => $user['email']
        ]
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Email atau password salah!"
    ]);
}

$stmt->close();
$conn->close();
?>