<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Formularz Rejestracji</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">WNIOSEK O REJESTRACJĘ POJAZDU</div>
<div style="text-align: center; margin: 15px 0;">
    <img src="img_registration.png" alt="Rejestracja pojazdu" style="width: 100%; max-width: 400px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
</div>

<div class="info-box">
    <h3>Złożony formularz HTML</h3>
    <p>Przykład pokazuje, jak serwer PHP odbiera i wypisuje większy zestaw danych z pól tekstowych, liczbowych i dat. Dane nie są nigdzie zapisywane.</p>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<div class='result-box' style='display:block; background-color:#e8f4f8; border-color:#3498db;'>";
    echo "<h3>Odebrane dane:</h3><ul>";
    foreach($_POST as $key => $value) {
        if(is_string($value) && $value !== '') {
            echo "<li><b>" . htmlspecialchars(ucfirst($key)) . ":</b> " . htmlspecialchars($value) . "</li>";
        }
    }
    echo "</ul></div><br>";
}
?>

<form method="post" action="registration_form.php">
    <table border="0" cellpadding="10" style="background:#f9f9f9; width:100%; border:1px solid #ddd; margin-bottom: 20px;">
        <tr>
            <th colspan="2" style="background:#ddd; text-align:center;">DANE WŁAŚCICIELA</th>
        </tr>
        <tr>
            <td>Data złożenia wniosku:</td>
            <td><input type="date" name="data"></td>
        </tr>
        <tr>
            <td>Imię:</td>
            <td><input type="text" name="imie"></td>
        </tr>
        <tr>
            <td>Nazwisko:</td>
            <td><input type="text" name="nazwisko"></td>
        </tr>
        <tr>
            <td>Adres właściciela:</td>
            <td><input type="text" name="adres"></td>
        </tr>
        <tr>
            <td>PESEL:</td>
            <td><input type="text" name="pesel" maxlength="11"></td>
        </tr>
        <tr>
            <td>Telefon:</td>
            <td><input type="text" name="telefon"></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="email" name="email"></td>
        </tr>
        
        <tr>
            <th colspan="2" style="background:#ddd; text-align:center;">DANE POJAZDU</th>
        </tr>
        <tr>
            <td>Rodzaj pojazdu:</td>
            <td><input type="text" name="rodzaj_pojazdu"></td>
        </tr>
        <tr>
            <td>Marka i model:</td>
            <td><input type="text" name="marka_model"></td>
        </tr>
        <tr>
            <td>Rok produkcji:</td>
            <td><input type="number" name="rok_produkcji" maxlength="4"></td>
        </tr>
        <tr>
            <td>Numer silnika:</td>
            <td><input type="text" name="numer_silnika"></td>
        </tr>
        <tr>
            <td>Dotychczasowy nr rejestracyjny:</td>
            <td><input type="text" name="stary_numer"></td>
        </tr>
        <tr>
            <td>Indywidualna tablica (koszt 1000zł):</td>
            <td><input type="text" name="indywidualna_tablica"></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center;">
                <input type="submit" value="Wyślij Wniosek" style="padding:10px 20px; font-weight:bold; cursor:pointer;">
            </td>
        </tr>
    </table>
</form>

<div class="info-box" style="margin-top: 30px;">
    <h3>Jak to działa pod spodem? (Kluczowy kod PHP)</h3>
    <p>Aby uniknąć pisania kilkunastu zmiennych ręcznie (jak <code>$imie = $_POST['imie']</code>), PHP pozwala nam użyć pętli <code>foreach</code> po tablicy <code>$_POST</code>. W ten sposób błyskawicznie wypisujemy każdy wypełniony element formularza i chronimy się przed atakami używając <code>htmlspecialchars()</code>.</p>
    <div class="code-block">
foreach($_POST as $key => $value) {
    if(!empty($value)) {
        echo "&lt;li&gt;&lt;b&gt;" . htmlspecialchars(ucfirst($key)) . ":&lt;/b&gt; " . htmlspecialchars($value) . "&lt;/li&gt;";
    }
}
    </div>
</div>

</div>
</body>
</html>
