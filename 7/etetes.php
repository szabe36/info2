<?php
require 'db.php';
$db=getDb("zoo");

$nev=$_POST['nev'];
$enev=$_POST['enev'];
$m=$_POST['m'];

$query="INSERT INTO etetes(allat_id,enev,m) values (:nev,:enev,:m)";


$stmt = $db->prepare($query);
$stmt->bindParam(':nev', $nev, PDO::PARAM_STR);
$stmt->bindParam(':enev', $enev, PDO::PARAM_STR);
$stmt->bindParam(':m', $m, PDO::PARAM_INT);
$stmt->execute();

header("Location: index.php");
?>