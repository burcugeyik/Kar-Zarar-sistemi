<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../app/models/ProductModel.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';

$productModel = new ProductModel($db);
$productController = new ProductController($productModel);

$action = isset($_GET['action']) ? $_GET['action'] : 'liste';

// Eğer liste sayfasındaysak satışları çekelim
if ($action == 'liste') {
    $sales = $productModel->getSalesWithDetails();
} 
// Eğer ürünler sayfasındaysak (yeni sayfamız) tüm ürünleri çekelim
elseif ($action == 'urunler') {
    $products = $productModel->getAllProducts();
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kar Zarar Takip Sistemi</title>
    <style>
        :root { --primary: #4a90e2; --success: #2ecc71; --danger: #e74c3c; --dark: #2c3e50; }
        body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        background-color: #f4f7f6; 
        margin: 0; 
        padding: 20px; 
        color: var(--dark); 
        }

        .container { 
        max-width: 1000px; 
        margin: auto; 
        background: white; 
        padding: 30px; 
        border-radius: 12px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.08); 
        }

        h1, h3 { 
        text-align: center; 
        color: var(--dark); 
        }

        .nav-bar { 
        display: flex; 
        justify-content: center; 
        gap: 15px; 
        margin-bottom: 30px; 
        }

        
        .btn { 
            padding: 10px 20px; 
            border-radius: 6px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: 0.3s; 
            display: inline-block; 
            border: none; /* Kenarlık varsa kaldırır */
            cursor: pointer;
        }

        .btn-add { 
        background: var(--primary); 
        color: white; 
        }

        .btn-sale {
         background: var(--success); 
         color: white; 
        }

        .btn-edit {
            background-color: #2c3e50 !important; 
            color: black !important;
        }

        /* Sil Butonu İçin Eksik Olan Kısım */
        .btn-danger {
            background-color: #e74c3c !important; 
            color: white !important;
        }

        /* Butonlara tıklandığında veya üzerine gelindiğinde güzel görünmesi için */
        .btn:active {
            transform: scale(0.95);
        }

        /* Düzenle butonu koyu renk kalsın ama yazı rengi beyaz olsun */
        
        .btn:hover { 
        opacity: 0.8; 
        transform: translateY(-2px); 
        }

        table {
         width: 100%; 
         border-collapse: collapse;
          margin-top: 20px; 
        }

        th { 
        background: #f8f9fa; 
        padding: 15px; 
        border-bottom: 2px solid #eee; 
        text-align: left; 
        }

        td { 
        padding: 15px; 
        border-bottom: 1px solid #eee; 
        }

        .badge { 
        padding: 5px 10px; 
        border-radius: 4px; 
        font-weight: bold; 
        }

        .badge-profit { 
        background: #d4edda; 
        color: var(--success); 
        }

        .badge-loss { 
        background: #f8d7da; 
        color: var(--danger); 
        }

        .summary-card { 
        background: var(--dark); 
        color: white; 
        padding: 20px; 
        border-radius: 8px; 
        text-align: center; 
        margin-top: 20px; 
        }

        input, select { 
        width: 100%; 
        padding: 10px; 
        margin: 10px 0;
        border: 1px solid #ddd; 
        border-radius: 4px;
        }

        .menu {
            margin-bottom: 20px;
        }

        .menu ul {
            display: flex;
            justify-content: center;
            list-style: none;
        }

        .menu li {
            margin: 0 15px;
        }

        .menu a {
            text-decoration: none;
            color: var(--dark);
            font-weight: bold;
        }

        .menu a:hover {
            color: var(--primary);
        }

        .menu a.active {
            color: #e91e63;
            transition: 0.3s;
        }
    
    
    
    </style>
</head>
<body>



<div class="menu">
    <ul>
        <li><a href="index.php?action=liste" class="<?= ($action == 'liste') ? 'active' : '' ?>">Satış Geçmişi</a></li>
        <li><a href="index.php?action=urunler" class="<?= ($action == 'urunler') ? 'active' : '' ?>">Ürünlerim</a></li>
        <li><a href="index.php?action=ekle" class="<?= ($action == 'ekle') ? 'active' : '' ?>">Yeni Ürün</a></li>
        <li><a href="index.php?action=satis_yap" class="<?= ($action == 'satis_yap') ? 'active' : '' ?>">Satış Yap</a></li>
    </ul>
</div>


<div class="container">
    <?php
    if ($action == 'ekle') {
        $productController->create();
    } elseif ($action == 'kaydet') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') { $productController->store($_POST); }
    } elseif ($action == 'satis_yap') {
        $products = $productController->index();
        require_once __DIR__ . '/../app/views/satis_ekle.php';
    } elseif ($action == 'urunler'){
        $products = $productModel->getAllProducts(); //fonksiyon çağırıyoruz
        require_once __DIR__ . '/../app/views/urun_listesi.php'; // urun listesi dosyası
    } elseif ($action =='urun_duzenle'){
        $product = $productModel->getProductById($_GET['id']); //ürünü bulmak için id kullanıyoruz
        require_once __DIR__ . '/../app/views/urun_duzenle.php'; //ürün bulunduktan sonra görünüm için
    } elseif ($action == 'satis_kaydet') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productId = $_POST['product_id']; //ürün kimliği alıyoruz
            $urun = $productModel->getProductById($productId); //ürünün durumunu sorguluyoruz
            if ($urun['stok_miktari'] > 0){
            $productModel->addSale($_POST); // Önce satışı kaydediyoruz
            $productModel->reduceStock($_POST['product_id']); // ürünün stoğunu 1 düşürüyoruz
            header("Location: index.php?action=liste");
            exit();
            } else {
                echo "<script>alert('Hata: Bu ürünün stoğu bulunmuyor!'); window.location.href='index.php?action=satis_yap';</script>";
                exit();
            }
        }
    } elseif ($action == 'satis_duzenle') {
        $id = $_GET['id'];
        $sale = $productModel->getSaleById($id);
        require_once __DIR__ . '/../app/views/satis_duzenle.php';
    } elseif ($action == 'satis_guncelle') {
        $id = $_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productModel->updateSale($id, $_POST);
            header("Location: index.php?action=liste");
            exit();
        }
    } elseif ($action == 'satis_sil') {
        $id = $_GET['id'];
        $productModel->deleteSale($id);
        header("Location: index.php?action=liste"); // 'Liste' yerine 'liste' yaptık
        exit();
    } else {
    $sales = $productModel->getSalesWithDetails();
    $toplamKar = 0;
    require_once __DIR__ . '/../app/views/satis_listesi.php';
} 
?>
        
    
</div>

</body>
</html>