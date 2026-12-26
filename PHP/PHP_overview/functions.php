<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<style>
    .tutorial-section {
        background-color: #F9F9F9;
        border: 1px solid #CCC;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
    }
    .tutorial-section h3 {
        margin-top: 0;
        color: #000066;
    }
    .code-block {
        background-color: #333;
        color: #FFF;
        padding: 10px;
        font-family: monospace;
        border-radius: 3px;
        margin-bottom: 10px;
    }
    .result-block {
        background-color: #E8F4F8;
        border-left: 4px solid #000066;
        padding: 10px;
    }
</style>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>
<div id="tyt">Tutorial - Różne Funkcje PHP</div>
<p>Poniżej znajdziesz przykłady użycia różnych przydatnych funkcji w języku PHP wraz z ich wynikiem działania.</p>

<div class="tutorial-section">
    <h3>1. Funkcje daty i czasu (getdate, date, time)</h3>
    <div class="code-block">
$dzisiaj = getdate(time());<br>
print_r($dzisiaj);<br><br>
$rok = date("Y-m-d");<br>
$miesiac = date("F");<br>
$czas = date("G:i");<br>
echo $miesiac . " | " . $rok . " | " . $czas;<br><br>
echo "Aktualny timestamp (time): " . time();
    </div>
    <div class="result-block">
        <b>Wynik:</b><br>
        <?php 
            $dzisiaj=getdate(time());
            print_r($dzisiaj);
            echo "<br><br>";
            $rok=date("Y-m-d");
            $miesiac=date("F");
            $czas=date("G:i");
            echo $miesiac . " | " . $rok . " | " . $czas;
            echo "<br><br>Aktualny timestamp (time): " . time();
        ?>
    </div>
</div>

<div class="tutorial-section">
    <h3>2. Sprawdzanie zmiennych (isset, unset)</h3>
    <div class="code-block">
$w = 5;<br>
echo "Czy \$w istnieje? " . (isset($w) ? "Tak" : "Nie");<br>
echo "Czy \$g istnieje? " . (isset($g) ? "Tak" : "Nie");<br>
unset($w);<br>
echo "Czy \$w istnieje po unset()? " . (isset($w) ? "Tak" : "Nie");
    </div>
    <div class="result-block">
        <b>Wynik:</b><br>
        <?php 
            $w=5;
            echo "Czy \$w istnieje? " . (isset($w) ? "Tak" : "Nie") . "<br>";
            echo "Czy \$g istnieje? " . (isset($g) ? "Tak" : "Nie") . "<br>";
            unset($w);
            echo "Czy \$w istnieje po unset()? " . (isset($w) ? "Tak" : "Nie");
        ?>
    </div>
</div>

<div class="tutorial-section">
    <h3>3. Formatowanie tekstu (nl2br, wordwrap, trim)</h3>
    <div class="code-block">
$a = "Moj pierwszy\ntekst";<br>
echo nl2br($a);<br><br>
$str = "Anexample of a long word is: Supercalifragulistic";<br>
echo wordwrap($str, 12, "&lt;br&gt;\n");<br><br>
$str2 = " Hello World! ";<br>
echo "Bez trim: '" . $str2 . "' &lt;br&gt;";<br>
echo "Z trim: '" . trim($str2) . "'";
    </div>
    <div class="result-block">
        <b>Wynik:</b><br>
        <?php 
            $a="Moj pierwszy\ntekst";
            echo nl2br($a) . "<br><br>";
            $str = "Anexample of a long word is: Supercalifragulistic";
            echo wordwrap($str,12,"<br>\n") . "<br><br>";
            $str2 = " Hello World! ";
            echo "Bez trim: '" . $str2 . "'<br>";
            echo "Z trim: '" . trim($str2) . "'";
        ?>
    </div>
</div>

<div class="tutorial-section">
    <h3>4. Wielkość liter (ucfirst, strtoupper, strtolower, ucwords)</h3>
    <div class="code-block">
echo ucfirst("moj ciag tekstowy"); // Pierwsza litera duża<br>
echo strtoupper("Moj Ciag tekstowy"); // Wszystko duże<br>
echo strtolower("Moj Ciag TEKSTOWY"); // Wszystko małe<br>
echo ucwords("kamilek jest Super"); // Każde słowo wielką literą
    </div>
    <div class="result-block">
        <b>Wynik:</b><br>
        <?php 
            echo ucfirst("moj ciag tekstowy") . "<br>";
            echo strtoupper("Moj Ciag tekstowy") . "<br>";
            echo strtolower("Moj Ciag TEKSTOWY") . "<br>";
            echo ucwords("kamilek jest Super") . "<br>";
        ?>
    </div>
</div>

<div class="tutorial-section">
    <h3>5. Cięcie i szukanie w ciągach (strlen, substr, strstr, strpos, strrpos)</h3>
    <div class="code-block">
$a = "moj ciag tekstowy";<br>
echo "Długość: " . strlen($a);<br>
echo "substr(4, 5): '" . substr($a, 4, 5) . "'<br>
echo "strstr(t): " . strstr($a, "t");<br>
echo "strpos(j): " . strpos($a, "j"); // Pierwsze wystąpienie<br>
echo "strrpos(o): " . strRpos($a, "o"); // Ostatnie wystąpienie
    </div>
    <div class="result-block">
        <b>Wynik:</b><br>
        <?php 
            $a="moj ciag tekstowy";
            echo "Długość: " . strlen($a) . "<br>";
            echo "substr(4, 5): '" . substr($a, 4, 5) . "'<br>";
            echo "strstr(t): " . strstr($a, "t") . "<br>";
            echo "strpos(j): " . strpos($a, "j") . "<br>";
            echo "strrpos(o): " . strRpos($a, "o") . "<br>";
        ?>
    </div>
</div>

<div class="tutorial-section">
    <h3>6. Zamiana, Dzielenie i Szyfrowanie (str_replace, explode, crypt)</h3>
    <div class="code-block">
echo str_replace("Ala", "Tomek", "Ala ma kota");<br><br>
$haslo = crypt('MojeHaslo', 'sa'); // Szyfrowanie<br><br>
$imiona = "janek:kasia:basia:stasio";<br>
$tablica = explode(":", $imiona);<br>
print_r($tablica);
    </div>
    <div class="result-block">
        <b>Wynik:</b><br>
        <?php 
            echo str_replace("Ala", "Tomek", "Ala ma kota") . "<br><br>";
            $haslo = crypt('MojeHaslo', 'sa');
            echo "Zaszyfrowane hasło: " . $haslo . "<br><br>";
            $imiona="janek:kasia:basia:stasio";
            $tablica=explode(":", $imiona);
            print_r($tablica);
        ?>
    </div>
</div>

<div class="tutorial-section">
    <h3>7. Odległość Levenshteina oraz Pętle (foreach)</h3>
    <div class="code-block">
echo "levenshtein('lot', 'kit'): " . levenshtein('lot', 'kit');<br><br>
$people = array('Jan', 'Piotr', 'Adrian', 'Marek', 'Adam');<br>
foreach ($people as $person) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;echo $person . ', ';<br>
}
    </div>
    <div class="result-block">
        <b>Wynik:</b><br>
        <?php 
            echo "levenshtein('lot', 'kit'): " . levenshtein("lot", "kit") . "<br><br>";
            $people = array('Jan', 'Piotr', 'Adrian', 'Marek', 'Adam');
            echo "Osoby: ";
            foreach ($people as $person) {
                echo $person . ', ';
            }
        ?>
    </div>
</div>

</div>
</body>
</html>