<?php

$nama = "Wahid Sandy Pujo Dzulhayanto";
$nim = "32602300015";
?>

<style>
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    margin: 0; 
    background-color: #f0f4f7; 
    color: #333;

    display: flex;
    flex-direction: column;
    min-height: 100vh; 
}

.content-wrap {
    flex-grow: 1;
}

.navbar {
    background-color: #4CAF50; 
    padding: 10px 0;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); 
    display: flex;
    justify-content: center;
    position: sticky; 
    top: 0;
    z-index: 1000;
}

.navbar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex; 
}

.navbar-item a {
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    margin: 0 5px;
    border-radius: 6px; 
    transition: background-color 0.3s ease, transform 0.2s ease;
    font-weight: 600;
    display: block;
}

.navbar-item a:hover {
    background-color: #43A047;
    transform: translateY(-2px); 
}

.container {
    max-width: 900px;
    margin: 40px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2), 0 6px 6px rgba(0, 0, 0, 0.1); 
    border: 1px solid #ddd;
}

h1 {
    color: #4CAF50; 
    border-bottom: 2px solid #81C784;
    padding-bottom: 10px;
    text-align: center;
    font-size: 1.8em;
    margin-bottom: 20px;
}

h2 {
    color: #555;
    text-align: center;
}

.identity {
    background: #E8F5E9; 
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
    border-left: 5px solid #4CAF50;
    text-align: left;
}

.identity p {
    margin: 5px 0;
    font-size: 1.1em;
    color: #2E7D32;
}

.search-section { 
    display: flex; 
    justify-content: space-around; 
    gap: 20px; 
    margin-top: 20px; 
}
.search-result { 
    flex: 1; 
    border: 1px solid #ddd; 
    padding: 15px; 
    border-radius: 8px; 
    background: #f8f9fa;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
}
.success { color: #28a745; font-weight: bold; }
.error { color: #dc3545; font-weight: bold; }

.fuzzy-form { 
    max-width: 400px; 
    margin: 20px auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background: #fcfcfc;
}
.result-box {
    background: #E8F5E9; 
    padding: 15px; 
    border-radius: 8px; 
    margin-top: 20px; 
    border: 1px solid #4CAF50;
}

input[type="number"] { 
    width: 100%; 
    padding: 10px; 
    margin-top: 5px; 
    border: 1px solid #ccc; 
    border-radius: 5px; 
    box-sizing: border-box; 
    transition: border-color 0.3s;
}
input[type="number"]:focus {
    border-color: #4CAF50;
    outline: none;
}
button { 
    background-color: #4CAF50; 
    color: white; 
    padding: 12px 20px; 
    border: none; 
    border-radius: 5px; 
    cursor: pointer; 
    margin-top: 15px;
    transition: background-color 0.3s;
    width: 100%;
}
button:hover { background-color: #388E3C; }

.back-button { 
    display: inline-block; 
    margin-top: 30px; 
    padding: 10px 20px; 
    background: #6c757d; 
    color: white; 
    text-decoration: none; 
    border-radius: 5px;
    transition: background-color 0.3s;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
.back-button:hover { background-color: #5a6268; }
</style>

<div class="navbar">
    <ul class="navbar-menu">
        <li class="navbar-item"><a href="index.php">HOME</a></li>
        <li class="navbar-item"><a href="menu_1_blind_search.php">SOAL 1 (Blind Search)</a></li>
        <li class="navbar-item"><a href="menu_2_heuristic_search.php">SOAL 2 (A* Star)</a></li>
        <li class="navbar-item"><a href="menu_3_fuzzy.php">SOAL 3 (Fuzzy Tip)</a></li>
    </ul>
</div>