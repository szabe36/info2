<?php
require_once 'db.php';
$db=getDb("zene");

$query="SELECT
    z.id,
    z.nev,
    z.mufaj,
    z.ev,
    round(avg(k.nezo)) as atlag,
    count(k.zenekar_id) as ossz
    FROM zenekar z
    LEFT JOIN koncert k ON k.zenekar_id=z.id
    where z.ev > 1980
    group by z.id, z.nev, z.mufaj, z.ev
    order by z.ev desc
";

$result = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

$tmp=$db->prepare("SELECT hely, nezo from koncert where zenekar_id=? ");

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
    <h1>Zenekarok</h1>
    <p>Szabo Bence, A39HIB</p>
</header>
<section>
    <form action="koncert.php" method="post">
    <h2>Uj koncert felvetele</h2>
    <label for="nev">Zenekar: </label>
    <select name="zenekar_id" id="zenekar_id">
    <?php foreach ($result as $ze):?>
        <option value="<?=htmlspecialchars($ze['id'])?>">
            <?=htmlspecialchars($ze['nev'])?>
        </option>
        <?php endforeach;?>
    </select>
    <label for="varos">Varos:</label>
    <input type="text" id="hely" name="hely" required>
    <label for="nezo">Nezok: (fo)</label>
    <input type="number" id="nezo" name="nezo" min="1" required>
    <button type="submit">Mentes</button>
    </form>
</section>
<section>
     <?php foreach ($result as $ze):?>
    <h2><?=htmlspecialchars($ze['nev'])?> (<?=htmlspecialchars($ze['ev'])?>)</h2>
    <p>Mufaj: <?=htmlspecialchars($ze['mufaj'])?></p>

   <?php
   $tmp->execute([$ze['id']]);
    $koncertek=$tmp->fetchAll(PDO::FETCH_ASSOC);
   ?>


    <?php if(empty($koncertek)):?>
            <p>0 koncert (atlag 0 nezo)</p>
    <p>Ninc skoncert</p>
         <?php else:?>
    <p><?=htmlspecialchars($ze['ossz'])?> koncert (atlag <?=htmlspecialchars($ze['atlag'])?> atlag nezo)</p>
            <?php foreach ($koncertek as $k):?>

    <li><?=htmlspecialchars($k['hely'])?></li>
         <?php endforeach;?>
    <?php endif;?>
     <?php endforeach;?>
    
</section>

    
</body>
</html>