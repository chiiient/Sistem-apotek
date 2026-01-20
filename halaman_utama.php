<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f0f2, #c4e0e5);
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* Navbar styles */
        .navbar {
            background-color: #00796b;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .navbar h1 {
            margin: 0;
            font-size: 1.8rem;
        }

        .navbar .links a {
            text-decoration: none;
            color: white;
            margin: 0 15px;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .navbar .links a:hover {
            color: #c4e0e5;
        }

        /* Main content styles */
        .container {
            max-width: 1000px;
            margin: 60px auto; /* Adjusted margin for space */
            text-align: center;
            padding: 40px;
            background-color: white; /* White background for readability */
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); /* Soft shadow for depth */
        }

        .container img {
          width: 500px;
          border: 3px solid #00796b;
          box-shadow: ;
        }

        .container h2 {
            font-size: 2rem;
            color: #00796b;
        }

        .container p {
            font-size: 1.2rem;
            line-height: 1.6;
            color: #555;
        }

        /* Process Flow styles (How it works section) */
        .process-flow {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            flex-wrap: wrap; /* Allows it to adjust for smaller screens */
        }

        .step {
            flex: 1 1 150px;
            text-align: center;
            margin: 20px;
        }

        .step img {
            width: 150px; /* Icon size */
            border-radius: 50%;
            border: 3px solid #00796b;
            padding: 10px;
        }

        .step h3 {
            font-size: 1.2rem;
            color: #00796b;
            margin-top: 10px;
        }

        .step p {
            font-size: 1rem;
            color: #555;
        }

        /* Footer styles */
        .footer {
            background-color: #00796b;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }

        .footer p {
            margin: 0;
            font-size: 1rem;
        }

        .footer a {
            color: #e8f0f2;
            text-decoration: none;
            font-size: 1rem;
        }

        .footer a:hover {
            color: #c4e0e5;
        }

        /* Decorative Element */
        .decorative {
            margin-top: 30px;
            padding: 15px;
            background-color: #c4e0e5;
            border-radius: 8px;
            display: inline-block;
            font-size: 1.2rem;
            color: #00796b;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <h1>Apotek Management System</h1>
        <div class="links">
            <a href="admin/login.php">Admin Login</a>
        </div>
    </div>

    <!-- Main content -->
    <div class="container">
        <img src="img/gambar1.jpg" alt="Apotek Logo" >
        <h2> Kesehatan Untuk Masyarakat  </h2>
        <p>Apotek berperan penting dalam memastikan masyarakat mendapatkan obat yang aman dan sesuai resep. Selain menjual obat,
            apotek juga memberikan edukasi tentang penggunaan obat yang benar, dosis yang tepat, serta potensi efek samping, 
            sehingga pasien dapat menjalani pengobatan dengan lebih aman dan efektif.</p>

        <!-- Process Flow Section (How it Works) -->
        <div class="process-flow">
            <div class="step">
                <img src="img/gambar2.jpg" alt="Step 1">
                <h3>Apotek Menyediakan Obat Aman</h3>
                <p>Apotek memastikan obat yang dijual aman dan sesuai dengan standar kesehatan.</p>
            </div>
            <div class="step">
                <img src="img/gambar6.jpeg" alt="Step 2">
                <h3>Konsultasi Kesehatan di Apotek</h3>
                <p>Apotek membantu masyarakat memahami penggunaan obat yang benar dan kondisi kesehatan mereka.</p>
            </div>
            <div class="step">
                <img src="img/gambar4.jpeg" alt="Step 3">
                <h3>Edukasi Penggunaan Obat</h3>
                <p>Apoteker memberikan informasi dosis dan cara penggunaan obat yang tepat untuk menghindari efek samping.</p>
            </div>
            <div class="step">
                <img src="img/gambar8.png" alt="Step 4">
                <h3>Akses Mudah ke Obat Berkualitas</h3>
                <p>Apotek memudahkan masyarakat mendapatkan obat yang dibutuhkan untuk menjaga kesehatan dengan baik.</p>
            </div>
        </div>

        <!-- Decorative text in the center -->
        <div class="decorative">Pelayanan Kesehatan Terpercaya</div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Apotek Management System &copy; 2024 | Create By Chien <a href="contact.php">Contact Us</a></p>
    </div>
</body>
</html>
