<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Rysowanie Prostokąta</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Zagnieżdżone Pętle: Rysowanie Prostokąta</div>

<div class="info-box">
    <h3>Generowanie figury na podstawie 3 parametrów</h3>
    <p>Ten skrypt korzysta z podwójnej pętli <code>for</code>. Pobiera z formularza wysokość, szerokość oraz znak, którym figura ma zostać "namalowana", a następnie renderuje ją na ekranie.</p>
</div>

<h3>Kod źródłowy algorytmu:</h3>
<div class="code-block">
$w = $_POST['w'];       // Wysokość
$s = $_POST['s'];       // Szerokość
$znak = $_POST['znak']; // Znak

for ($i = 0; $i &lt; $w; $i++) {
    for ($j = 0; $j &lt; $s; $j++) {
        echo $znak;
    }
    echo "&lt;br&gt;";
}
</div>

<h3>Skonfiguruj prostokąt:</h3>
<form action="rectangle.php" method="post">
    Podaj wysokość (ilość wierszy):
    <input name="w" type="number" min="1" max="50" required><br><br>
    Podaj szerokość (ilość kolumn):
    <input name="s" type="number" min="1" max="100" required><br><br>
    Wybierz znak (np. *, #, @):
    <input name="znak" type="text" maxlength="3" required><br><br>
    <input value="Rysuj" type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['w'], $_POST['s'], $_POST['znak']) && is_string($_POST['znak'])) {
    // Limity z formularza trzeba powtórzyć po stronie serwera
    $w = min(50, max(1, (int)$_POST['w']));
    $s = min(100, max(1, (int)$_POST['s']));
    $znak = htmlspecialchars(mb_substr($_POST['znak'], 0, 3));
    
    echo "<div class='result-box' style='display:block; letter-spacing: 5px;'>";
    
    for ($i = 0; $i < $w; $i++) {
        for ($j = 0; $j < $s; $j++) {
            echo $znak;
        }
        echo "<br>";
    }
    
    echo "</div>";
}
?>

</div>
</body>
</html>
