<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Apotek Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #c4e0e5); /* Gradient Background */
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar */
        nav {
            background: linear-gradient(135deg, #00796b, #004d40); /* Gradient Teal */
            padding: 15px;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: space-between; /* Space between links */
            align-items: center; /* Center items vertically */
        }

        nav ul li {
            margin: 0 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            padding: 10px 15px;
            transition: background 0.3s ease;
        }

        nav ul li a:hover {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
        }

        .container {
            max-width: 1000px; /* Larger container */
            margin: auto;
            padding: 50px; /* Increase padding */
            background: #ffffff; /* White */
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        /* Decorative Circles */
        .circle1, .circle2 {
            position: absolute;
            border-radius: 50%;
            background: rgba(0, 121, 107, 0.2); /* Teal circle */
            z-index: 0;
        }

        .circle1 {
            width: 150px;
            height: 150px;
            top: -70px;
            left: -70px;
        }

        .circle2 {
            width: 220px;
            height: 220px;
            bottom: -90px;
            right: -90px;
        }

        h1 {
            text-align: center;
            color: #00796b; /* Teal */
            font-size: 36px; /* Larger font */
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }

        .links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px; /* Increased gap */
            position: relative;
            z-index: 1;
        }

        .links a {
            display: inline-block;
            padding: 18px 30px; /* Larger padding */
            font-size: 18px; /* Larger font size */
            text-align: center;
            color: white;
            background: linear-gradient(135deg, #00796b, #004d40); /* Gradient Teal */
            border-radius: 8px;
            text-decoration: none;
            min-width: 220px; /* Increased minimum width */
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.2s ease;
        }

        .links a:hover {
            background: linear-gradient(135deg, #004d40, #003d34); /* Darker Gradient */
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .links a:active {
            background: linear-gradient(135deg, #003d34, #002d2a); /* Darker Gradient */
            transform: translateY(2px);
            box-shadow: none;
        }

        .divider {
            width: 80px; /* Wider divider */
            height: 4px; /* Taller divider */
            background: #00796b; /* Teal */
            margin: 0 auto 40px;
            border-radius: 4px;
        }

        /* Footer */
        footer {
            background: #004d40; /* Dark Teal */
            color: white;
            padding: 15px;
            text-align: center;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                margin: 30px 15px;
                padding: 30px; /* Adjust padding for smaller screens */
            }

            .links a {
                padding: 15px 20px;
                font-size: 16px;
                min-width: 180px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <ul>
            <li style="flex: 1; text-align: center;"><a href="#">Home</a></li> <!-- Centered Home -->
            <li><a href="../halaman_utama.php" class="we">Logout</a></li> <!-- Right-aligned Logout -->
        </ul>
    </nav>

    <div class="container">
        <!-- Decorative Circles -->
        <div class="circle1"></div>
        <div class="circle2"></div>

        <h1>Welcome to Apotek Management</h1>
        <div class="divider"></div>
        
        <div class="links">
            <a href="../tabel_pelanggan/read_pelanggan.php">Data Pelanggan</a>
            <a href="../tabel_obat/read.php">Data Obat</a>
            <a href="../tabel_karyawan/read_karyawan.php">Data Karyawan</a>
            <a href="../tabel_supplier/read_supplier.php">Data Supplier</a>
            <a href="hasil_transaksi.php">Hasil Transaksi</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2024 Apotek Management System. Created By Chien.
    </footer>
</body>
</html>
