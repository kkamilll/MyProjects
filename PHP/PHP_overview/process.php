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
    .result-box h3 {
        margin-top: 0;
        color: #000066;
    }
</style>
<title>Wynik przetwarzania formularza</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Wynik przetwarzania formularza</div>

<div class="info-box">
    <h3>Odbieranie danych w PHP (Tablica $_POST)</h3>
    <p>Ten plik (<code>process.php</code>) nie ma swojego formularza. Został wywołany z pliku <code>form.php</code>. Serwer automatycznie zapisał wysłane dane do specjalnej zmiennej superglobalnej: tablicy <b>$_POST</b>.</p>
    <p>W poniższym kodzie skrypt pobiera z pamięci elementy <code>$_POST['a']</code>, <code>$_POST['b']</code> oraz <code>$_POST['c']</code>, upewnia się, że nie są puste za pomocą funkcji <code>isset()</code>, a następnie wykonuje na nich proste działania. Zobacz wynik poniżej!</p>
</div>

<h3>Jak odbiera się dane w kodzie? (Skrót):</h3>
<div class="code-block">
$a = (float)$_POST['a'];
$b = (float)$_POST['b'];
$c = $_POST['c'];

echo "Dodawanie (\$a + \$b): " . ($a + $b);
echo "Długość ciągu: " . mb_strlen($c);
echo "Wielkie litery: " . htmlspecialchars(mb_strtoupper($c));
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tekst jest zabezpieczany przez htmlspecialchars() dopiero przy wyświetlaniu
    $a = isset($_POST['a']) ? (float)$_POST['a'] : 0;
    $b = isset($_POST['b']) ? (float)$_POST['b'] : 0;
    $c = is_string($_POST['c'] ?? null) ? $_POST['c'] : '';

    echo "<div class='result-box'>";
    echo "<h3>Odebrane dane surowe:</h3>";
    echo "<ul>";
    echo "<li>Zmienna <b>\$a</b> (typ: liczba) = $a</li>";
    echo "<li>Zmienna <b>\$b</b> (typ: liczba) = $b</li>";
    echo "<li>Zmienna <b>\$c</b> (typ: tekst) = '" . htmlspecialchars($c) . "'</li>";
    echo "</ul>";
    
    echo "<h3>Co potrafi PHP z tymi liczbami? (Operacje matematyczne):</h3>";
    echo "<ul>";
    echo "<li>Dodawanie (\$a + \$b): " . ($a + $b) . "</li>";
    echo "<li>Odejmowanie (\$a - \$b): " . ($a - $b) . "</li>";
    echo "<li>Mnożenie (\$a * \$b): " . ($a * $b) . "</li>";
    if ($b != 0) {
        echo "<li>Dzielenie (\$a / \$b): " . ($a / $b) . "</li>";
    } else {
        echo "<li>Dzielenie (\$a / \$b): <b style='color:red;'>BŁĄD: Nie można dzielić przez zero! Pamiętaj o zabezpieczaniu skryptów.</b></li>";
    }
    echo "</ul>";

    echo "<h3>Co potrafi PHP z tym tekstem? (Operacje na ciągach znaków):</h3>";
    echo "<ul>";
    echo "<li>Liczenie długości (funkcja <code>mb_strlen()</code>): Twój wpis ma <b>" . mb_strlen($c) . "</b> znaków.</li>";
    echo "<li>Zmiana na wielkie litery (funkcja <code>mb_strtoupper()</code>): <b>" . htmlspecialchars(mb_strtoupper($c)) . "</b></li>";
    echo "</ul>";
    
    echo "</div>";
} else {
    echo "<p style='color: red;'>Formularz nie został wysłany. Wróć do formularza i wypełnij pola.</p>";
    echo "<br><a href='form.php'>&laquo; Przejdź do formularza</a>";
}
?>

</div>
</body>
</html>