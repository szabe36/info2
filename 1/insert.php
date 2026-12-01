<?php
session_start();

if($_SERVER['reqquest_method']==='Post'){
    require 'db.php';
    $db=getDb();
    $zenekar_id=$_post['zenekar_id'];
    $hely=$_post['hely'];
    $nezok=$_post['nezok'];

header('Location: index.php');
    exit;
}
?>