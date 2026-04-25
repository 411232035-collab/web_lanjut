<?php
/**
 * Database Setup Script
 * Buat database komintas_c19 secara otomatis
 */

$host = '127.0.0.1';
$user = 'root';
$password = '';

try {
    // Koneksi tanpa database terlebih dahulu
    $conn = new mysqli($host, $user, $password);
    
    // Cek koneksi
    if ($conn->connect_error) {
        die("❌ Koneksi gagal: " . $conn->connect_error);
    }
    
    // Buat database
    $sql = "CREATE DATABASE IF NOT EXISTS komintas_c19";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Database 'komintas_c19' berhasil dibuat!\n";
    } else {
        die("❌ Error membuat database: " . $conn->error);
    }
    
    $conn->close();
    
} catch (Exception $e) {
    die("❌ Error: " . $e->getMessage());
}
