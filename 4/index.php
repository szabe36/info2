<?php
require_once 'db.php';
session_start();
$db=getDb("autok");

$sql="SELECT
    z.id,
    z.marka,
    z.tip,
    z.ev,
    sum(s.koltseg) as osszkoltseg
From auto z
Left join szerviz s on z.id=s.auto_id
Where z.ev > 2010
GROUP BY z.id, z.marka, z.tip, z.ev
order by z.ev asc";
$autok=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$szervizektmp=$db->prepare("SELECT leiras from szerviz Where auto_id= ?");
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
        <h1>Autoszerviz</h1>
        <p>Szabo Bence, A39HIB</p>
    </header>

    <section>
        <table>
            <th></th>
            <tr>
                <th>
                    <p>Auto</p>
                </th>
                <th>
                    <p>Evjarat</p>
                </th>
                <th>
                    Elvegzett munkak
                </th>
                <th>osszes koltseg</th>
            </tr>
            <?php foreach ($autok as $a):?>
                <tr>
                    <th> <p><?=htmlspecialchars($a['marka'])?>  <?=htmlspecialchars($a['tip'])?> </p> </th>
                  <th> <p><?=htmlspecialchars($a['ev'])?></p></th>

                    <?php 
                    $szervizektmp->execute([$a['id']]);
                    $szervizek=$szervizektmp->fetchAll(PDO::FETCH_ASSOC);

                    ?>

                  <th>

                <?php if(!empty($szervizek)):?>
                                    <?php foreach ($szervizek as $sz):?>

                    <a><?=htmlspecialchars($sz['leiras'])?>, </a>


                        <?php endforeach?>
                <?php else:?>
                    Nem volt
                <?php endif; ?>
                
                 </th>
                 <th>
                    <a>
                <?php if($a['osszkoltseg']>0):?>
                <?=htmlspecialchars($a['osszkoltseg'])?>
                <?php else:?>
                    0 
                <?php endif; ?>
                Ft
                </a>
                 </th>

                

        
                <?php endforeach ?>

        
        </table>
        <table>
            <tr>
            <th>Uj szerviz munka felvitele</th>
            </tr>
            <form action="service.php" method="post">
            <tr>
                <th>
                
            <label for='auto'>Auto kivalasztasa</label>
            <select id="auto_id" name="auto_id" required>
                                           <?php foreach ($autok as $aut):?>
            <option value="<?=htmlspecialchars($aut['id'])?>">
                            <?=htmlspecialchars($aut['marka'])?>
                            <?=htmlspecialchars($aut['tip'])?>
                     
                    </option>
                       <?php endforeach;?>
                </select>
                </th>
            </tr>
            <tr>
                <th>
                <LAbel>Megnevezes:</LAbel>
                <input type="text" id="leiras" name="leiras" required>
                </th>
            </tr>
            <tr>
                <th>
                <LAbel>Koltseg:</LAbel>
                <input type="number" id="koltseg" name="koltseg" min="1" required>
                   <LAbel> Ft</LAbel>
                </th>
            </tr>
            <tr>
                <th>
                    <button type="submit">Mentes</button>
                </th>
            </tr>
                                           </form>
        </table>

    </section>

</body>
</html>