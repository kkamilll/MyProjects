<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<style>
    .info-box {
        background-color: #eef2f5;
        border-left: 5px solid #0056b3;
        padding: 15px;
        margin-bottom: 20px;
    }
    .result-box {
        background-color: #222;
        color: #0f0;
        padding: 20px;
        font-family: monospace;
        margin-top: 20px;
        border-radius: 5px;
        display: inline-block;
        min-width: 200px;
        line-height: 14px;
        text-align: center;
    }
</style>
<title>Piramida</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Piramida z pętli</div>

<div class="info-box">
    <h3>Generowanie piramidy na podstawie wysokości</h3>
    <p>Ten skrypt łączy formularz z działaniem pętli. Podaj wysokość (ilość pięter), a pętle wygenerują piramidę złożoną ze znaków "O".</p>
</div>

<h3>Jak to zrobiono w kodzie? (Główna część):</h3>
<div class="code-block">
$w = (int)$_POST['w'];
for ($i = 1; $i &lt;= $w; $i++) {
    for ($k = 1; $k &lt;= $w - $i; $k++) {
        echo "&amp;nbsp;&amp;nbsp;"; 
    }
    for ($j = 1; $j &lt;= 2 * $i - 1; $j++) {
        echo "O";
    }
    echo "&lt;br&gt;";
}
</div>

<h3>Podaj wysokość piramidy:</h3>
<form action="pyramid.php" method="post">
    Wysokość (liczba całkowita):
    <input name="w" type="number" min="1" max="50" required>
    <input value="Rysuj Piramidę" type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['w'])) {
    // Limit z formularza trzeba powtórzyć po stronie serwera
    $w = min(50, max(1, (int)$_POST['w']));
    
    echo "<div class='result-box'>";
    
    // Algorytm rysujący piramidę
    for ($i = 1; $i <= $w; $i++) {
        // Rysowanie spacji (przesunięcie w prawo, aby wyśrodkować)
        for ($k = 1; $k <= $w - $i; $k++) {
            echo "&nbsp;&nbsp;"; 
        }
        // Rysowanie znaków 'O'
        for ($j = 1; $j <= 2 * $i - 1; $j++) {
            echo "O";
        }
        echo "<br>";
    }
    
    echo "</div>";
}
?>

</div>
</body>
</html>
