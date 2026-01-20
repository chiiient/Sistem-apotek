<?php
// Koneksi ke database
include "koneksi.php";


// Proses penambahan data pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namalengkap = $_POST['namalengkap'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];
    $usia = $_POST['usia'];

    function generateRandomString($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    $target_dir = "../img/";
    $nama_file = basename($_FILES["resep"]["name"]);
    $target_file = $target_dir . $nama_file;
    $tipe_file = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $image_size = $_FILES["resep"]["size"];
    $randomName = generateRandomString(10);
    $newName = $randomName . "." . $tipe_file;

    if ($nama_file != '') {
        $max_file_size = 2000000; // batas ukuran file dalam byte (50 KB)
    
        if ($image_size > $max_file_size) {
    ?>
            <div class="alert alert-danger mt-3" role="alert">
                Foto tidak boleh lebih dari 2MB
            </div>
            <?php
            die();
        } else {
            if ($tipe_file != 'jpg' && $tipe_file != 'png' && $tipe_file != 'gif' && $tipe_file != 'jpeg') {
            ?>
                <div class="alert alert-danger mt-3" role="alert">
                    Tipe file tidak diperbolehkan
                </div>
    <?php
            } else {
                move_uploaded_file($_FILES["resep"]["tmp_name"], $target_dir . $newName);
            }
        }
    }

    $query = "INSERT INTO tb_pelanggan (namalengkap, alamat, telp, usia, buktifotoresep) 
              VALUES ('$namalengkap', '$alamat', '$telp', '$usia', '$newName')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='read_pelanggan.php';</script>";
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
    <title>Tambah Data Pelanggan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #c4e0e5);
            /* Gradient Background */
            color: #333;
            height: 100vh;
            margin: 0;
            padding: 0;
            position: relative;
        }

        h1 {
            text-align: center;
            color: #00796b;
            /* Teal */
            margin-bottom: 30px;
        }

        form {
            background: #ffffff;
            /* White */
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
            color: #00796b;
            /* Teal */
        }

        input[type="text"],
        input[type="number"] {
            width: calc(100% - 22px);
            padding: 12px;
            margin: 5px 0 20px 0;
            border: 2px solid #00796b;
            /* Teal */
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #004d40;
            /* Darker Teal */
            outline: none;
            box-shadow: 0 0 5px rgba(0, 77, 64, 0.5);
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #00796b, #004d40);
            /* Gradient Teal */
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #004d40, #003d34);
            /* Darker Gradient */
            transform: translateY(-2px);
        }

        input[type="submit"]:active {
            background: linear-gradient(135deg, #003d34, #002d2a);
            /* Even Darker Gradient */
            transform: translateY(1px);
        }
    </style>
</head>

<body>
    <h1>Tambah Data Pelanggan</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="namalengkap">Nama Lengkap</label>
        <input type="text" name="namalengkap" id="namalengkap" required>

        <label for="alamat">Alamat</label>
        <input type="text" name="alamat" id="alamat" required>

        <label for="telp">Telepon</label>
        <input type="text" name="telp" id="telp" required>

        <label for="usia">Usia</label>
        <input type="number" name="usia" id="usia" required>

        <label for="buktifotoresep">Bukti Foto Resep</label>
        <input type="file" name="resep" id="buktifotoresep" placeholder="Nama file (e.g., resep-1.png)"
            required>

        <input type="submit" value="Tambah Data">
    </form>
</body>

</html>