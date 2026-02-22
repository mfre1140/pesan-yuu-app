<?php
// config/database.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // <-- PENTING: Ganti dengan password MySQL Anda!
define('DB_NAME', 'PesanyUU');

// Fungsi untuk mendapatkan objek koneksi database
function getDbConnection()
{
    // Membuat koneksi baru ke database menggunakan MySQLi
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Memeriksa apakah koneksi berhasil atau ada error
    if ($conn->connect_error) {
        // Jika ada error, hentikan eksekusi script dan tampilkan pesan error
        die("Koneksi database gagal: " . $conn->connect_error);
    }
    // Mengatur charset menjadi utf8mb4 agar mendukung karakter khusus
    $conn->set_charset("utf8mb4");
    // Mengembalikan objek koneksi
    return $conn;
}
