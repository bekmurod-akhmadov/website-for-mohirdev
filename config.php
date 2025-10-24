<?php
//$host = "MySQL-5.7";   // MySQL server manzili
//$dbname = "mohirdev"; // Baza nomi
//$username = "root";    // MySQL foydalanuvchi nomi
//$password = "";        // MySQL parol (bo‘sh bo‘lishi mumkin)
//
//try {
//    // DSN (Data Source Name)
//    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";
//
//    // PDO obyektini yaratish
//    $pdo = new PDO($dsn, $username, $password);
//
//    // Error rejimini Exceptionga o‘rnatish
//    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//
//} catch (PDOException $e) {
//    echo "❌ Ulanishda xatolik: " . $e->getMessage();die();
//}



$host = "MySQL-5.7"; // yoki "localhost"
$username = "root";
$password = "";
$dbname = "mohirdev";

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Xatolik: " . $e->getMessage();
}

