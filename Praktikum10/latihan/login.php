<?php 
include 'koneksi.php';
session_start();

$pesan_sukses = isset($_SESSION['pesan_sukses']) ? $_SESSION['pesan_sukses'] : '';
unset($_SESSION['pesan_sukses']);

if(isset($_SESSION['nama'])){
    header("Location: home.php");
    exit();
}
if(isset($_POST['login'])){
    $nama = $_POST['nama'];

    $query = "SELECT * FROM users WHERE nama = '$nama'";
    $result = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['umur'] = $row['umur'];
        $_SESSION['email'] = $row['email'];

        header("Location: home.php");
        exit();
    } else {
        $pesan_error = "Nama tidak ditemukan. Silakan daftar terlebih dahulu.";
    }
}