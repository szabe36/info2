<?php
function getDb($dbname, $hostname = "localhost", $port = 3306, $username = "root", $password = ""): PDO{
try {
  $db = new PDO("mysql:host=localhost;dbname=$dbname", "root", "");
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  return $db;

  
} catch (PDOException $e) {
  die('Hiba: ' . $e->getMessage());
}}

