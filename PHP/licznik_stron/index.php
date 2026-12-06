<?php
// Dołączenie logiki licznika na początku
include("licznik.php");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Główny Pulpit | Licznik Odwiedzin</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <!-- Pasek Nawigacji -->
    <nav class="navbar">
        <div class="nav-brand">
            🚀 Dashboard
        </div>
        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link active">Licznik</a></li>
            <li><a href="rejestracja.php" class="nav-link">Zarządzanie Bazą</a></li>
        </ul>
        <div class="db-status" title="Status połączenia z bazą 'licznik'">
            <span class="status-dot <?php echo $db_online ? 'online' : 'offline'; ?>"></span>
            <span>Baza: <?php echo $db_online ? 'Połączono' : 'Rozłączono'; ?></span>
        </div>
    </nav>

    <!-- Kontener Główny -->
    <main class="container">
        <div class="card counter-wrapper">
            <div class="counter-icon">🌐</div>
            <h1 class="page-title">Statystyki Witryny</h1>
            <p class="page-subtitle">Poniżej wyświetlana jest łączna liczba unikalnych odwiedzających, którzy odwiedzili tę stronę.</p>
            
            <div class="counter-value">
                <?php echo $liczba_gosci; ?>
            </div>
            <div class="counter-label">Unikalnych Odwiedzin</div>
        </div>
    </main>

    <!-- Stopka -->
    <footer class="footer">
        &copy; <?php echo date("Y"); ?> Licznik Odwiedzin. Wszystkie prawa zastrzeżone.
    </footer>
</body>
</html>