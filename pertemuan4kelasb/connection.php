<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname= 'todolist';
$port = 3306;

$conn = mysqli_connect($host, $username, $password, $dbname, $port);

if ($conn) {
    echo "Koneksi berhasil <br>";
} else {
    echo "Koneksi gagal <br>"; }