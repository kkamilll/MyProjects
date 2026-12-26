<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Losowanie do skutku</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Losowanie aż do wylosowania "6"</div>

<div class="info-box">
    <h3>Pętla WHILE (Losowanie do skutku)</h3>
    <p>Ten prosty skrypt losuje losowe liczby z zakresu od 0 do 100 tak długo, dopóki nie trafi na cyfrę <b>6</b>. Warunek <code>while($e != 6)</code> gwarantuje, że pętla kręci się tak długo, jak "e" jest różne od 6. Zmienna <code>$a</code> pełni rolę licznika prób. Za każdym odświeżeniem strony wynik będzie miał inną długość!</p>
</div>

<h3>Kod źródłowy:</h3>
<div class="code-block">
$a = 1; // Licznik prób (zaczynamy od 1)
$e = 0; // Wstępne ustawienie zmiennej, by uniknąć błędu braku definicji

while ($e != 6) {
    $e = rand(0, 100);
    echo "Za $a razem wylosowano $e &lt;br&gt;";
    $a++;
}
</div>

<div class="result-box" style="display:block;">
    <b>Wynik działania na żywo (odśwież stronę by zagrać jeszcze raz!):</b><br><br>
    <?php
    $a = 1;
    $e = 0;
    while($e != 6) {
        $e = rand(0, 100);
        if ($e == 6) {
            echo "Za <b>$a</b> razem wylosowano <b style='color:#0f0;'>$e</b>! (Koniec losowania)<br>";
        } else {
            echo "Za $a razem wylosowano $e <br>";
        }
        $a++;
    }
    ?>
</div>

</div>
</body>
</html>
