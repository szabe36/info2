<?php

function getDb($hostname = "localhost", $username = "root", $password = "", $dbname = "zene"): PDO
{
    try {
        $db = new PDO("mysql:host=$hostname;port=3306;dbname=$dbname;charset=utf8mb4", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $db;
    } catch (PDOException $e) {
        echo 'Sikertelen kapcsolódás: ' . $e->getMessage();
        exit;
    }  
}

?>