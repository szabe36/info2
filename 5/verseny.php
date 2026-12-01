<?php
require 'db.php';
$db=getDb("versenyek");
$vnev=$_POST['vnev'];
$hely=$_POST['hely'];
$sportolo_id=$_POST['sportolo_id'];

$query="INSERT INTO verseny (vnev,hely,sportolo_id) values (:vnev,:hely,:sportolo_id)";

$stmt = $db->prepare($query);
$stmt->bindParam(':vnev', $vnev, PDO::PARAM_STR);
$stmt->bindParam(':hely', $hely, PDO::PARAM_INT);
$stmt->bindParam(':sportolo_id', $sportolo_id, PDO::PARAM_INT);
$stmt->execute();

header("Location: index.php");
?>