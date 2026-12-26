<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Gra: Zgadnij liczbę</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Gra: Zgadnij liczbę</div>

<div class="info-box">
    <h3>Użycie funkcji rand() i instrukcji warunkowych (if/else)</h3>
    <p>Ten skrypt losuje liczbę z przedziału od 1 do 4 przy użyciu wbudowanej funkcji <code>rand(1,4)</code> i sprawdza, czy wpisana przez Ciebie wartość jest z nią zgodna.</p>
</div>

<h3>Kod źródłowy (główna część algorytmu):</h3>
<div class="code-block">
$haslo = $_POST['haslo'];
$liczba = rand(1, 4); // Losowanie liczby

if ($haslo &gt;= 1 &amp;&amp; $haslo &lt;= 4) { 
    if ($liczba == $haslo) {  
        echo "TAK TO TA LICZBA";
    } else {
        echo "PRZEGRANA";
    }
} else {
    echo "Liczba nie należy do przedziału"; 
}
</div>

<h3>Zgadnij liczbę (1-4):</h3>
<form action="guess_game.php" method="post">
    Twój traf: 
    <input name="haslo" type="number" min="1" max="4" required>
    <input value="Spróbuj zgadnąć!" type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['haslo'])) {
    $haslo = (int)$_POST['haslo'];
    $liczba = rand(1, 4);
    
    echo "<div class='result-box' style='display:block; text-align:center;'>";
    
    if ($haslo >= 1 && $haslo <= 4) { 
        if ($liczba == $haslo) {  
            echo "<h2 style='color:#0aa900; margin:0;'>TAK TO TA LICZBA! GRATULACJE!</h2>";
            echo "<p style='color:#000;'><b>Udało Ci się!</b> Wylosowana liczba to <b>$liczba</b> i Ty też wpisałeś <b>$haslo</b>.</p>";
        } else {
            echo "<h2 style='color:#f33; margin:0;'>PRZEGRANA!</h2>";
            echo "<p style='color:#000;'>Wylosowana liczba to: <b>$liczba</b>. Ty obstawiłeś: $haslo.</p>";
        }
    } else {
        echo "Liczba nie należy do przedziału."; 
    } 
    
    echo "</div>";
}
?>

</div>
</body>
</html>
