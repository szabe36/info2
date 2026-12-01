<?php
require 'db.php';
$db=getDb();

if (empty($zenekar_id) || empty($hely) || !is_numeric($nezok) || $nezok <= 0) {
        die('Hiba: Minden mezőt helyesen kell kitölteni!');
    }

$zenekar_id=$_POST['zenekar_id'];
$hely=$_POST['hely'];
$nezok=$_POST['nezok'];

$statement=$db->prepare("INSERT INTO koncert (zenekar_id,hely,nezok) Values (:zenekar_id, :hely,:nezok)");
$statement->bindParam('zenekar_id',$zenekar_id,PDO::PARAM_INT);
$statement->bindParam(':hely',$hely,PDO::PARAM_STR);
$statement->bindParam(':nezok',$nezok,PDO::PARAM_INT);
$statement->execute();

header('Location: index.php');
exit;
?>