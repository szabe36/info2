<?php
require_once 'db.php';

$db = getDb();

$sql = "SELECT
            z.id,
            z.nev,
            z.mufaj,
            z.alapitasiev,
            COUNT(k.id) AS koncertszam,
            COALESCE(ROUND(AVG(k.nezok)), 0) AS atlagnezok
        FROM zenekar z 
        LEFT JOIN koncert k ON z.id = k.zenekar_id
        WHERE z.alapitasiev > 1980
        GROUP BY z.id, z.nev, z.mufaj, z.alapitasiev
        ORDER BY z.alapitasiev DESC";

$stmt = $db->query($sql);
$bands = $stmt->fetchAll(PDO::FETCH_ASSOC);
$all_bands_stmt = $db->query("SELECT id, nev FROM zenekar ORDER BY nev ASC");
$all_bands = $all_bands_stmt->fetchAll(PDO::FETCH_ASSOC);
$concert_stmt = $db->prepare("SELECT hely FROM koncert WHERE zenekar_id = ?");
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zenekarok</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Zenekarok</h1>
        <p class="author">Szabó Bence, NEPTUN</p>
    </header>

    <main>
        <section class="form-section">
            <h2>Új koncert felvétele</h2>
            <form action="koncert.php" method="POST">
                <div class="form-row">
                    <label for="zenekar_id">Zenekar:</label>
                    <select name="zenekar_id" id="zenekar_id" required>
                        <option value="">-- Válassz zenekart --</option>
                        <?php foreach ($all_bands as $b): ?>
                            <option value="<?= htmlspecialchars($b['id']) ?>">
                                <?= htmlspecialchars($b['nev']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="hely">Város:</label>
                    <input type="text" name="hely" id="hely" required>
                </div>

                <div class="form-row">
                    <label for="nezok">Nézők (fő):</label>
                    <input type="number" name="nezok" id="nezok" min="1" required>
                </div>

                <div class="form-row">
                    <button type="submit">Mentés</button>
                </div>
            </form>
        </section>

        <!-- Zenekarok listázása -->
        <section class="bands-container">
            <?php if (count($bands) > 0): ?>
                <?php foreach ($bands as $band): ?>
                    <article class="band-card">
                        <h3><?= htmlspecialchars($band['nev']) ?> (<?= htmlspecialchars($band['alapitasiev']) ?>)</h3>
                        <p class="genre">Műfaj: <?= htmlspecialchars($band['mufaj']) ?></p>
                        <p class="stats">
                            <?= (int)$band['koncertszam'] ?> koncert (átlag <?= (int)$band['atlagnezok'] ?> néző)
                        </p>

                        <?php
                        $concert_stmt->execute([$band['id']]);
                        $concerts = $concert_stmt->fetchAll(PDO::FETCH_ASSOC);
                        ?>

                        <?php if (count($concerts) > 0): ?>
                            <ul class="concerts-list">
                                <?php foreach ($concerts as $concert): ?>
                                    <li><?= htmlspecialchars($concert['hely']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="no-concert">Nincs koncert</p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nincs megjeleníthető zenekar.</p>
            <?php endif; ?>
        </section>
    </main>

</body>
</html>