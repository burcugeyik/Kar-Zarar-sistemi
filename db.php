<?php
$host = "localhost";
$db_name = "kar_zarar_db"; // Oluşturduğumuz veritabanı adı
$username = "root";        // XAMPP varsayılan kullanıcı adı
$password = "";            // XAMPP varsayılan şifre (genelde boştur)

try {
    // PDO ile bağlantı kuruyoruz
    $db = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    
    // Hata raporlamasını açıyoruz (Geliştirme aşamasında hataları görmek için önemli)
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // Bağlantı başarısız olursa hatayı ekrana basar
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>