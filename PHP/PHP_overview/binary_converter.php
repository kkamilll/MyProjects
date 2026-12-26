<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Zamiana na system binarny</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Zamiana liczby dziesiętnej na binarną</div>

<div class="info-box">
    <h3>Konwersja Systemów Liczbowych (Modulo)</h3>
    <p>Skrypt demonstruje klasyczny algorytm przeliczania liczby dziesiętnej na system dwójkowy (binarny) za pomocą dzielenia z resztą (operacja modulo <code>%</code>). Reszty odczytane od końca tworzą wynik.</p>
</div>

<h3>Kod źródłowy algorytmu:</h3>
<div class="code-block">
$liczba = (int)$_POST['liczba'];
$reszty = array();

if ($liczba == 0) {
    echo "0";
} else {
    while($liczba > 0) {
        $reszta = $liczba % 2; // Pobranie reszty ZANIM podzielimy
        $reszty[] = $reszta;   // Zapis do tablicy
        $liczba = intdiv($liczba, 2); // Dzielenie całkowite
    }
    
    // Odwrócenie tablicy odczytanej od tyłu (tak jak w matematyce)
    $reszty = array_reverse($reszty);    
    foreach($reszty as $bit) {
        echo $bit;
    }
}
</div>

<h3>Przelicz liczbę na system binarny:</h3>
<form action="binary_converter.php" method="post">
    Podaj liczbę całkowitą (dziesiętną):
    <input name="liczba" type="number" min="0" required>
    <input value="Zamień na binarne" type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['liczba'])) {
    $liczba = max(0, (int)$_POST['liczba']);
    $pierw = $liczba;
    
    echo "<div class='result-box' style='display:block;'>";
    echo "Liczba dziesiętna: <b>$pierw</b><br><br>";
    echo "Liczba w systemie binarnym (wyliczona ręcznie z tablicy): <b style='color:#0f0; font-size:18px;'>";

    $reszty = array();
    
    if ($liczba == 0) {
        echo "0";
    } else {
        while($liczba > 0) {
            $reszta = $liczba % 2;
            $reszty[] = $reszta;
            $liczba = intdiv($liczba, 2);
        }
        $reszty = array_reverse($reszty);    
        foreach($reszty as $bit) {
            echo $bit;
        }
    }
    
    echo "</b><br><br>";
    echo "Dla pewności wynik wbudowanej funkcji PHP <code>decbin($pierw)</code>: <b>" . decbin($pierw) . "</b>";
    echo "</div>";
}
?>

</div>
</body>
</html>
