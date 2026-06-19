<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Výpis osob z databáze</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="page-wrapper">
        <h1>Seznam zaměstnanců</h1>
        <div class="table-container">
            <div class="table-header">
                <div class="table-cell id">ID</div>
                <div class="table-cell">Jméno</div>
                <div class="table-cell">Příjmení</div>
                <div class="table-cell">Povolání</div>
            </div>
            
            <?php
                // Připojení k databázi podle předlohy
                $pripojeni = new mysqli("localhost", "root", "", "testdb");

                // Kontrola připojení
                if ($pripojeni->connect_error) {
                    die("<div class='table-row'><div class='table-cell'>Chyba připojení k databázi: " . htmlspecialchars($pripojeni->connect_error) . "</div></div>");
                }

                // Nastavení kódování pro správné zobrazení češtiny
                $pripojeni->set_charset("utf8mb4");

                // Dotaz do databáze (upravený kód z přílohy, vybíráme vše)
                $v = $pripojeni->query("SELECT * FROM osoba");

                if ($v && $v->num_rows > 0) {
                    // Cyklus pro výpis všech řádků
                    while ($pole = $v->fetch_assoc()) {
                        echo "<div class='table-row'>";
                        echo "<div class='table-cell id'>" . htmlspecialchars($pole['id']) . "</div>";
                        echo "<div class='table-cell'>" . htmlspecialchars($pole['jmeno']) . "</div>";
                        echo "<div class='table-cell'>" . htmlspecialchars($pole['prijmeni']) . "</div>";
                        echo "<div class='table-cell'>" . htmlspecialchars($pole['povolani']) . "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<div class='table-row'><div class='table-cell'>V tabulce nejsou zatím žádná data.</div></div>";
                }

                // Zavření spojení
                $pripojeni->close();
            ?>
        </div>
    </div>
</body>
</html>
