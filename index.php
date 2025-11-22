<?php

include 'navbar.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Kecerdasan Buatan</title>
    </head>
<body>
    <div class="container">
        <h1>UTS Kecerdasan Buatan - Implementasi</h1>
        
        <div class="identity">
            <p><strong>Nama:</strong> <?php echo $nama; ?></p>
            <p><strong>NIM:</strong> <?php echo $nim; ?></p>
        </div>

        <h2>UTS Kecerdasan Buatan Implementasi Algoritma AI</h2>

        <p style="text-align: center; font-size: 1.1em; margin-top: 30px;">
            Gunakan Navbar Di atas Untuk Ke Menu Lain
        </p>
    </div>

    <?php include 'footbar.php'; ?>
</body>
</html>