<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Sklep z Częściami</title>
<style>
    .receipt-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .receipt-table td, .receipt-table th { border: 1px solid #ccc; padding: 10px; text-align: center; }
    .receipt-table th { background-color: #eee; font-weight: bold; }
    .form-table td { padding: 8px; }
</style>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Sklep z częściami: Kalkulator Zamówienia</div>
<div style="text-align: center; margin: 15px 0;">
    <img src="img_car_parts.png" alt="Części samochodowe" style="width: 100%; max-width: 400px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
</div>

<div class="info-box">
    <h3>Aplikacja Sklepowa (Zniżki i Podatki)</h3>
    <p>Wpisz ilości zamawianych części. Skrypt przeliczy rabaty (od 5% do 15% w zależności od liczby sztuk), doliczy podatek VAT (23%) i wygeneruje paragon w formie tabeli.</p>
</div>

<form action="car_parts.php" method="post">
    <table class="form-table">
        <tr>
            <td>Opony (100 zł/szt):</td>
            <td><input name="opony" type="number" min="0" value="0"></td>
        </tr>
        <tr>
            <td>Oleje (50 zł/szt):</td>
            <td><input name="oleje" type="number" min="0" value="0"></td>
        </tr>
        <tr>
            <td>Świece zapłonowe (5 zł/szt):</td>
            <td><input name="swiece" type="number" min="0" value="0"></td>
        </tr>
        <tr>
            <td>Adres dostawy:</td>
            <td><input name="adres" type="text"></td>
        </tr>
        <tr>
            <td>Miasto:</td>
            <td><input name="miasto" type="text"></td>
        </tr>
        <tr>
            <td>Skąd o nas wiesz?</td>
            <td>
                <select name="lista">
                    <option value="bd">------Wybierz-----</option>
                    <option value="a">Reklama telewizyjna</option>
                    <option value="b">Internet</option>
                    <option value="c">Znajomi</option>
                    <option value="d">Gazeta</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center;">
                <input value="Złóż zamówienie" type="submit" style="padding:10px 20px; font-weight:bold; cursor:pointer; margin-top:10px;">
            </td>
        </tr>
    </table>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<hr><div class='result-box' style='display:block;'>";
    echo "<h3>Twój Paragon:</h3>";
    
    define("CENA_OPON", 100);
    define("CENA_OLEJU", 50);
    define("CENA_SWIEC", 5);

    $opony = max(0, (int)($_POST['opony'] ?? 0));
    $oleje = max(0, (int)($_POST['oleje'] ?? 0));
    $swiece = max(0, (int)($_POST['swiece'] ?? 0));
    $adres = htmlspecialchars(is_string($_POST['adres'] ?? null) ? $_POST['adres'] : '');
    $miasto = htmlspecialchars(is_string($_POST['miasto'] ?? null) ? $_POST['miasto'] : '');

    $ilosc = $opony + $oleje + $swiece;

    if($ilosc > 0) {
        $data = date("d F Y, H:i");
        $suma = 0;
        
        echo "<p>Data złożenia zamówienia: <b>$data</b></p>";
        if (!empty($adres) && !empty($miasto)) {
            echo "<p>Dostawa do: <b>$adres, $miasto</b></p>";
        }
        
        echo "<table class='receipt-table'>";
        echo "<tr><th>Opis</th><th>Ilość</th><th>J.m.</th><th>Rabat</th><th>Cena jedn. (po rabacie)</th><th>Cena netto</th><th>Cena brutto (VAT 23%)</th></tr>";
        
        if($opony > 0) {
            if ($opony < 10) $rabat = 0;
            elseif ($opony < 20) $rabat = 5;
            elseif ($opony < 30) $rabat = 10;
            else $rabat = 15;
            
            $cena_rabat = (1 - $rabat/100) * CENA_OPON; 
            $netto = $opony * $cena_rabat;
            $brutto = $netto * 1.23;
            $suma += $brutto;
            
            echo "<tr><td>Opony</td><td>$opony</td><td>szt.</td><td>$rabat%</td><td>".number_format($cena_rabat,2)." zł</td><td>".number_format($netto,2)." zł</td><td>".number_format($brutto,2)." zł</td></tr>";
        }
        
        if($oleje > 0) {
            if ($oleje < 10) $rabat = 0;
            elseif ($oleje < 20) $rabat = 5;
            elseif ($oleje < 30) $rabat = 10;
            else $rabat = 15;
            
            $cena_rabat = (1 - $rabat/100) * CENA_OLEJU; 
            $netto = $oleje * $cena_rabat;
            $brutto = $netto * 1.23;
            $suma += $brutto;
            
            echo "<tr><td>Oleje</td><td>$oleje</td><td>szt.</td><td>$rabat%</td><td>".number_format($cena_rabat,2)." zł</td><td>".number_format($netto,2)." zł</td><td>".number_format($brutto,2)." zł</td></tr>";
        }
        
        if($swiece > 0) {
            if ($swiece < 10) $rabat = 0;
            elseif ($swiece < 20) $rabat = 5;
            elseif ($swiece < 30) $rabat = 10;
            else $rabat = 15;
            
            $cena_rabat = (1 - $rabat/100) * CENA_SWIEC; 
            $netto = $swiece * $cena_rabat;
            $brutto = $netto * 1.23;
            $suma += $brutto;
            
            echo "<tr><td>Świece zapłonowe</td><td>$swiece</td><td>szt.</td><td>$rabat%</td><td>".number_format($cena_rabat,2)." zł</td><td>".number_format($netto,2)." zł</td><td>".number_format($brutto,2)." zł</td></tr>";
        }
        
        echo "<tr><td colspan='6' style='text-align:right; font-weight:bold;'>RAZEM DO ZAPŁATY:</td><td style='font-weight:bold; color:green; font-size:1.1em;'>".number_format($suma,2)." zł</td></tr>";
        echo "</table>";
        
    } else {
        echo "<p style='color:red; font-weight:bold;'>Nie zamówiono żadnych produktów. Wypełnij pola ilości.</p>";
    }
    
    echo "</div>";
}
?>

<div class="info-box" style="margin-top: 30px;">
    <h3>Jak to działa pod spodem? (Kluczowy kod PHP)</h3>
    <p>Skrypt najpierw sprawdza, ile łącznie zamówiono produktów. Jeśli więcej niż 0, wchodzi w pętle. Dla każdego produktu (np. opon) używamy instrukcji warunkowych <code>if / elseif</code>, by przypisać próg rabatowy, a na koniec doliczamy do ceny netto 23% podatku VAT.</p>
    <div class="code-block">
if ($opony < 10) $rabat = 0;
elseif ($opony < 20) $rabat = 5;
elseif ($opony < 30) $rabat = 10;
else $rabat = 15;

$cena_rabat = (1 - $rabat/100) * CENA_OPON; 
$netto = $opony * $cena_rabat;
$brutto = $netto * 1.23;
$suma += $brutto;
    </div>
</div>

</div>
</body>
</html>
