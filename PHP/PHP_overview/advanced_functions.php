<html>
<head>
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Zaawansowane Funkcje</title>
<style>
    .func-section { border-bottom: 2px dashed #ccc; padding-bottom: 20px; margin-bottom: 20px; }
</style>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Zadania z tworzenia funkcji PHP</div>

<div class="info-box">
    <h3>Wykorzystanie własnych funkcji do rozwiązywania problemów</h3>
    <p>Ten plik łączy w sobie serię zadań (zdefiniowanych pierwotnie w plikach <code>jeden.php</code>, <code>dwa.php</code>, <code>trzy.php</code>, <code>piec.php</code> oraz instrukcji <code>www.txt</code>). Poniżej widzisz definicje tych funkcji oraz ich wyniki na żywo.</p>
</div>

<?php
// ZADANIE 1
function jeslitrzebazamien(&$liczba1, &$liczba2) { 
    if($liczba1 > $liczba2) {
        $liczba3 = $liczba1;
        $liczba1 = $liczba2;
        $liczba2 = $liczba3;
    }
}

// ZADANIE 2
function suma($od, $do) {  
    jeslitrzebazamien($od, $do);
    $suma = 0;
    for($i = $od; $i <= $do; $i++) {
        $suma += $i;
    }
    return $suma;
}

// ZADANIE 3
function listaliczb($od, $do, $ilosc) {
    jeslitrzebazamien($od, $do);
    if($ilosc <= 0) {
        return "Ilość elementów w tablicy musi być większa od 0";
    } else {
        $wynik = "";
        for($i = 0; $i < $ilosc; $i++) {
            $wynik .= rand($od, $do) . " ";
        }
        return $wynik;
    }
}

// ZADANIE 5
function podzieltekst($wyrazenie) {
    $exp = explode(",", $wyrazenie);
    $prze = substr_count($wyrazenie, ","); 
    
    $wynik = "";
    $wynik .= strtoupper($exp[0]) . "<br>";
    for($i = 1; $i < $prze; $i++){
        $znaki = mb_strlen(trim($exp[$i]));
        if($znaki > 3) {
            $wynik .= "<b>" . strtolower($exp[$i]) . "</b><br>";
        } else {
            $wynik .= $exp[$i] . "<br>";
        }
    }
    $wynik .= strtoupper($exp[$prze]) . "<br>";
    return $wynik;
}
?>

<div class="func-section">
    <h3>1. &amp; 2. Zamiana zmiennych (referencje) i Suma Przedziału</h3>
    <p>Funkcja <code>suma($od, $do)</code> oblicza sumę liczb, sprawdzając najpierw, czy `$od` nie jest większe od `$do`. Jeśli tak, używa funkcji <code>jeslitrzebazamien(&amp;$liczba1, &amp;$liczba2)</code> (z referencjami), by je zamienić.</p>
    <div class="result-box" style="display:block;">
        <b>Suma z zakresu (15, 2):</b> <?php echo suma(15, 2); ?>
    </div>
</div>

<div class="func-section">
    <h3>3. Lista Liczb Losowych</h3>
    <p>Funkcja <code>listaliczb($od, $do, $ilosc)</code> generuje podaną ilość losowych liczb z przedziału.</p>
    <div class="result-box" style="display:block;">
        <b>Lista 6 liczb (2 do 10):</b> <?php echo listaliczb(2, 10, 6); ?>
    </div>
</div>

<div class="func-section">
    <h3>5. Dzielenie Tekstu (explode / stringi)</h3>
    <p>Funkcja <code>podzieltekst($wyrazenie)</code> rozbija ciąg po przecinkach. Pierwszy i ostatni element powiększa (strtoupper), a pozostałe mające >3 znaki pogrubia i pomniejsza.</p>
    <div class="code-block" style="margin-bottom:10px;">Wyrażenie: "Ala,kot,pies,Kotek,slonce i chmury"</div>
    <div class="result-box" style="display:block;">
        <?php echo podzieltekst("Ala,kot,pies,Kotek,slonce i chmury"); ?>
    </div>
</div>

</div>
</body>
</html>
