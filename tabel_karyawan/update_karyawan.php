<?php
// Koneksi ke database
include "koneksi.php";

// Mendapatkan ID karyawan dari URL
$idkaryawan = $_GET['id'];

// Ambil data karyawan berdasarkan ID
$result = mysqli_query($koneksi, "SELECT * FROM tb_karyawan WHERE idkaryawan = $idkaryawan");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

// Update data ketika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namakaryawan = $_POST['namakaryawan'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];

    $query = "UPDATE tb_karyawan SET 
                namakaryawan = '$namakaryawan', 
                alamat = '$alamat', 
                telp = '$telp' 
              WHERE idkaryawan = $idkaryawan";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='read_karyawan.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #c4e0e5); /* Gradient Background */
            color: #333;
            height: 100vh;
            margin: 0;
            padding: 0;
            position: relative;
        }

        h1 {
            text-align: center;
            color: #00796b; /* Teal */
            margin-bottom: 30px;
        }

        form {
            background: #ffffff; /* White */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            width: 100%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #00796b; /* Teal */
        }

        input[type="text"] {
            width: calc(100% - 22px);
            padding: 12px;
            margin: 5px 0 20px 0;
            border: 2px solid #00796b; /* Teal */
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }

        input[type="text"]:focus {
            border-color: #004d40; /* Darker Teal */
            outline: none;
            box-shadow: 0 0 5px rgba(0, 77, 64, 0.5);
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #00796b, #004d40); /* Gradient Teal */
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #004d40, #003d34); /* Darker Gradient */
            transform: translateY(-2px);
        }

        input[type="submit"]:active {
            background: linear-gradient(135deg, #003d34, #002d2a); /* Even Darker Gradient */
            transform: translateY(1px);
        }
    </style>
</head>
<body>
    <h1>Update Data Karyawan</h1>
    <form action="" method="POST">
        <label for="namakaryawan">Nama Karyawan</label>
        <input type="text" name="namakaryawan" id="namakaryawan" value="<?= $data['namakaryawan']; ?>" required>

        <label for="alamat">Alamat</label>
        <input type="text" name="alamat" id="alamat" value="<?= $data['alamat']; ?>" required>

        <label for="telp">Telepon</label>
        <input type="text" name="telp" id="telp" value="<?= $data['telp']; ?>" required>

        <input type="submit" value="Update Data">
    </form>
</body>
</html>
