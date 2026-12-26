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
</style>
<title>Formularz Obliczeniowy</title>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div class="info-box">
    <h3>Przesyłanie danych z formularza (Metoda POST)</h3>
    <p>Poniższy formularz pozwala na wpisanie danych przez użytkownika. Po kliknięciu "Wyślij do przetworzenia", przeglądarka wyśle podane liczby (a, b) oraz ciąg znaków (c) ukrytą metodą <b>POST</b> do pliku <code>process.php</code>, który te dane odbierze i na nich zadziała.</p>
</div>

<h3>Jak wygląda to w kodzie HTML?</h3>
<div class="code-block">
&lt;form action="process.php" method="post"&gt;
    &lt;input name="a" type="number"&gt;
    &lt;input name="b" type="number"&gt;
    &lt;input name="c" type="text"&gt;
    &lt;input type="submit" value="Wyślij"&gt;
&lt;/form&gt;
</div>

<h3>Formularz obliczeniowy</h3>
<form action="process.php" method="post">
    Podaj liczbę (a):
    <input name="a" type="number" required><br><br>
    Podaj liczbę (b):
    <input name="b" type="number" required><br><br>
    Podaj dowolny tekst (c):
    <input name="c" type="text" required><br><br>
    <input value="Wyślij do przetworzenia" type="submit">
</form>

</div>
</body>
</html>
