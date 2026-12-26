<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<style>
    .info-box {
        background-color: #eef2f5;
        border-left: 5px solid #0056b3;
        padding: 15px;
        margin-bottom: 20px;
    }
    .result-box {
        font-family: monospace;
        background-color: #222;
        color: #0f0;
        padding: 20px;
        font-size: 16px;
        line-height: 12px;
        display: inline-block;
    }
</style>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div class="info-box">
    <h3>Pętle w PHP - Rysowanie Litery Z</h3>
    <p>Ten skrypt korzysta z tzw. <b>zagnieżdżonych pętli</b>. Zewnętrzna pętla (<code>for $i</code>) odpowiada za wiersze, a wewnętrzna pętla (<code>for $j</code>) odpowiada za kolumny.</p>
    <p>Zasada działania algorytmu:</p>
    <ul>
        <li>Jeśli jest to pierwszy (<code>$i=1</code>) lub ostatni (<code>$i=10</code>) wiersz, program wypisuje ciąg gwiazdek tworząc górną i dolną poziomą linię.</li>
        <li>W pozostałych wierszach pętla stawia tylko jedną gwiazdkę w miejscu odpowiadającym przekątnej (<code>11 - $i == $j</code>).</li>
        <li>Rezultatem wyrysowania spacji (<code>&amp;nbsp;</code>) i gwiazdek jest litera Z!</li>
    </ul>
</div>

<h3>Kod źródłowy (główna część algorytmu):</h3>
<div class="code-block">
for($i=1; $i&lt;=10; $i++) {
    for($j=1; $j&lt;=10; $j++) {
        if($i==1 || $i==10 || 11-$i==$j) {
            echo "*&amp;nbsp;";
        } else {
            echo "&amp;nbsp;&amp;nbsp;";
        }
    }
    echo "&lt;br&gt;";
}
</div>

<div class="result-box">
<?php
    for($i=1;$i<=10;$i++)
    {
       for($j=1;$j<=10;$j++)
       {
          if($i==1||$i==10)
            echo "*&nbsp;"; // Gwiazdka i spacja
          else if(11-$i==$j)
            echo "*&nbsp;"; // Gwiazdka i spacja
          else
            echo "&nbsp;&nbsp;"; // Dwie spacje dla tła, by wyrównać szerokość
       }
       echo "<br>";
    }
?>
</div>

</div>
</body>
</html> 