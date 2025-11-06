<?php
try {
    $host = "127.0.0.1";         
    $dbname = "u273111811_ego";    
    $username = "u273111811_e"; 
    $password = "Nevereat99$";  

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
}
?>
