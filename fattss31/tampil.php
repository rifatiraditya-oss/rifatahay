<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa</title>
    
    <style>
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        table, th, td { border: 1px solid #d3d3d3; }
        th, td { padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; color: white; border-radius: 3px; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #dc3545; }
        .btn-logout { background-color: #6c757d; }
    </style>
</head>
<body>

    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h2>
    <p>Status Hak Akses (Role): <strong><?= htmlspecialchars($_SESSION['role']); ?></strong></p>
    
    <a href="form_siswa.php">+ Tambah Siswa Baru</a> | 
    <a href="logout.php" class="btn btn-logout" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
    <br><br>

    <h3>Daftar Siswa Sekolah</h3>

    <table>
        <tr>
            <th>Id</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = "SELECT * FROM siswa";
        $result = mysqli_query($conn, $query);
        
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['kelas'] . "</td>";
            echo "<td>
                    <a href='edit.php?id=" . $row['id'] . "' class='btn btn-edit'>Edit</a>
                    <a href='hapus.php?id=" . $row['id'] . "' class='btn btn-delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Hapus</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>

</body>
</html>