<?php
class ProductController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function index() {
        return $this->model->getAllProducts();
    }

    public function create() {
    $yol = __DIR__ . '/../views/urun_ekle.php';
    if (file_exists($yol)) {
        require_once $yol;
    } else {
        die("HATA: Görünüm dosyası bulunamadı! Aranan yol: " . $yol);
    }
}
    public function store($postData) {
    // Modeli çağırıp veriyi kaydetmesini söylüyoruz
    $this->model->addProduct($postData);
    // Kayıt bitince ana sayfaya (listeye) gönderiyoruz
    header("Location: index.php?action=liste");
    exit();
}
}