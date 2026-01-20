<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Obat</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #c4e0e5); /* Gradient Background */
            color: #333;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            text-align: center;
            color: #00796b; /* Teal */
            margin-bottom: 30px;
        }

        .button{
            display: flex;
            gap: 20px; /* Space between buttons */
        }
        table {
            width: 90%;
            max-width: 1200px;
            border-collapse: collapse;
            background-color: #ffffff; /* White */
            margin: 20px 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #cccccc;
        }

        th {
            background-color: #00796b; /* Teal */
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e0f7fa;
            cursor: pointer;
        }

        td {
            color: #333;
        }

        th:first-child, td:first-child {
            width: 50px;
            text-align: center;
        }

        .aksi-button, .kembali-button {
            padding: 8px 16px;
            background: linear-gradient(135deg, #00796b, #004d40); /* Gradient Teal */
            color: white;
            border: none;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            text-decoration: none;
        }

        .aksi-button:hover, .kembali-button:hover {
            background: linear-gradient(135deg, #004d40, #003d34); /* Darker Gradient */
            transform: translateY(-2px);
        }

        .aksi-button:active, .kembali-button:active {
            background: linear-gradient(135deg, #003d34, #002d2a); /* Even Darker Gradient */
            transform: translateY(1px);
        }

        .aksi-button-container {
            display: flex;
            gap: 10px; /* Space between buttons */
        }

        .kembali-button {
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>Daftar Obat</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Perusahaan</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok Obat</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
                include 'koneksi.php';
                $no = 1;
                $data_obat = mysqli_query($koneksi, "SELECT id_obat, perusahaan,
                namaobat, kategoriobat, hargajual, hargabeli, stok_obat,
                tb_obat.keterangan FROM tb_obat INNER JOIN tb_supplier USING(
                    id_supplier)");
                while ($data = mysqli_fetch_assoc($data_obat)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['perusahaan'] ?></td>
                <td><?= $data['namaobat'] ?></td>
                <td><?= $data['kategoriobat'] ?></td>
                <td><?= $data['hargajual'] ?></td>
                <td><?= $data['hargabeli'] ?></td>
                <td><?= $data['stok_obat'] ?></td>
                <td><?= $data['keterangan'] ?></td>
                <td>
                    <div class="aksi-button-container">
                        <a href="update.php?id_obat=<?= $data['id_obat'] ?>" class="aksi-button">Edit</a>
                        <a href="delete.php?id_obat=<?= $data['id_obat'] ?>" class="aksi-button">Delete</a>
                </td>
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
    <div class="button">
    <a href="tambah_obat.php" class="kembali-button">Tambah Obat</a>
    <a href="../admin/halaman.php" class="kembali-button">Halaman</a>
    </div>
</body>
</html>
