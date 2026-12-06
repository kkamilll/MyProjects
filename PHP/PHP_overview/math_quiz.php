<html>
<head>
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Quiz Matematyczny</title>
<style>
    .q-box {
        background-color: #f9f9f9;
        border: 1px solid #ccc;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .msg-ok { color: green; font-weight: bold; margin-left: 10px; }
    .msg-err { color: red; font-weight: bold; margin-left: 10px; }
    .msg-info { color: blue; font-weight: bold; margin-left: 10px; }
</style>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Quiz Matematyczny (Walidacja Formularza)</div>

<div class="info-box">
    <h3>Rozbudowany Formularz z Walidacją</h3>
    <p>Połączyłem Twoje pliki z quizem (<code>skrypt.php</code> oraz <code>index (2).html</code>) w jedną stronę. Formularz sam przesyła do siebie dane. Uprościłem logikę za pomocą pomocniczej funkcji <code>checkNumber()</code>, co skróciło kod z ponad 300 linijek do zaledwie kilkudziesięciu!</p>
    <p style="color:red; font-weight:bold;">UWAGA: Poprawiłem kluczowy błąd – w instrukcjach typu <code>if($odp2 = 343)</code> używałeś pojedynczego znaku równości (przypisanie) zamiast podwójnego <code>==</code> (porównanie). Przez to stary skrypt ZAWSZE uznawał każdą odpowiedź za poprawną. Teraz walidacja działa bezbłędnie!</p>
</div>

<?php
// Pobieranie wartości wysłanych POSTem
$odp1 = $_POST['odp1'] ?? '';
$odp2 = $_POST['odp2'] ?? '';
$odp3 = $_POST['odp3'] ?? '';
$odp4 = $_POST['odp4'] ?? '';
$odp5 = $_POST['odp5'] ?? '';
$odp6 = $_POST['odp6'] ?? '';
$odp7 = $_POST['odp7'] ?? '';
$odp8 = $_POST['odp8'] ?? '';

// Funkcja pomocnicza do sprawdzania liczb
function checkNumber($val, $correct) {
    if ($val === '') return "<span class='msg-info'>WPISZ LICZBĘ</span>";
    
    // Zamiana przecinka na kropkę, żeby PHP zrozumiał ułamki dziesiętne (pytanie nr 5)
    $val = str_replace(',', '.', $val);
    
    if (!is_numeric($val)) return "<span class='msg-err'>TO LITERY NIE LICZBA!</span>";
    if ($val < $correct) return "<span class='msg-err'>ZA MAŁA LICZBA</span>";
    if ($val > $correct) return "<span class='msg-err'>ZA DUŻA LICZBA</span>";
    return "<span class='msg-ok'>PRAWIDŁOWA ODPOWIEDŹ!</span>";
}

// Funkcja pomocnicza do sprawdzania tekstów
function checkText($val, $correct) {
    if ($val === '') return "<span class='msg-info'>ZAZNACZ LUB WPISZ ODPOWIEDŹ</span>";
    if (strtoupper(trim($val)) === strtoupper($correct)) return "<span class='msg-ok'>PRAWIDŁOWA ODPOWIEDŹ!</span>";
    return "<span class='msg-err'>NIEPRAWIDŁOWA ODPOWIEDŹ</span>";
}
?>

<form method="post" action="math_quiz.php">

    <div class="q-box">
        <b>1. Zapisz podaną liczbę rzymską w dziesiątkowym systemie arabskim.</b><br><br>
        CCXV = <input type="text" name="odp1" value="<?= htmlspecialchars($odp1) ?>">
        <?php if($_SERVER['REQUEST_METHOD']=='POST') echo checkNumber($odp1, 215); ?>
    </div>

    <div class="q-box">
        <b>2. Oblicz.</b><br><br>
        7<sup>3</sup> = <input type="text" name="odp2" value="<?= htmlspecialchars($odp2) ?>">
        <?php if($_SERVER['REQUEST_METHOD']=='POST') echo checkNumber($odp2, 343); ?>
    </div>

    <div class="q-box">
        <b>3. Oblicz długość odcinka oznaczonego literą b.</b><br>
        <i style="color:gray;">(Brak oryginalnego obrazka ww.jpg, zakładamy że b wynosi 6)</i><br><br>
        b = <input type="text" name="odp3" value="<?= htmlspecialchars($odp3) ?>">
        <?php if($_SERVER['REQUEST_METHOD']=='POST') echo checkNumber($odp3, 6); ?>
    </div>

    <div class="q-box">
        <b>4. Największy wspólny dzielnik liczb 24 i 48 to:</b><br><br>
        NWD = <input type="text" name="odp4" value="<?= htmlspecialchars($odp4) ?>">
        <?php if($_SERVER['REQUEST_METHOD']=='POST') echo checkNumber($odp4, 24); ?>
    </div>

    <div class="q-box">
        <b>5. 90h ile to dób? (Wynik w ułamku dziesiętnym)</b><br><br>
        90h = <input type="text" name="odp5" value="<?= htmlspecialchars($odp5) ?>"> doby
        <?php if($_SERVER['REQUEST_METHOD']=='POST') echo checkNumber($odp5, 3.75); ?>
    </div>

    <div class="q-box">
        <b>6. Oblicz wartość wyrażenia x<sup>2</sup> + 3y dla x=-5 i y=-8:</b><br><br>
        Wynik = <input type="text" name="odp6" value="<?= htmlspecialchars($odp6) ?>">
        <?php if($_SERVER['REQUEST_METHOD']=='POST') echo checkNumber($odp6, 1); ?>
    </div>

    <div class="q-box">
        <b>7. Czy flaga posiada oś symetrii? (Brak oryginalnego obrazka sl.png)</b><br><br>
        NIE <input type="radio" value="NIE" name="odp7" <?= ($odp7=='NIE')?'checked':'' ?>>
        TAK <input type="radio" value="TAK" name="odp7" <?= ($odp7=='TAK')?'checked':'' ?>>
        <?php if($_SERVER['REQUEST_METHOD']=='POST') echo checkText($odp7, 'NIE'); ?>
    </div>

    <div class="q-box">
        <b>8. Zapisz podaną liczbę w systemie rzymskim: 560</b><br><br>
        560 = <input type="text" name="odp8" value="<?= htmlspecialchars($odp8) ?>">
        <?php if($_SERVER['REQUEST_METHOD']=='POST') echo checkText($odp8, 'DLX'); ?>
    </div>

    <input type="submit" value="Sprawdź Odpowiedzi!" style="padding: 10px 20px; font-weight: bold; cursor: pointer;">
</form>

</div>
</body>
</html>
