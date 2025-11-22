<?php

include 'navbar.php'; 
include '3_fuzzy_logic.php';

$foodInput = 7.0;
$serviceInput = 3.0;
$tipResult = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $foodInput = isset($_POST['food_quality']) ? (float)$_POST['food_quality'] : 7.0;
    $serviceInput = isset($_POST['service_quality']) ? (float)$_POST['service_quality'] : 3.0;
    
    $foodInput = max(0, min(10, $foodInput));
    $serviceInput = max(0, min(10, $serviceInput));

    $tipResult = calculate_tip($foodInput, $serviceInput);
} else {
    $tipResult = calculate_tip($foodInput, $serviceInput);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal 3: Fuzzy Logic Tip</title>
</head>
<body>
    <div class="container">
        <h1>Soal 3: Fuzzy Logic System (Perhitungan Tip)</h1>
        
        <div class="identity">
            <p><strong>Nama:</strong> <?php echo $nama; ?></p>
            <p><strong>NIM:</strong> <?php echo $nim; ?></p>
        </div>

        <h2>Input dan Hasil Perhitungan</h2>
        
        <div class="fuzzy-form">
            <form method="post" action="menu_3_fuzzy.php">
                <p>Masukkan nilai Kualitas Makanan dan Pelayanan (Skala 0-10).</p>
                
                <label for="food_quality">Kualitas Makanan (0-10):</label>
                <input type="number" step="0.1" name="food_quality" id="food_quality" 
                       value="<?php echo number_format($foodInput, 1); ?>" min="0" max="10" required>
                
                <label for="service_quality">Kualitas Pelayanan (0-10):</label>
                <input type="number" step="0.1" name="service_quality" id="service_quality" 
                       value="<?php echo number_format($serviceInput, 1); ?>" min="0" max="10" required>
                
                <button type="submit">Hitung Tip</button>
            </form>
        </div>

        <div class="result-box">
            <h3>Output Fuzzy Logic</h3>
            <p>Input: Food Quality = **<?php echo number_format($foodInput, 1); ?>**, Service Quality = **<?php echo number_format($serviceInput, 1); ?>**</p>
            <p>Persentase Tip yang Direkomendasikan: 
                <span class="success">**<?php echo number_format($tipResult, 2); ?>%**</span>
            </p>
        </div>
        
        <a href="index.php" class="back-button">Kembali ke Menu Utama</a>
    </div>
    <?php include 'footbar.php'; ?>
</body>
</html>