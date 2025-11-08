<?php   

$host = 'db';
$db = 'estudophp';
$user = 'root';
$psw = 'root';

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db",$user,$psw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    #echo "Deu bom, conectou no banco.";
} catch (PDOException $e) {
    die("Erro ao conectar: ". $e->getMessage());
}


?>