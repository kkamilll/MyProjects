<html>
<head>
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Tablice w PHP</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Wbudowane Funkcje Tablicowe w PHP</div>

<div class="info-box">
    <h3>Praca z Tablicami (Arrays)</h3>
    <p>Ten plik edukacyjny powstał na bazie Twojego skryptu <code>array.php</code>. Zawarłem tu kompendium wiedzy o tablicach i funkcjach takich jak: <code>is_array</code>, <code>list</code>, <code>explode</code>, <code>join</code>, <code>count</code>, <code>in_array</code>, <code>array_fill</code> czy <code>array_merge</code>. Każda z nich jest pięknie sformatowana z pokazanym działaniem!</p>
</div>

<div class="code-block" style="margin-bottom:15px;">
$tab = array(1, 2, 3, 4, 5, 6, 7, 8);
$tablica = array('Ala', 'ma', '52');
</div>

<div class="result-box" style="display:block; line-height: 1.8;">
    <b>1. Sprawdzanie czy zmienna jest tablicą (is_array)</b><br>
    Czy $tab to tablica? <?php echo is_array(array(1,2,3)) ? '<span style="color:green">TAK</span>' : 'NIE'; ?><br>
    Czy zwykła zmienna $z=0 to tablica? <?php echo is_array(0) ? 'TAK' : '<span style="color:red">NIE</span>'; ?><br><br>

    <b>2. Przypisywanie elementów tablicy do zmiennych (list)</b><br>
    Kod: <code>list($imie, $tekst, $ilosc) = $tablica;</code><br>
    Wynik: <?php
        $tablica = array('Ala', 'ma', '52');
        list($imie, $tekst, $ilosc) = $tablica;
        echo "Pani <b>$imie</b> $tekst aż <b>$ilosc</b> koty";
    ?><br><br>

    <b>3. Rozbijanie tekstu na tablicę (explode)</b><br>
    Tekst: "Ala:ma:52:koty" <br>
    Kod: <code>explode(':', $tekst);</code><br>
    Wynik: <pre style="margin:5px 0; background:#eee; padding:5px; width:200px;"><?php print_r(explode(':', 'Ala:ma:52:koty')); ?></pre><br>

    <b>4. Łączenie tablicy w tekst (join / implode)</b><br>
    Kod: <code>join(" ", $tablica);</code><br>
    Wynik: <?php echo join(" ", $tablica); ?><br><br>

    <b>5. Liczenie elementów (count)</b><br>
    Kod: <code>count($tablica);</code><br>
    Wynik: <?php echo count($tablica); ?> elementy<br><br>

    <b>6. Szukanie w tablicy (in_array)</b><br>
    Kod: <code>in_array('52', $tablica);</code><br>
    Wynik: <?php echo in_array('52', $tablica) ? "Znaleziono wartość 52 w tablicy!" : "Brak elementu"; ?><br><br>

    <b>7. Wypełnianie tablicy identycznymi wartościami (array_fill)</b><br>
    Kod: <code>array_fill(4, 4, 'temat');</code> (zacznij od indeksu 4, dodaj 4 wartości 'temat')<br>
    Wynik: <pre style="margin:5px 0; background:#eee; padding:5px; width:250px;"><?php print_r(array_fill(4, 4, 'temat')); ?></pre><br>

    <b>8. Łączenie dwóch tablic (array_merge)</b><br>
    Tab1: ['imie'=>'ala', 'ilosc'=>52], Tab2: ['miasto'=>'kraków']<br>
    Wynik: <pre style="margin:5px 0; background:#eee; padding:5px; width:300px;"><?php 
        $t1 = array('imie'=>'ala', 'ilosc'=>52);
        $t2 = array('miasto'=>'kraków');
        print_r(array_merge($t1, $t2)); 
    ?></pre><br>

    <b>9. Ostatni element tablicy (end)</b><br>
    Tablica liczb 1-8. Kod: <code>end($tab);</code><br>
    Wynik: <?php 
        $tab = array(1,2,3,4,5,6,7,8);
        echo end($tab); 
    ?><br>
</div>

</div>
</body>
</html>
