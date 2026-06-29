<?php
header('Content-Type: application/json');
require_once 'config.php';

// Membuat koneksi
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

// Mengambil pesan dari database
$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = [];

if($result) {
    while($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}

echo json_encode($messages);
$conn->close();
?>
