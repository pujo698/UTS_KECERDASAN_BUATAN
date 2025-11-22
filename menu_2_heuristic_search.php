<?php

include 'navbar.php'; 
include '2_heuristic_search.php';

$startNode = 'A';
$goalNode = 'H';
$aStarResult = HeuristicSearch($costs, $heuristics, $startNode, $goalNode);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal 2: Heuristic Search (A*)</title>
</head>
<body>
    <div class="container">
        <h1>Soal 2: Heuristic Search (A*)</h1>
        
        <div class="identity">
            <p><strong>Nama:</strong> <?php echo $nama; ?></p>
            <p><strong>NIM:</strong> <?php echo $nim; ?></p>
        </div>

        <h2>Hasil Pencarian Optimal dari <?php echo $startNode; ?> ke <?php echo $goalNode; ?></h2>

        <div class="result-box">
            <?php if ($aStarResult['path']): ?>
                <p class="success">Jalur Optimal Ditemukan (Biaya Terkecil):</p>
                <p>**<?php echo implode(" &rarr; ", $aStarResult['path']); ?>**</p>
                <p>Total Biaya (G(n)): **<?php echo $aStarResult['cost']; ?>**</p>
            <?php else: ?>
                <p class="error">Jalur tidak ditemukan.</p>
            <?php endif; ?>
        </div>
        
        <a href="index.php" class="back-button">Kembali ke Menu Utama</a>
    </div>
    <?php include 'footbar.php'; ?>
</body>
</html>