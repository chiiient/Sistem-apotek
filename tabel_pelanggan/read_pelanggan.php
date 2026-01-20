<?php
// Koneksi ke database
include "koneksi.php";

// Mengambil data pelanggan
$result = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #c4e0e5); /* Gradient Background */
            color: #333;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #00796b; /* Teal */
            margin-bottom: 30px;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #00796b; /* Teal */
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        a {
            color: #00796b; /* Teal */
            text-decoration: none;
            margin-right: 10px;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn {
            display: block;
            width: max-content;
            margin: 20px auto;
            padding: 10px 20px;
            background: #00796b; /* Teal */
            color: white;
            text-align: center;
            border-radius: 8px;
        }

        .btn:hover {
            background: #004d40; /* Darker Teal */
        }
    </style>
</head>
<body>
    <h1>Data Pelanggan</h1>
    <div class="new">
        <a href="tambah_pelanggan.php" class="btn">Tambah Pelanggan</a>
        <a href="../admin/halaman.php" class="btn">Halaman Admin</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID Pelanggan</th>
                <th>Nama Lengkap</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Usia</th>
                <th>Bukti Foto Resep</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['idpelanggan']; ?></td>
                    <td><?= $row['namalengkap']; ?></td>
                    <td><?= $row['alamat']; ?></td>
                    <td><?= $row['telp']; ?></td>
                    <td><?= $row['usia']; ?></td>
                  <td><img src="../img/<?= $row['buktifotoresep']; ?>" alt="" width="200px"></td>
                    <td>
                        <a href="update_pelanggan.php?id=<?= $row['idpelanggan']; ?>">Update</a>
                        <a href="delete_pelanggan.php?id=<?= $row['idpelanggan']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
