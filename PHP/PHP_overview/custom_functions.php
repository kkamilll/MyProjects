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
        background-color: #F9F9F9;
        border: 1px solid #CCC;
        padding: 15px;
        margin-top: 20px;
        border-radius: 5px;
    }
</style>
<title>Własne Funkcje</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Tworzenie własnych funkcji w PHP</div>

<div class="info-box">
    <h3>Definiowanie własnych funkcji i wywoływanie ich</h3>
    <p>Ten skrypt udowadnia, jak można budować logikę w postaci własnych, wielokrotnie używalnych "klocków". Utworzone tu zostały dwie funkcje: <code>porownanie($a, $b)</code> (sprawdza większą liczbę) oraz <code>ciag($c)</code> (bawi się stylami HTML w podanym tekście).</p>
</div>

<h3>Jak zbudowano te funkcje? (Zarys):</h3>
<div class="code-block">
function porownanie($a, $b) {
    if ($a > $b) echo "Liczba \$a jest większa";
    else if ($b > $a) echo "Liczba \$b jest większa";
    else echo "Są równe";
}

function ciag($c) {
    echo "&lt;font color='red'&gt;\$c&lt;/font&gt;";
}

porownanie($_POST['a'], $_POST['b']); // Wywołanie
</div>

<h3>Przetestuj swoje funkcje:</h3>
<form action="custom_functions.php" method="post">
    Podaj liczbę (a):
    <input name="a" type="number" required><br><br>
    Podaj liczbę (b):
    <input name="b" type="number" required><br><br>
    Podaj dowolny tekst (c):
    <input name="c" type="text" required><br><br>
    <input value="Wykonaj własne funkcje" type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['a'], $_POST['b'], $_POST['c']) && is_string($_POST['c'])) {
    $a = (float)$_POST['a'];
    $b = (float)$_POST['b'];
    $c = htmlspecialchars($_POST['c']);

    echo "<div class='result-box'>";
    echo "<h3>Wyniki działania:</h3>";

    // 1. Definicja funkcji porównania
    function porownanie($a, $b) {
        if ($a > $b) {
            echo "Liczba <b>$a</b> jest większa od <b>$b</b>.<br>";
        } else if ($b > $a) {
            echo "Liczba <b>$b</b> jest większa od <b>$a</b>.<br>";
        } else {
            echo "Liczby <b>$a</b> i <b>$b</b> są równe.<br>";
        }
    }

    echo "<b>&raquo; Funkcja porownanie(\$a, \$b):</b><br>";
    porownanie($a, $b); // WYWOŁANIE
    echo "<br>";

    // 2. Definicja funkcji formatującej ciąg
    function ciag($c) {
        echo "<ul>";
        echo "<li>Tylko pochylenie: <i>$c</i></li>";
        echo "<li>Tylko kolor czerwony: <font color='red'>$c</font></li>";
        echo "<li>Tylko czcionka Arial: <font face='Arial'>$c</font></li>";
        echo "<li>Wszystko na raz (czerwony Arial pochylony): <font face='Arial' color='red'><i>$c</i></font></li>";
        echo "</ul>";
    }

    echo "<b>&raquo; Funkcja ciag(\$c):</b><br>";
    ciag($c); // WYWOŁANIE

    echo "</div>";
}
?>

</div>
</body>
</html>
