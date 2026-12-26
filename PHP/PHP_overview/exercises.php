<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Kolejne Ćwiczenia PHP</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Kolejne Ćwiczenia: Pół-piramidy i Funkcje</div>

<div class="info-box">
    <h3>Pół-piramidy z gwiazdek</h3>
    <p>Ten kod demonstruje rysowanie trójkątów prostokątnych z gwiazdek za pomocą zagnieżdżonych pętli for. Pierwsza pętla tworzy trójkąt rosnący, a druga malejący.</p>
</div>

<h3>Kod źródłowy:</h3>
<div class="code-block">
// Trójkąt rosnący
for ($i=0; $i&lt;=6; $i++) {
    for($w=0; $w&lt;$i; $w++) {
        echo '*';
    }
    echo "&lt;br&gt;";
}

// Trójkąt malejący
for ($i=5; $i&gt;0; $i--) {
    for($w=0; $w&lt;$i; $w++) {
        echo '*';
    }
    echo "&lt;br&gt;";
}
</div>

<div class="result-box" style="display:block;">
    <b>Wynik:</b><br><br>
    <?php
    for ($i=0; $i<=6; $i++) {
        for($w=0;$w<$i;$w++) { echo '*'; }
        echo '<br>';
    }
    echo '<br>';
    for ($i=5; $i>0; $i--) {
        for($w=0;$w<$i;$w++) { echo '*'; }
        echo '<br>';
    }
    ?>
</div>

<hr>

<div class="info-box">
    <h3>Własne funkcje: suma() oraz wypisz()</h3>
    <p>Tutaj stworzono dwie proste funkcje użytkownika. <code>suma($a, $b)</code> oblicza i wyświetla wynik dodawania, a <code>wypisz($znak, $dlugosc)</code> drukuje w pętli podany znak określoną ilość razy.</p>
</div>

<h3>Kod źródłowy:</h3>
<div class="code-block">
function suma($a, $b) {
    echo $a + $b;
}
suma(6, 3); // Wyświetli 9

function wypisz($znak, $dlugosc) {
    for($i=0; $i&lt;$dlugosc; $i++) {
        echo $znak;
    }
}
wypisz('%', 5);
wypisz('#', 10);
</div>

<div class="result-box" style="display:block;">
    <b>Wynik funkcji suma(6, 3):</b><br>
    <?php
    function suma($a, $b) {
        $wynik=$a+$b;
        echo $wynik;
    }
    suma(6,3);
    ?>
    <br><br>
    <b>Wynik funkcji wypisz:</b><br>
    <?php
    function wypisz($znak, $dlugosc) {
        for($i=0;$i<$dlugosc;$i++) print($znak);
    }
    wypisz('%',5);
    echo '<br>';
    wypisz('#',10);
    echo '<br><br>';
    for($o=0;$o<15;$o++) echo '*';
    ?>
</div>

</div>
</body>
</html>
