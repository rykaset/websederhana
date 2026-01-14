<?php
session_start();

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'movie_';

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_escape_string($conn, mysqli_connect_error()));
}

?>