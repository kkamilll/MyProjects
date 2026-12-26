<?php
// Konfiguracja połączenia
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db_name = 'licznik';

$db_online = false;
$liczba_gosci = 'Brak połączenia';

// Od PHP 8.1 mysqli zgłasza błędy jako wyjątki
try {
    $polaczenie = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    mysqli_set_charset($polaczenie, 'utf8mb4');
    $db_online = true;

    // Odczyt IP użytkownika
    $osoba_ip = $_SERVER['REMOTE_ADDR'];
    
    // Sprawdzanie czy IP już istnieje w bazie przy użyciu Prepared Statements
    $zapytanie_check = "SELECT id_polaczenia FROM polaczenia WHERE IP = ?";
    if ($stmt_check = mysqli_prepare($polaczenie, $zapytanie_check)) {
        mysqli_stmt_bind_param($stmt_check, "s", $osoba_ip);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);
        $liczba_rekordow = mysqli_stmt_num_rows($stmt_check);
        mysqli_stmt_close($stmt_check);
        
        // Jeżeli adres IP nie był jeszcze zapisany, dodajemy go
        if ($liczba_rekordow < 1) {
            $zapytanie_insert = "INSERT INTO polaczenia (IP) VALUES (?)";
            if ($stmt_insert = mysqli_prepare($polaczenie, $zapytanie_insert)) {
                mysqli_stmt_bind_param($stmt_insert, "s", $osoba_ip);
                mysqli_stmt_execute($stmt_insert);
                mysqli_stmt_close($stmt_insert);
            }
        }
    }
    
    // Pobranie łącznej liczby unikalnych odwiedzin
    $zapytanie_lacznie = "SELECT COUNT(*) as lacznie FROM polaczenia";
    $wynik = mysqli_query($polaczenie, $zapytanie_lacznie);
    
    if ($wynik) {
        $wiersz = mysqli_fetch_assoc($wynik);
        $liczba_gosci = $wiersz['lacznie'];
    } else {
        $liczba_gosci = 'Błąd odczytu';
    }
    
    mysqli_close($polaczenie);
} catch (mysqli_sql_exception $e) {
    error_log('licznik_stron: ' . $e->getMessage());
    if ($db_online) {
        $liczba_gosci = 'Błąd odczytu';
    }
}
?>
