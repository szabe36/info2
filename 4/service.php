<?php

require 'db.php';
$db=getDb("autok");

$auto_id=$_POST['auto_id'];
$koltseg=$_POST['koltseg'];
$leiras=$_POST['leiras'];

if(empty($auto_id)||empty($koltseg)||empty($leiras)) {
    die('Hiba');
}


$query = "INSERT INTO szerviz (auto_id, leiras, koltseg) VALUES (:auto_id, :leiras, :koltseg)";
$stmt = $db->prepare($query);
$stmt->bindParam(':auto_id', $auto_id, PDO::PARAM_INT);
$stmt->bindParam(':koltseg', $koltseg, PDO::PARAM_INT);
$stmt->bindParam(':leiras', $leiras, PDO::PARAM_STR);
$stmt->execute();

header("Location: index.php");
exit;
?>