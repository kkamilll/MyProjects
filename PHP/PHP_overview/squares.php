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
        background-color: #F9F9F9;
        border: 1px solid #CCC;
        padding: 15px;
        margin-top: 20px;
        border-radius: 5px;
        display: inline-block;
        min-width: 200px;
        vertical-align: top;
        margin-right: 20px;
    }
    .code-block {
        background-color: #333;
        color: #FFF;
        padding: 10px;
        font-family: monospace;
        border-radius: 3px;
        margin-bottom: 10px;
    }
</style>
<title>Kwadraty Liczb</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Pętle FOR oraz WHILE - Kwadraty liczb</div>

<div class="info-box">
    <h3>Różne rodzaje pętli w PHP</h3>
    <p>Ten przykład pokazuje potęgę pętli. Obie poniższe metody generują <b>dokładnie taki sam wynik</b> (kwadraty liczb od 0 do 9), ale w pierwszym przypadku użyto pętli <code>for</code>, a w drugim pętli <code>while</code>.</p>
</div>

<div class="result-box">
    <h3>Pętla FOR</h3>
    <div class="code-block">
for ($i=0; $i&lt;10; $i++) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;$wynik = $i * $i;<br>
&nbsp;&nbsp;&nbsp;&nbsp;echo "$wynik &lt;br&gt;";<br>
}
    </div>
    <b>Wynik:</b><br>
    <?php
    for ($i=0; $i<10; $i++) {
        $wynik = $i * $i;
        echo " $wynik <br>";
    }
    ?>
</div>

<div class="result-box">
    <h3>Pętla WHILE</h3>
    <div class="code-block">
$i = 0;<br>
while ($i &lt; 10) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;$wynik = $i * $i;<br>
&nbsp;&nbsp;&nbsp;&nbsp;echo "$wynik &lt;br&gt;";<br>
&nbsp;&nbsp;&nbsp;&nbsp;$i++;<br>
}
    </div>
    <b>Wynik:</b><br>
    <?php
    $i=0;
    while($i<10) {
        $wynik = $i * $i;
        echo " $wynik <br>";
        $i++;
    }
    ?>
</div>

</div>
</body>
</html>
