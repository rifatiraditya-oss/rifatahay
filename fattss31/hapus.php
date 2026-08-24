<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $query  = "DELETE FROM siswa WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    if($result) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='tampil.php';</script>";
    }
} else {
    header("Location: tampil.php");
}
?>