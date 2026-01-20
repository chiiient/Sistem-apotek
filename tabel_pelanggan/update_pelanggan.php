<?php
// Koneksi ke database
include "koneksi.php";

// Cek apakah ID pelanggan diberikan
if (isset($_GET['id'])) {
    $idpelanggan = $_GET['id'];
    // Mengambil data pelanggan berdasarkan ID
    $query = "SELECT * FROM tb_pelanggan WHERE idpelanggan = $idpelanggan";
    $result = mysqli_query($koneksi, $query);
    $pelanggan = mysqli_fetch_assoc($result);

    // Proses pembaruan data
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $namalengkap = $_POST['namalengkap'];
        $alamat = $_POST['alamat'];
        $telp = $_POST['telp'];
        $usia = $_POST['usia'];
        $buktifotoresep = $_POST['buktifotoresep'];

        $updateQuery = "UPDATE tb_pelanggan SET 
                            namalengkap='$namalengkap', 
                            alamat='$alamat', 
                            telp='$telp', 
                            usia='$usia', 
                            buktifotoresep='$buktifotoresep' 
                        WHERE idpelanggan = $idpelanggan";

        if (mysqli_query($koneksi, $updateQuery)) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location='read_pelanggan.php';</script>";
        } else {
            echo "Gagal memperbarui data: " . mysqli_error($koneksi);
        }
    }
} else {
    echo "ID pelanggan tidak diberikan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Pelanggan</title>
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

        input[type="text"], input[type="number"] {
            width: calc(100% - 22px);
            padding: 12px;
            margin: 5px 0 20px 0;
            border: 2px solid #00796b; /* Teal */
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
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
    <h1>Update Data Pelanggan</h1>
    <form action="" method="POST">
        <label for="namalengkap">Nama Lengkap</label>
        <input type="text" name="namalengkap" id="namalengkap" value="<?= $pelanggan['namalengkap']; ?>" required>

        <label for="alamat">Alamat</label>
        <input type="text" name="alamat" id="alamat" value="<?= $pelanggan['alamat']; ?>" required>

        <label for="telp">Telepon</label>
        <input type="number" name="telp" id="telp" value="<?= $pelanggan['telp']; ?>" required>

        <label for="usia">Usia</label>
        <input type="number" name="usia" id="usia" value="<?= $pelanggan['usia']; ?>" required>

        <label for="buktifotoresep">Bukti Foto Resep (URL)</label>
        <input type="text" name="buktifotoresep" id="buktifotoresep" value="<?= $pelanggan['buktifotoresep']; ?>">

        <input type="submit" value="Perbarui Data">
    </form>
</body>
</html>
