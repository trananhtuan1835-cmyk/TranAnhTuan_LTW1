<?php
$host = "localhost";
$port = 3306;
$database = "lab4";
$username = "root";
$password = "";
try{
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối MySQL thành công!";

    $sql ="SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt -> fetchAll(PDO::FETCH_ASSOC);
    print_r($students);
    echo "abc";
}catch(PDOException $e){
    echo "Kết nối MySQL thất bại: " . $e->getMessage();
}finally{
    $stmt=null;
    $conn=null;
}

?>
