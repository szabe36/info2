<?php
require 'db.php';
$db=getDb("zene");

$zenekar_id=$_POST['zenekar_id'];
$hely=$_POST['hely'];
$nezo=$_POST['nezo'];
$query="INSERT INTO koncert(zenekar_id,hely,nezo) Values (:zenekar_id,:hely,:nezo)";

$stmt = $db->prepare($query);
$stmt->bindParam(':zenekar_id', $zenekar_id, PDO::PARAM_INT);
$stmt->bindParam(':hely', $hely, PDO::PARAM_STR);
$stmt->bindParam(':nezo', $nezo, PDO::PARAM_INT);
$stmt->execute();

header("Location: index.php");
?>