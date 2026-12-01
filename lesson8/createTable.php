<?php


$host = "localhost";
$db = "host";
$user = "root";
$pass = " ";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db",$user, $pass);
    $sql = "CREATE TABLE users (id Int(6) Not null auto_increment, PRIMARY KEY;
    username VARCHAR(30)NOT NULL,
    pass VARCHAR(50)NOT NULL)";
    
    $pdo->exec($sql);

    echo "table created succesfully";
}catch(Exception $e) {
    echo "Error creating this table: " . $e->getMessage();
}



?>