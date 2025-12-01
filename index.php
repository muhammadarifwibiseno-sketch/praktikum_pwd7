<?php
include "database.php";
include "buku.php";

$database = new Database();
$db = $database->getConnection();
$buku = new Buku($db);
$data = $buku->tampilSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Data Buku Perpustakaan</title>
</head>
<body>
    <h2>📚 Daftar Buku Perpustakaan</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Kategori</th>
        </tr>

        <?php $no = 1; while($row = $data->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['judul'] ?></td>
            <td><?= $row['penulis'] ?></td>
            <td><?= $row['tahun'] ?></td>
            <td><?= $row['kategori'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
