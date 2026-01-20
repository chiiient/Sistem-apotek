<?php
// Koneksi ke database
include "koneksi.php";

// Mengambil data supplier
$result = mysqli_query($koneksi, "SELECT * FROM tb_supplier");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Supplier</title>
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
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .container {
            width: 80%;
            max-width: 1200px;
            margin: 0 auto;
        }

        a.btn {
            display: inline-block;
            background: linear-gradient(135deg, #00796b, #004d40); /* Gradient Teal */
            color: white;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            margin-bottom: 20px;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        a.btn:hover {
            background: linear-gradient(135deg, #004d40, #003d34); /* Darker Gradient */
            transform: translateY(-2px);
        }

        a.btn:active {
            background: linear-gradient(135deg, #003d34, #002d2a); /* Even Darker Gradient */
            transform: translateY(1px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #00796b; /* Teal */
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #e0f2f1; /* Light Teal */
        }

        a {
            color: #00796b; /* Teal */
            text-decoration: none;
            margin-right: 10px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Supplier</h1>
        <a href="tambah_supplier.php" class="btn">Tambah Supplier</a>
        <a href="../admin/halaman.php" class="btn">Halaman</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Perusahaan</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Keterangan</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $data['id_supplier']; ?></td>
                        <td><?= $data['perusahaan']; ?></td>
                        <td><?= $data['telp']; ?></td>
                        <td><?= $data['alamat']; ?></td>
                        <td><?= $data['keterangan']; ?></td>
                        <td>
                            <a href="update_supplier.php?id=<?= $data['id_supplier']; ?>">Update</a>
                            <a href="delete_supplier.php?id=<?= $data['id_supplier']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
