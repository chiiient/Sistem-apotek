    <?php
    session_start();
    include "koneksi.php";

    // Handle form submission for detail transaksi
    if (isset($_POST['submit_detail'])) {
        $id_obat = $_POST['id_obat'];
        $jumlah = $_POST['jumlah'];
        $hargasatuan = $_POST['hargasatuan'];
        $totalharga = $jumlah * $hargasatuan;

        // Simpan data detail transaksi di sesi untuk nanti digunakan di form transaksi
        $_SESSION['detail_transaksi'][] = [
            'id_obat' => $id_obat,
            'jumlah' => $jumlah,
            'hargasatuan' => $hargasatuan,
            'totalharga' => $totalharga,
        ];
        
        echo "<script>alert('Detail transaksi berhasil ditambahkan.');</script>";
    }

    // Handle form submission for transaksi
    if (isset($_POST['submit_transaksi'])) {
        $idpelanggan = $_POST['idpelanggan'];
        $idkaryawan = $_POST['idkaryawan'];
        $tgltransaksi = $_POST['tgltransaksi'];
        $kategoripelanggan = $_POST['kategoripelanggan'];
        $totalbayar = $_POST['totalbayar'];
        $bayar = $_POST['bayar']; 
        $kembali = $_POST['kembali'];

        $queryInsertTransaksi = mysqli_query($koneksi, "INSERT INTO tb_transaksi (idpelanggan, idkaryawan, tgltransaksi, kategoripelanggan, totalbayar, bayar, kembali)
                                                        VALUES ('$idpelanggan', '$idkaryawan', '$tgltransaksi', '$kategoripelanggan', '$totalbayar', '$bayar', '$kembali')");
        
        if ($queryInsertTransaksi) {
            $idtransaksi = mysqli_insert_id($koneksi); // Dapatkan ID transaksi yang baru dimasukkan

            // Masukkan data detail transaksi yang disimpan di sesi ke database
            foreach ($_SESSION['detail_transaksi'] as $detail) {
                $id_obat = $detail['id_obat'];
                $jumlah = $detail['jumlah'];
                $hargasatuan = $detail['hargasatuan'];
                $totalharga = $detail['totalharga'];

                $queryInsertDetail = mysqli_query($koneksi, "INSERT INTO tb_detail_transaksi (idtransaksi, id_obat, jumlah, hargasatuan, totalharga)
                VALUES ('$idtransaksi', '$id_obat', '$jumlah', '$hargasatuan', '$totalharga')");
                    if (!$queryInsertDetail) {
                    echo "<script>alert('Gagal menambahkan detail transaksi');</script>";
                    exit;
                }
            }

            // Kosongkan sesi setelah data dimasukkan
            unset($_SESSION['detail_transaksi']);

            // Redirect ke halaman hasil_transaksi.php
            echo "<script>
                    alert('Transaksi dan detail transaksi berhasil ditambahkan');
                    window.location.href = 'hasil_transaksi.php';
                </script>";
            exit;
        } else {
            echo "Error: " . mysqli_error($koneksi);
            exit;
        }
    }

    // Fetch available data for dropdowns
    $obat_result = mysqli_query($koneksi, "SELECT id_obat, namaobat FROM tb_obat");
    $pelanggan_result = mysqli_query($koneksi, "SELECT idpelanggan, namalengkap FROM tb_pelanggan");
    $karyawan_result = mysqli_query($koneksi, "SELECT idkaryawan, namakaryawan FROM tb_karyawan");
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Input Transaksi dan Detail Transaksi</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: linear-gradient(135deg, #e8f0f2, #c4e0e5);
                color: #333;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                padding: 0;
            }
            .container {
                background: #ffffff;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
                max-width: 600px;
                width: 100%;
                margin: 0 15px;
            }
            h1 {
                text-align: center;
                color: #00796b;
                margin-bottom: 30px;
            }
            form {
                margin-bottom: 30px;
            }
            label {
                display: block;
                margin-top: 15px;
                font-weight: bold;
                color: #00796b;
            }
            input[type="text"], input[type="date"], select {
                width: calc(100% - 22px);
                padding: 12px;
                margin: 5px 0 20px 0;
                border: 2px solid #00796b;
                border-radius: 8px;
                font-size: 16px;
                box-sizing: border-box;
            }
            input[type="submit"] {
                background: linear-gradient(135deg, #00796b, #004d40);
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
                transform: translateY(-2px);
            }
            input[type="submit"]:active {
                background: linear-gradient(135deg, #003d34, #002d2a);
                transform: translateY(1px);
            }
            table {
                width: 100%;
                margin-top: 20px;
                border-collapse: collapse;
            }
            th, td {
                padding: 12px;
                border: 1px solid #00796b;
                text-align: left;
            }
            th {
                background: #00796b;
                color: white;
            }
            td {
                background: #f9f9f9;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Input Detail Transaksi</h1>
            
            <!-- Form to input detail transaksi -->
            <form action="" method="post">
                <label for="id_obat">Nama Obat</label>
                <select name="id_obat" id="id_obat">
                    <?php while ($obat = mysqli_fetch_assoc($obat_result)) { ?>
                        <option value="<?php echo $obat['id_obat']; ?>"><?php echo $obat['namaobat']; ?></option>
                    <?php } ?>
                </select>

                <label for="jumlah">Jumlah</label>
                <input type="text" name="jumlah" id="jumlah" required>

                <label for="hargasatuan">Harga Satuan</label>
                <input type="text" name="hargasatuan" id="hargasatuan" required>

                <input type="submit" name="submit_detail" value="Tambah Detail">
            </form>

            <!-- Display details that have been input -->
            <?php if (!empty($_SESSION['detail_transaksi'])) { ?>
                <h2>Detail Transaksi yang Sudah Diinput</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['detail_transaksi'] as $detail) { 
                            // Fetch nama obat untuk setiap detail
                            $obat_name_query = mysqli_query($koneksi, "SELECT namaobat FROM tb_obat WHERE id_obat = '".$detail['id_obat']."'");
                            $obat_name = mysqli_fetch_assoc($obat_name_query)['namaobat'];
                        ?>
                            <tr>
                                <td><?php echo $obat_name; ?></td>
                                <td><?php echo $detail['jumlah']; ?></td>
                                <td><?php echo number_format($detail['hargasatuan']); ?></td>
                                <td><?php echo number_format($detail['totalharga']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>

            <!-- Form to input transaksi -->
            <?php if (!empty($_SESSION['detail_transaksi'])) { ?>
                <h1>Input Transaksi</h1>
                <form action="" method="post">
                    <label for="idpelanggan">Pilih Pelanggan</label>
                    <select name="idpelanggan" id="idpelanggan">
                        <?php while ($pelanggan = mysqli_fetch_assoc($pelanggan_result)) { ?>
                            <option value="<?php echo $pelanggan['idpelanggan']; ?>"><?php echo $pelanggan['namalengkap']; ?></option>
                        <?php } ?>
                    </select>

                    <label for="idkaryawan">Pilih Karyawan</label>
                    <select name="idkaryawan" id="idkaryawan">
                        <?php while ($karyawan = mysqli_fetch_assoc($karyawan_result)) { ?>
                            <option value="<?php echo $karyawan['idkaryawan']; ?>"><?php echo $karyawan['namakaryawan']; ?></option>
                        <?php } ?>
                    </select>

                    <label for="tgltransaksi">Tanggal Transaksi</label>
                    <input type="date" name="tgltransaksi" id="tgltransaksi">

                    <label for="kategoripelanggan">Kategori Pelanggan</label>
                    <input type="text" name="kategoripelanggan" id="kategoripelanggan">

                    <label for="totalbayar">Total Bayar</label>
                    <input type="text" name="totalbayar" id="totalbayar">

                    <label for="kembali">Kembali</label>
                    <input type="text" name="kembali" id="kembali">

                    <input type="submit" name="submit_transaksi" value="Simpan Transaksi">
                </form>
            <?php } ?>
        </div>
    </body>
    </html>
    