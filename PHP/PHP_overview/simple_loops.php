<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Proste Pętle</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Proste Pętle: Odliczanie i Losowanie</div>

<div class="info-box">
    <h3>Odliczanie w dół (krok co 2)</h3>
    <p>Ten kod demonstruje użycie pętli <code>for</code> do odliczania w dół. Warunek początkowy to 100, końcowy to 50, a krok to <code>$i -= 2</code> (co oznacza zmniejszanie o 2 w każdej iteracji).</p>
</div>

<h3>Kod źródłowy:</h3>
<div class="code-block">
for ($i=100; $i&gt;=50; $i-=2) {
    echo "$i &lt;br&gt;";
}
</div>

<div class="result-box" style="display:block;">
    <b>Wynik działania:</b><br><br>
    <?php
    for ($i=100; $i>=50; $i-=2) {
        echo "$i ";
    }
    ?>
</div>

<hr>

<div class="info-box">
    <h3>Losowanie w pętli FOR</h3>
    <p>Ten skrypt wywołuje wbudowaną funkcję <code>rand(1,30)</code> dokładnie 6 razy za pomocą krótkiej pętli <code>for</code>. Za każdym odświeżeniem strony wylosowane zostaną nowe liczby.</p>
</div>

<h3>Kod źródłowy:</h3>
<div class="code-block">
for ($i = 0; $i &lt; 6; $i++) {
    $los = rand(1, 30);
    echo "$los &lt;br&gt;";
}
</div>

<div class="result-box" style="display:block;">
    <b>6 wylosowanych liczb:</b><br><br>
    <b style="color:#0f0; font-size: 18px;">
    <?php
    for ($i = 0; $i < 6; $i++) {
        $los = rand(1, 30);
        echo "$los &nbsp;&nbsp;&nbsp;";
    }
    ?>
    </b>
</div>

</div>
</body>
</html>
