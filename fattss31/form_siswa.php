<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if(isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $kelas = $_POST['kelas'];

    $query = "INSERT INTO siswa (nama, email, kelas) VALUES ('$nama', '$email', '$kelas')";
    $result = mysqli_query($conn, $query);

    if($result) {
        echo "<script>alert('Data siswa berhasil disimpan!'); window.location='tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
</head>
<body>

    <h2>Tambah Data Siswa</h2>

    <form method="POST" action="">
        <label for="nama">Nama</label><br>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="kelas">Kelas</label><br>
        <input type="text" id="kelas" name="kelas" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="tampil.php">Batal</a>
    </form>

</body>
</html>