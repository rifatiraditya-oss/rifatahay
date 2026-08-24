<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$query  = "SELECT * FROM siswa WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data   = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $kelas = $_POST['kelas'];

    $update_query = "UPDATE siswa SET nama='$nama', email='$email', kelas='$kelas' WHERE id='$id'";
    $update_result = mysqli_query($conn, $update_query);

    if($update_result) {
        echo "<script>alert('Data siswa berhasil diubah!'); window.location='tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
</head>
<body>

    <h2>Edit Data Siswa</h2>

    <form method="POST" action="">
        <label for="nama">Nama</label><br>
        <input type="text" id="nama" name="nama" value="<?php echo $data['nama']; ?>" required><br><br>

        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="<?php echo $data['email']; ?>" required><br><br>

        <label for="kelas">Kelas</label><br>
        <input type="text" id="kelas" name="kelas" value="<?php echo $data['kelas']; ?>" required><br><br>

        <button type="submit" name="update">Update</button>
        <a href="tampil.php">Batal</a>
    </form>

</body>
</html>