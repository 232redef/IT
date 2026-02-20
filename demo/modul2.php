<?php

$username = "root";
$password = "";
$dsn = "mysql:host=localhost;dbname=demoEKZ;charset=utf8mb4";

try{
    $pdo = new PDO($dsn, $username, $password,[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);


//Чтение Json
$json = file_get_contents(__DIR__."/Заказчики.json");
$data = json_decode($json, true);

if(!$data){
    throw new Exception("Ошибка чтения Json");
}

$sql=$pdo->prepare("
            REPLACE INTO customers (ID, name, inn, addres, phone, salesman, buyer)
            VALUES (:ID, :name, :inn, :addres, :phone, :salesman, :buyer)
");

foreach($data as $row){
    $sql->execute([
        ":ID"=> $row["id"],
        ":name"=> $row["name"],
        ":inn"=> $row["inn"] ,
        ":addres"=> $row["addres"],
        ":phone"=> $row["phone"],
        ":salesman"=> $row["salesman"] ? 1 : 0,
        ":buyer"=> $row["buyer"] ? 1 : 0,
    ]);
}

echo "Импортировано".count($data)." записей.\n";

}catch(Exception $e){
    echo "Ошибка: ".$e->getMessage();
}
?>