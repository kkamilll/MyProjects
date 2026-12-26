<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Kalkulator Remontowy</title>
<style>
    .rem-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    .rem-table td, .rem-table th { padding: 10px; border: 1px solid #ccc; text-align:center; }
    .rem-table th { background-color: #f1f1f1; }
    .section-title { font-weight: bold; background-color: #e2e8f0; }
</style>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Kalkulator Usług Remontowych</div>
<div style="text-align: center; margin: 15px 0;">
    <img src="img_renovation.png" alt="Remont" style="width: 100%; max-width: 400px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
</div>

<div class="info-box">
    <h3>Kosztorys na podstawie wymiarów</h3>
    <p>Skrypt liczy pola powierzchni tynkowania i malowania na podstawie podanych wymiarów, a następnie mnoży je przez stawki za m<sup>2</sup>.</p>
</div>

<form action="construction_calc.php" method="post">
    <table class="rem-table">
        <tr>
            <td colspan="2" class="section-title">WYMIARY POKOJU</td>
        </tr>
        <tr>
            <td>Tynkowanie (Szerokość x Długość):<br>
                <input name="tyn1" type="number" step="0.1" value="0" style="width:60px;"> m x 
                <input name="tyn2" type="number" step="0.1" value="0" style="width:60px;"> m
            </td>
            <td>Malowanie / Tapetowanie (Szer x Dł):<br>
                <input name="mal1" type="number" step="0.1" value="0" style="width:60px;"> m x 
                <input name="mal2" type="number" step="0.1" value="0" style="width:60px;"> m
            </td>
        </tr>
        <tr>
            <td colspan="2" class="section-title">CENNIK USŁUG (zł / m<sup>2</sup>)</td>
        </tr>
        <tr>
            <td>
                Cena tynkowania: <input name="b" type="number" step="0.1" value="0" style="width:60px;"><br><br>
                Dodatek za tynkowanie: <input name="c" type="number" step="0.1" value="0" style="width:60px;">
            </td>
            <td>
                Cena malowania: <input name="d" type="number" step="0.1" value="0" style="width:60px;"><br><br>
                Dodatek za malowanie: <input name="e" type="number" step="0.1" value="0" style="width:60px;"><br><br>
                Tapetowanie: <input name="f" type="number" step="0.1" value="0" style="width:60px;">
            </td>
        </tr>
        <tr>
            <td colspan="2"><input type="submit" value="Oblicz Kosztorys" style="padding: 10px 20px; cursor: pointer; font-weight:bold;"></td>
        </tr>
    </table>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tyn1 = (float)($_POST['tyn1'] ?? 0);
    $tyn2 = (float)($_POST['tyn2'] ?? 0);
    $mal1 = (float)($_POST['mal1'] ?? 0);
    $mal2 = (float)($_POST['mal2'] ?? 0);
    
    $cena_tyn = (float)($_POST['b'] ?? 0);
    $dod_tyn = (float)($_POST['c'] ?? 0);
    $cena_mal = (float)($_POST['d'] ?? 0);
    $dod_mal = (float)($_POST['e'] ?? 0);
    $cena_tap = (float)($_POST['f'] ?? 0);

    $pow_tyn = $tyn1 * $tyn2;
    $pow_mal = $mal1 * $mal2;

    $koszt_tyn = $pow_tyn * $cena_tyn;
    $koszt_dod_tyn = $pow_tyn * $dod_tyn;
    
    $koszt_mal = $pow_mal * $cena_mal;
    $koszt_dod_mal = $pow_mal * $dod_mal;
    $koszt_tap = $pow_mal * $cena_tap;

    $suma = $koszt_tyn + $koszt_dod_tyn + $koszt_mal + $koszt_dod_mal + $koszt_tap;

    echo "<div class='result-box' style='display:block;'>";
    echo "<h3>Twój Kosztorys:</h3>";
    echo "<table class='rem-table'>";
    echo "<tr><th>Usługa</th><th>Powierzchnia</th><th>Cena m<sup>2</sup></th><th>Wartość całkowita</th></tr>";
    
    if ($pow_tyn > 0) {
        echo "<tr><td>Tynkowanie podstawowe</td><td>$pow_tyn m<sup>2</sup></td><td>$cena_tyn zł</td><td>".number_format($koszt_tyn,2)." zł</td></tr>";
        echo "<tr><td>Tynkowanie - dodatek</td><td>$pow_tyn m<sup>2</sup></td><td>$dod_tyn zł</td><td>".number_format($koszt_dod_tyn,2)." zł</td></tr>";
    }
    if ($pow_mal > 0) {
        echo "<tr><td>Malowanie podstawowe</td><td>$pow_mal m<sup>2</sup></td><td>$cena_mal zł</td><td>".number_format($koszt_mal,2)." zł</td></tr>";
        echo "<tr><td>Malowanie - dodatek</td><td>$pow_mal m<sup>2</sup></td><td>$dod_mal zł</td><td>".number_format($koszt_dod_mal,2)." zł</td></tr>";
        echo "<tr><td>Tapetowanie</td><td>$pow_mal m<sup>2</sup></td><td>$cena_tap zł</td><td>".number_format($koszt_tap,2)." zł</td></tr>";
    }
    
    echo "<tr><th colspan='3' style='text-align:right;'>SUMA CAŁKOWITA:</th><th style='color:green; font-size:1.2em;'>".number_format($suma,2)." zł</th></tr>";
    echo "</table></div>";
}
?>

<div class="info-box" style="margin-top: 30px;">
    <h3>Jak to działa pod spodem? (Kluczowy kod PHP)</h3>
    <p>Skrypt najpierw pobiera wymiary (szerokość i długość) dla każdego zadania, oblicza pole w metrach kwadratowych, a na koniec mnoży je przez odpowiednią stawkę z formularza.</p>
    <div class="code-block">
// Pobieranie wymiarów
$tyn1 = (float)$_POST['tyn1'];
$tyn2 = (float)$_POST['tyn2'];

// Obliczenie pola powierzchni i kosztu
$pow_tyn = $tyn1 * $tyn2;
$koszt_tyn = $pow_tyn * $cena_tyn;
    </div>
</div>

</div>
</body>
</html>
