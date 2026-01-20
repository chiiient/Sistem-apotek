<?php
// Koneksi ke database
include "koneksi.php";

// Proses penambahan data supplier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $perusahaan = $_POST['perusahaan'];
    $telp = $_POST['telp'];
    $alamat = $_POST['alamat'];
    $keterangan = $_POST['keterangan'];

    $query = "INSERT INTO tb_supplier (perusahaan, telp, alamat, keterangan) VALUES ('$perusahaan', '$telp', '$alamat', '$keterangan')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='read_supplier.php';</script>";
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Supplier</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #c4e0e5); /* Gradient background */
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        h1 {
            text-align: center;
            color: #00796b; /* Teal color */
            margin-bottom: 20px;
        }

        form {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #00796b;
        }

        input[type="text"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #00796b;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #00796b, #004d40); /* Gradient button */
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #004d40, #003d34); /* Darker gradient */
            transform: translateY(-2px);
        }

        input[type="submit"]:active {
            background: linear-gradient(135deg, #003d34, #002d2a); /* Even darker gradient */
            transform: translateY(1px);
        }
    </style>
</head>
<body>
    <form action="" method="POST">
        <h1>Tambah Data Supplier</h1>
        <label for="perusahaan">Nama Perusahaan</label>
        <input type="text" name="perusahaan" id="perusahaan" required>

        <label for="telp">Telepon</label>
        <input type="text" name="telp" id="telp" required>

        <label for="alamat">Alamat</label>
        <input type="text" name="alamat" id="alamat" required>

        <label for="keterangan">Keterangan</label>
        <input type="text" name="keterangan" id="keterangan" required>

        <input type="submit" value="Tambah Data">
    </form>
</body>
</html>
