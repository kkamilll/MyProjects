<html>
<head>
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Równanie Kwadratowe</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Kalkulator Równania Kwadratowego</div>

<div class="info-box">
    <h3>Obliczanie pierwiastków (Zad. 6)</h3>
    <p>Zintegrowałem Twoje pliki <code>cx.php</code> (oraz funkcję z <code>szesc.php</code>) wraz z formularzem <code>sds.html</code> w jedną kompletną aplikację. Wylicza ona deltę oraz pierwiastki równania typu: <b>ax<sup>2</sup> + bx + c = 0</b>.</p>
</div>

<h3>Podaj współczynniki równania:</h3>
<form action="quadratic.php" method="post">
    Podaj <b>a</b>: <input name="a" type="number" step="any" required><br><br>
    Podaj <b>b</b>: <input name="b" type="number" step="any" required><br><br>
    Podaj <b>c</b>: <input name="c" type="number" step="any" required><br><br>
    <input type="submit" value="Oblicz Pierwiastki">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['a'], $_POST['b'], $_POST['c'])) {
    $a = (float)$_POST['a'];
    $b = (float)$_POST['b'];
    $c = (float)$_POST['c'];
    
    echo "<div class='result-box' style='display:block;'>";
    
    if($a == 0) {
        echo "<b style='color:red;'>Współczynnik 'A' nie może być 0!</b><br>";
        echo "Wtedy byłaby to funkcja liniowa, a nie kwadratowa.";
    } else {
        echo "A = $a <br>B = $b <br>C = $c <br><br>";
        
        $delta = ($b * $b) - (4 * $a * $c);
        echo "<b>Delta = $delta</b> <br>"; 
        
        if($delta < 0) {
            echo "<span style='color:red;'>Brak rozwiązań rzeczywistych (Delta < 0).</span><br>";
        } elseif($delta == 0) {
            echo "Równanie ma jedno rozwiązanie:<br>";
            $pierw1 = (-1 * $b) / (2 * $a);
            echo "<b style='color:#0f0;'>x = " . number_format($pierw1, 2) . "</b><br>";
        } else {   
            $g = sqrt($delta);
            $pierw2 = ((-1 * $b) - $g) / (2 * $a);
            $pierw3 = ((-1 * $b) + $g) / (2 * $a);
            
            echo "Równanie ma dwa rozwiązania:<br>";
            echo "<b style='color:#0f0;'>x1 = " . number_format($pierw2, 2) . "</b><br>";
            echo "<b style='color:#0f0;'>x2 = " . number_format($pierw3, 2) . "</b><br>";
        }
    }
    echo "</div>";
}
?>

</div>
</body>
</html>
