<!DOCTYPE html>
<html lang="pl">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="utf-8" />
<link rel="stylesheet" type="text/css" href="style.css"> 
<title>Podstawy OOP</title>
<style>
    .oop-section { border-left: 4px solid #8e44ad; padding-left: 15px; margin-bottom: 30px; }
    .oop-section h3 { color: #8e44ad; }
</style>
</head>
<body>
<div id="main">
<a href="index.php">&laquo; Powrót do menu</a>
<hr>

<div id="tyt">Programowanie Obiektowe (OOP) w PHP</div>

<div class="info-box">
    <h3>Twój pierwszy kontakt z klasami!</h3>
    <p>Ten plik bazuje na Twoim skrypcie <code>cztery.php</code>. Podzieliłem go na czytelne, edukacyjne moduły tłumaczące krok po kroku budowanie klas w PHP (właściwości, metody, widoczność public/private oraz hermetyzację). Zobacz jak teoria przekłada się na wyniki!</p>
</div>

<div class="oop-section">
    <h3>1. Tworzenie prostego obiektu Samochodu</h3>
    <p>Definiujemy klasę z publicznymi właściwościami i przypisujemy im wartości z zewnątrz.</p>
    <div class="code-block">
class Samochod1 {
    public $marka;
    public $model;
    public $rokprodukcji;
}
$auto = new Samochod1();
$auto->marka = 'VW';
$auto->model = 'Passat';
$auto->rokprodukcji = '2017';
    </div>
    <div class="result-box" style="display:block;">
        <b>Wynik:</b> <?php
        class Samochod1 {
            public $marka;
            public $model;
            public $rokprodukcji;
        }
        $auto = new Samochod1();
        $auto->marka = 'VW';
        $auto->model = 'Passat';
        $auto->rokprodukcji = '2017';
        echo $auto->marka . ' ' . $auto->model . ' ' . $auto->rokprodukcji;
        ?>
    </div>
</div>

<div class="oop-section">
    <h3>2. Właściwości domyślne wewnątrz klasy</h3>
    <p>Zamiast nadawać wartości z zewnątrz, wbudowujemy je na stałe (np. spalanie) i dodajemy do klasy zachowanie (funkcje/metody).</p>
    <div class="code-block">
class Samochod2 {
    public $iloscpaliwa = 50;
    public $spalanie = 7;
    
    public function tankuj($ile) {
        $this->iloscpaliwa += $ile;
    }
    public function ileprzejedzie() {
        return ($this->iloscpaliwa / $this->spalanie) * 100;
    }
}
$auto2 = new Samochod2();
echo $auto2->ileprzejedzie();
    </div>
    <div class="result-box" style="display:block;">
        <b>Wynik (Ile przejedzie na bazowych 50 litrach):</b> <?php
        class Samochod2 {
            public $iloscpaliwa = 50;
            public $spalanie = 7;
            public function tankuj($ile) { $this->iloscpaliwa += $ile; }
            public function ileprzejedzie() {
                if(empty($this->spalanie)) return 0;
                return round(($this->iloscpaliwa / $this->spalanie) * 100);
            }
        }
        $a = new Samochod2();
        echo $a->ileprzejedzie() . " km";
        ?>
    </div>
</div>

<div class="oop-section">
    <h3>3. Gettery i Settery (Ochrona danych)</h3>
    <p>Używamy specjalnych metod (getter/setter) by np. zapobiec wpisaniu litery zamiast liczby do `spalania`.</p>
    <div class="code-block">
class Samochod3 {
    public $spalanie = 5;
    
    public function setspalanie($spalanie) {
        $wartosc = intval($spalanie);
        if($wartosc > 0 && $wartosc < 100) {
            $this->spalanie = $wartosc;
        }
    }
}
$auto3 = new Samochod3();
$auto3->setspalanie('abcde'); // Próba wpisania bzdur!
    </div>
    <div class="result-box" style="display:block;">
        <b>Wynik (po próbie wpisania 'abcde'):</b> <?php
        class Samochod3 {
            public $iloscpaliwa = 10;
            public $spalanie = 5;
            public function setspalanie($spalanie) {
                $w = intval($spalanie);
                if($w > 0 && $w < 100) $this->spalanie = $w;
                else echo "<i style='color:red;'>Odblokowano! Przekazano głupoty, więc spalanie zostaje " . $this->spalanie . ".</i><br>";
            }
            public function ile() { return ($this->iloscpaliwa / $this->spalanie) * 100; }
        }
        $s = new Samochod3();
        $s->setspalanie('abcde');
        echo "Zasięg wynosi: " . $s->ile() . " km";
        ?>
    </div>
</div>

<div class="oop-section">
    <h3>4. Private vs Public (Enkapsulacja)</h3>
    <p>Część funkcji to "wnętrzności" mechanizmu, nie należy ich wywoływać z zewnątrz skryptu. Od tego jest <code>private</code>!</p>
    <div class="code-block">
class Samochod4 {
    private $spalanie = 5;
    private $iloscpaliwa = 40;
    
    private function obliczzasieg() {
        return ($this->iloscpaliwa / $this->spalanie) * 100;
    }
    
    public function czyprzejedzie($trasa) {
        return $this->obliczzasieg() > $trasa ? 'TAK' : 'NIE';
    }
}
$s = new Samochod4();
// $s->obliczzasieg(); -> WYWALI BŁĄD! (Private)
echo $s->czyprzejedzie(1000); 
    </div>
    <div class="result-box" style="display:block;">
        <b>Wynik:</b> <?php
        class Samochod4 {
            private $spalanie=5;
            private $iloscpaliwa=40;
            private function obliczzasieg() {
                return ($this->iloscpaliwa/$this->spalanie)*100;
            }
            public function czyprzejedzie($dlugosc) {
                return $this->obliczzasieg() > $dlugosc ? 'TAK' : 'NIE';
            }
        }
        $auto = new Samochod4();
        echo "Czy przejedzie 1000 km? <b>" . $auto->czyprzejedzie(1000) . "</b><br>";
        echo "Czy przejedzie 400 km? <b>" . $auto->czyprzejedzie(400) . "</b><br>";
        ?>
    </div>
</div>

<div class="oop-section">
    <h3>5. Dziedziczenie klas (extends)</h3>
    <p>Dziedziczenie pozwala nowej klasie przejąć wszystkie właściwości i metody z innej klasy bazowej (parent) oraz dodać do niej nowe funkcjonalności.</p>
    <div class="code-block">
class Uczen {
    public $imie;
    public $nazwisko;
    
    public function ustaw($imie, $nazwisko) {
        $this->imie = $imie;
        $this->nazwisko = $nazwisko;
    }
}

class UczenSzkoly extends Uczen {
    public $szkola;
    
    public function ustawSzkole($szkola) {
        $this->szkola = $szkola;
    }
}
// UczenSzkoly ma teraz $imie, $nazwisko ORAZ $szkola!
    </div>
    <div class="result-box" style="display:block;">
        <b>Wynik wielokrotnego dziedziczenia z pliku (Uczeń -> Szkoła -> Klasa):</b><br><br>
        <?php
        class Uczen {
            public $imie;
            public $nazwisko;
            public function ustaw($i, $n) { $this->imie = $i; $this->nazwisko = $n; }
        }
        class UczenSzkoly extends Uczen {
            public $szkola;
            public function ustawSzkole($s) { $this->szkola = $s; }
        }
        class UczenKlasy extends UczenSzkoly {
            public $klasa;
            public function ustawKlase($k) { $this->klasa = $k; }
        }
        
        $ucz = new UczenKlasy();
        $ucz->ustaw('Mariusz', 'Kowalski');
        $ucz->ustawSzkole('Leśna');
        $ucz->ustawKlase('3i');
        
        echo "Imię i Nazwisko: <b>" . $ucz->imie . " " . $ucz->nazwisko . "</b><br>";
        echo "Szkoła: <b>" . $ucz->szkola . "</b><br>";
        echo "Klasa: <b>" . $ucz->klasa . "</b><br>";
        ?>
    </div>
</div>

</div>
</body>
</html>
