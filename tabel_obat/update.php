<?php
include("koneksi.php");

// Mengambil data berdasarkan id_obat dari URL
$id = $_GET['id_obat'];
$result = mysqli_query($koneksi, "SELECT * FROM tb_obat WHERE id_obat = '$id'") or die(mysqli_error($koneksi));

while ($row = mysqli_fetch_array($result)) {    
    $nama = $row["namaobat"];
    $kategori = $row["keterangan"]; 
    $harga = $row["hargajual"];
    $stok_obat = $row["stok_obat"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Obat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #c4e0e5); /* Gradient Background */
            color: #333;
            height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            position: relative;
            background: #ffffff; /* White */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            margin: auto; /* Center the form */
        }

        h1 {
            text-align: center;
            color: #00796b; /* Teal */
            margin-bottom: 30px;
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
    <div class="container">
        <h1>Update Obat</h1>
        <form action="" method="post">
            <label>Nama</label>
            <input type="text" name="nama" value="<?php echo $nama ?>">
            
            <label for="kategori">Keterangan</label>
            <input type="text" name="kategori" value="<?php echo $kategori ?>">
            
            <label for="stok_obat">Stok Obat</label>
            <input type="text" name="stok" value="<?php echo $stok_obat ?>">
            
            <label for="harga">Harga</label>
            <input type="text" name="harga" value="<?php echo $harga ?>">
            
            <input type="hidden" name="id" value="<?php echo $_GET['id_obat'] ?>">
            
            <input type="submit" name="update" class="edit" value="UPDATE">
        </form>

        <?php
        if (isset($_POST['update'])) {
            $nama = $_POST['nama'];
            $kategori = $_POST['kategori'];
            $stok = $_POST['stok'];
            $harga = $_POST['harga'];

            // Query untuk update data obat
            $queryUpdate = mysqli_query($koneksi, "UPDATE tb_obat SET namaobat= '$nama', keterangan= '$kategori', stok_obat='$stok', hargajual='$harga' WHERE id_obat=$id ");

            if ($queryUpdate) {
                echo "<h1>Berhasil</h1>";
                echo '<meta http-equiv="refresh" content="2; url=read.php" />';
            } else {
                echo mysqli_error($koneksi);
            }
        }
        ?>
    </div>
</body>
</html>
