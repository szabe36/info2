<?php
require_once 'db.php';
$db=getDb("zoo");
$query="SELECT
    z.id,
    z.nev,
    z.fajta,
    round(avg(e.m)) as atlag
    FROM allat z
    LEFT JOIN etetes e ON z.id=e.allat_id
    WHERE year(e.ev)=2025
    GROUP BY z.id,z.nev,z.fajta
    order by z.nev asc



";
$result=$db->query($query)->fetchAll(PDO::FETCH_ASSOC);
$etet=$db->prepare("SELECT ev,enev,m from etetes where allat_id=?");


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>Allatkert</h1>
        <p>Szabo Bence, A39HIB</p>
    </header>
    <section>
        <?php foreach ($result as $a):?>
        <p><?=htmlspecialchars($a['nev'])?></p>
         <p>Faj: <?=htmlspecialchars($a['fajta'])?></p>
        <p>Atlagos etel mennyiseg:  <?=htmlspecialchars($a['atlag'])?> gramm</p>
        <p>Etetesek:</p>

        <?php 
    $etet->execute([$a['id']]);
    $tmp=$etet->fetchAll(PDO::FETCH_ASSOC);


?>
        <table>
            <tr>
                <th>Datum</th>
                <th>Eledel</th>
                <th>mennyiseg</th>
            
            <?php foreach ($tmp as $d):?>
            </tr>
                        <tr>
                            <th><?=htmlspecialchars($d['ev'])?> </th>
                            <th><?=htmlspecialchars($d['enev'])?></th>
                            <th><?=htmlspecialchars($d['m'])?></th>
                        </tr>
  <?php endforeach; ?>
        </table>
        <?php endforeach; ?>
    </section>
    <section><form action="etetes.php" method="post">
        <h2>Uj etetes rogzitese</h2>
        <p><label for="nev">Allat:</label>
        <select name="nev" id="nev" required>
        <?php foreach ($result as $a):?>
        
        <option value="<?=htmlspecialchars($a['id'])?>"><?=htmlspecialchars($a['nev'])?></option>
       <?php endforeach; ?>
    </select>
    </p>
        <p><label for="enev">Eledel:</label> <input type="text" name="enev" id="enev" required></p>
        <p><label for="m">Mennyiseg (gramm):</label><input type="number" name="m" id="m" required></p>
        <p><button type="submit">Mentes</button></p>
        </form>
    </section>
</body>
</html>