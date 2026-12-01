<?php
// Másold át az adatbázis-kapcsolatot az index.php vagy uj_hir.php elejéről!
// Pl.: require_once 'db.php'; (feltételezve, hogy a $pdo változó tartalmazza a PDO kapcsolatot)

$hiba = '';
$nev = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Szóközök levágása az elejéről és végéről
    $nev = trim($_POST['nev'] ?? '');

    // 1. Validáció: üres / csak szóközökből álló név ellenőrzése
    if ($nev === '') {
        $hiba = 'A rovat neve nem lehet üres, és nem állhat csak szóközökből!';
    } 
    // 2. Validáció: maximum 50 karakter (mb_strlen az ékezetes karakterek miatt)
    elseif (mb_strlen($nev, 'UTF-8') > 50) {
        $hiba = 'A rovat neve legfeljebb 50 karakter hosszú lehet!';
    } 
    else {
        // 3. Validáció: létezik-e már ilyen nevű rovat (SQL injection ellen védett lekérdezés)
        // FIGYELEM: Ellenőrizd a tábla (pl. rovatok) és az oszlop (pl. nev) pontos nevét az adatbázisban!
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM rovatok WHERE nev = :nev');
        $stmt->execute([':nev' => $nev]);
        
        if ($stmt->fetchColumn() > 0) {
            $hiba = 'Már létezik ilyen nevű rovat!';
        } else {
            // Sikeres ellenőrzés után beszúrás prepared statementtel
            $insertStmt = $pdo->prepare('INSERT INTO rovatok (nev) VALUES (:nev)');
            $insertStmt->execute([':nev' => $nev]);

            // Az újonnan beszúrt rovat ID-jának lekérése
            $ujRovatId = $pdo->lastInsertId();

            // Átirányítás az új rovat oldalára (ellenőrizd az index.php-ban, hogy ?rovat=id vagy rovat.php?id= a URL!)
            header('Location: index.php?rovat=' . $ujRovatId);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hírportál - Új rovat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="menu">
        <a href="index.php">Hírportál</a>
        <a href="index.php">Friss hírek</a>
    </nav>

    <main class="tarolo">
        <header class="fejlec">
            <h1>Új rovat</h1>
            <p>Add meg az új rovat nevét.</p>
            <a href="index.php">&larr; Vissza</a>
        </header>

        <?php if ($hiba !== ''): ?>
            <p style="color: red; font-weight: bold;"><?= htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="uj_rovat.php" method="POST">
            <label for="nev">Név</label><br>
            <input 
                type="text" 
                id="nev" 
                name="nev" 
                maxlength="50" 
                required 
                pattern=".*\S+.*" 
                title="A név nem lehet üres és nem állhat csak szóközökből."
                value="<?= htmlspecialchars($nev, ENT_QUOTES, 'UTF-8') ?>"
            ><br><br>
            <button type="submit">Létrehozás</button>
        </form>
    </main>

    <footer class="lablec">
        Hírportál - Informatika 2 minta alkalmazás
    </footer>

</body>
</html>