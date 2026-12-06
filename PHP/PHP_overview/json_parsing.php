<html>
<head>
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
    <p>Na bazie Twojego pliku <code>skrypt.php</code> stworzyłem tę podstronę. Pokazuje ona, w jaki sposób PHP potrafi wczytać lokalny plik z bazą danych (<code>baza.json</code>) i zamienić tekstowy format JSON w łatwy do użycia obiekt lub tablicę.</p>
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
            echo '<b>Nr ' . $element->nr . ':</b> ';
            echo $element->imie . ' ';
            echo $element->nazwisko . '<br>';
        }
    } else {
        echo "<span style='color:red;'>Plik baza.json nie istnieje!</span>";
    }
    ?>
</div>

</div>
</body>
</html>
