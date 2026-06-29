<?php
require_once 'config.php';

// Membuat koneksi
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Menangkap data dari form (atribut name="message")
if(isset($_POST['message']) && !empty(trim($_POST['message']))) {
    $pesan = trim($_POST['message']);
    
    // Menyimpan pesan ke tabel messages
    $stmt = $conn->prepare("INSERT INTO messages (message_text) VALUES (?)");
    $stmt->bind_param("s", $pesan);
    
    if($stmt->execute()) {
        // Jika berhasil, munculkan notifikasi lalu kembalikan ke index.html
        echo "<script>alert('Pesan berhasil terkirim sayang! Makasih yaa.'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pesan, coba lagi ya.'); window.location.href='index.html';</script>";
    }
    
    $stmt->close();
} else {
    echo "<script>alert('Pesan tidak boleh kosong!'); window.location.href='index.html';</script>";
}

$conn->close();
?>
