-- ==========================================================
-- Database Schema untuk Web Love Journey
-- ==========================================================

-- 1. Buat database (jika belum ada)
CREATE DATABASE IF NOT EXISTS love_journey;

-- 2. Gunakan database tersebut
USE love_journey;

-- 3. Buat tabel untuk menyimpan pesan balasan dari Surat Cinta
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(255) DEFAULT 'Anonymous',
    message_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh cara memasukkan data (dari form web)
-- INSERT INTO messages (message_text) VALUES ('Terima kasih sayangg! Aku juga beruntung banget punya kamu. Amin untuk doa-doanya <3');

-- Contoh cara mengambil semua data
-- SELECT * FROM messages ORDER BY created_at DESC;
