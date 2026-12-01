<?php
require_once 'db.php';
session_start();
$db=getDb("versenyek");

$query = "SELECT 
    z.id,
    z.ev,
    z.nemzet,
    z.nev,
    min(v.hely) as legjobb
    from sportolo z
    left join verseny v on z.id=v.sportolo_id
    where z.ev
    group by z.id, z.ev, z.nemzet, z.nev
    order by z.ev asc





";
$stmt = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
$atmp=$db->prepare("SELECT vnev,hely from verseny Where sportolo_id= ?");
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>Sportolok</h1>
        <p>Szabo Bence, A39HIB</p>
    </header>
    <section><form action="verseny.php" method="post">
        <p>Uj verseny rogzitese:</p>
        <label for="sportolo">Sportolo:</label>
        <select id="sportolo_id" name="sportolo_id" required>

        <?php foreach  ($stmt as $sp):?>
        <option value="<?=htmlspecialchars($sp['id'])?>" >
          <?=htmlspecialchars($sp['nev'])?>
        </option>
        <?php endforeach;?>
        </select>
        <label for="vnev">Megnevezes: </label>
        <input type="text" id="vnev" name="vnev" required>
        <label for="hely">Helyezes: </label>
        <input type="number" id="hely" name="hely" min="1" required>
        <button type="submit">Mentes</button>
        </form>
    </section>
    <section>
         <?php foreach  ($stmt as $sp):?>
        <p>
            Nev: 
<?=htmlspecialchars($sp['nev'])?>
        </p>
        <p>
            Nemzetiseg:
            <?=htmlspecialchars($sp['nemzet'])?>
        </p>
        <p>
            Szuletett:
            <?=htmlspecialchars($sp['ev'])?>
        </p>
        <p>
            Legjobb helyezes:
            <?=htmlspecialchars($sp['legjobb'])?>
        </p>
        <?php
$atmp->execute([$sp['id']]);
$tmp=$atmp->fetchAll(PDO::FETCH_ASSOC);
?>
        <p>
            Versenyek:
        </p>
        <?php if(empty($tmp)):?>
        <p>Nincs verseny</p>
        <?php else:?>
        <?php foreach ($tmp as $ver):?>
        <li>
            <?=htmlspecialchars($ver['vnev'])?> (<?=htmlspecialchars($ver['hely'])?>.hely)
        </li>

        <?php endforeach;?>
        <?php endif;?>
  <?php endforeach;?>
    </section>



</body>
</html>