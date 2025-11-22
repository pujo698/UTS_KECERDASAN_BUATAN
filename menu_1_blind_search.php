<?php

include 'navbar.php'; 
include '1_blind_search.php'; 

$startNode = 'A';
$goalNode = 'H';
$bfsResult = BreadthFirstSearch($graph, $startNode, $goalNode);
$dfsResult = DepthFirstSearch($graph, $startNode, $goalNode);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal 1: Blind Search</title>
</head>
<body>
    <div class="container">
        <h1>Soal 1: Blind Search (BFS & DFS)</h1>
        
        <div class="identity">
            <p><strong>Nama:</strong> <?php echo $nama; ?></p>
            <p><strong>NIM:</strong> <?php echo $nim; ?></p>
        </div>

        <h2>Hasil Pencarian dari <?php echo $startNode; ?> ke <?php echo $goalNode; ?></h2>

        <div class="search-section">
            <div class="search-result">
                <h4>Breadth-First Search (BFS)</h4>
                <?php if ($bfsResult): ?>
                    <p class="success">Jalur Ditemukan:</p>
                    <p>"<?php echo implode(" &rarr; ", $bfsResult); ?>"</p>
                <?php else: ?>
                    <p class="error">Jalur tidak ditemukan.</p>
                <?php endif; ?>
            </div>

            <div class="search-result">
                <h4>Depth-First Search (DFS)</h4>
                <?php if ($dfsResult): ?>
                    <p class="success">Jalur Ditemukan:</p>
                    <p>"<?php echo implode(" &rarr; ", $dfsResult); ?>"</p>
                <?php else: ?>
                    <p class="error">Jalur tidak ditemukan.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <a href="index.php" class="back-button">Kembali ke Menu Utama</a>
    </div>
    <?php include 'footbar.php'; ?>
</body>
</html>