<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Management</title>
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
    <h1>Apotek Management</h1>
    <form action="proses_tambah.php" method="POST">
        <datalist id="id_supplier">
            <?php
            include "koneksi.php";
            $list = mysqli_query($koneksi, "SELECT perusahaan FROM tb_supplier");
            while ($data = mysqli_fetch_assoc($list)) {
            ?>
                <option value="<?= $data['perusahaan'] ?>"></option>
            <?php
            }
            ?>
        </datalist>
        <label for="id_supplier">Nama Supplier</label>
        <input type="text" name="id_supplier" id="id_supplier" list="id_supplier">
        
        <label for="nama_obat">Nama Obat</label>
        <input type="text" name="nama_obat" id="nama_obat">
        
        <label for="katagori_obat">Kategori Obat</label>
        <input type="text" name="katagori_obat" id="katagori_obat">
        
        <label for="harga_jual">Harga Jual</label>
        <input type="text" name="harga_jual" id="harga_jual">
        
        <label for="harga_beli">Harga Beli</label>
        <input type="text" name="harga_beli" id="harga_beli">
        
        <label for="stok_obat">Stok</label>
        <input type="text" name="stok_obat" id="stok_obat">
        
        <label for="keterangan">Keterangan</label>
        <input type="text" name="keterangan" id="keterangan">
        
        <input type="submit" value="Kirim">
    </form>
</body>
</html>
