<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Parsowanie JSON</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Parsowanie plików JSON w PHP</div>

<div class="info-box">
    <h3>Użycie json_decode()</h3>
    <p>Przykład pokazuje, jak PHP wczytuje lokalny plik z danymi (<code>baza.json</code>) i zamienia tekstowy format JSON w łatwy do użycia obiekt lub tablicę.</p>
</div>

<h3>Kod źródłowy:</h3>
<div class="code-block">
$baza = file_get_contents('baza.json'); 
$elementy = json_decode($baza);

foreach ($elementy as $element) {
    echo "Numer: " . $element->nr . " | " . $element->imie . " " . $element->nazwisko . "&lt;br&gt;";
}
</div>

<div class="result-box" style="display:block;">
    <b>Odczytana lista uczniów z bazy:</b><br><br>
    <?php
    $url = 'baza.json';
    if(file_exists($url)) {
        $baza = file_get_contents($url); 
        $elementy = json_decode($baza);
        foreach ($elementy as $element) {
            echo '<b>Nr ' . htmlspecialchars($element->nr) . ':</b> ';
            echo htmlspecialchars($element->imie) . ' ';
            echo htmlspecialchars($element->nazwisko) . '<br>';
        }
    } else {
        echo "<span style='color:red;'>Plik baza.json nie istnieje!</span>";
    }
    ?>
</div>

</div>
</body>
</html>
