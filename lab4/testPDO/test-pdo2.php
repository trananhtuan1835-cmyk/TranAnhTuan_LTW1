<!-- <?php 
print_r(PDO::getAvailableDrivers());
?>  -->
<?php 
$database = __DIR__ . "/data/student_db.sqlite"; 
 
try { 
    $dsn = "sqlite:$database"; 
    $conn = new PDO($dsn); 
    $conn->setAttribute(PDO::ATTR_ERRMODE, 
PDO::ERRMODE_EXCEPTION); 
 
    echo "Kết nối SQLite thành công"; 
} catch (PDOException $e) { 
    echo "Lỗi: " . $e->getMessage(); 
} finally { 
    $conn = null; 
} 
?>