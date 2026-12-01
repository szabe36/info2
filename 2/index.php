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
        <p>Szabo Bence, A39HIB</p>
    </header>
    <section>
        <h2>Uj koncert felvetle</h2>
        <form action="koncert.php" method="post">
            <div class="row">
                <label for="zenekar_id">Zenekar:</label>
                <select name="zenekar_id" id="zenekar_id" required>
                 <?php foreach ($all_bands as $b): ?>
                            <option value="<?= htmlspecialchars($b['id']) ?>">
                                <?= htmlspecialchars($b['nev']) ?>
                            </option>
                        <?php endforeach; ?>
                </select>
                <label for="hely">Varos:</label>
                <input type="text" name="hely" id="hely" required>
                <label for="nezok">Nezok (fo):</label>
                <input type="number" name="nezok" id="nezok" min="1" required>
                <button type='submit'>Mentes</button>
            </div>



            <section class="bands">
                    <?php foreach ($bands as  $band):?>
                        <article class="bandcard">
                            <h3><?=htmlspecialchars($band['nev'])?> (<?=htmlspecialchars($band['alapitasiev'])?>) </h3>
                            <p class="genre">Mufaj: <?=htmlspecialchars($band['mufaj'])?></p>
                            <p><?=htmlspecialchars($band['koncertszam'])?> koncert (atlag <?=htmlspecialchars($band['atlagnezok'])?>)</p>
                            
                                        <?php
                        $concert_stmt->execute([$band['id']]);
                        $concerts = $concert_stmt->fetchAll(PDO::FETCH_ASSOC);
                        ?>
                            
                            <?php if(count($concerts)>0):?>
                                <ul class="concert-list">

                                    <?php foreach ($concerts as $koncert):?>
                                        <li><?=htmlspecialchars($koncert['hely'])?></li>
                                        <?php endforeach; ?>

                                    </ul>
                            <?php endif; ?>
                        <?php endforeach; ?>






            </section>
        </form>
    </section>
</body>
</html>