<?php

global $nama, $nim; 
if (!isset($nama)) $nama = "Wahid Sandy Pujo Dzulhayanto";
if (!isset($nim)) $nim = "32602300015";
?>

<style>
.content-wrap {
    flex-grow: 1;
}

.footbar {
    background-color: #388E3C; 
    color: white;
    padding: 20px 0;
    /* margin-top: 50px; */
    box-shadow: 0 -4px 8px rgba(0, 0, 0, 0.2); 
    text-align: center;
    border-top: 2px solid #4CAF50;
}

.footbar p {
    margin: 5px 0;
    font-size: 0.95em;
}

.footbar a {
    color: #C8E6C9; 
    text-decoration: none;
    transition: color 0.3s;
}

.footbar a:hover {
    color: white;
    text-decoration: underline;
}

.footbar-content {
    max-width: 900px;
    margin: auto;
    padding: 0 20px;
}
</style>

<div class="footbar">
    <div class="footbar-content">
        <p>UTS Kecerdasan Buatan - Implementasi Algoritma</p>
        <p>&copy; <?php echo date("Y"); ?> | Saya: <?php echo $nama; ?> (<?php echo $nim; ?>)</p>
        <p>
            <a href="index.php">Home</a> |
            <a href="menu_1_search.php">Blind Search</a> | 
            <a href="menu_2_astar.php">Heuristic Search</a> |
            <a href="menu_3_fuzzy.php">Fuzzy Tip</a> |
            <!-- <a href="#">Dokumentasi</a> -->
        </p>
    </div>
</div>