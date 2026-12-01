<?php

function getDb($dbname){
try {
  $db = new PDO("mysql:host=localhost;dbname=$dbname", "root", "");
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
  return $db;
  
} catch (PDOException $e) {
  die('Hiba: ' . $e->getMessage());
}
exit;
}
?>