<?php
class ProductModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllProducts() {
        $query = $this->db->query("SELECT * FROM products");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addProduct($data) {
        $sql = "INSERT INTO products (user_id, urun_adi, alis_fiyati, stok_miktari) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([1, $data['urun_adi'], $data['alis_fiyati'], $data['stok_miktari']]);
    }

    public function addSale($data) {
        $sql = "INSERT INTO sales (product_id, user_id, satis_fiyati, kargo_gideri, komisyon_gideri) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['product_id'], 1, $data['satis_fiyati'], $data['kargo_gideri'], $data['komisyon_gideri']]);
    }

    public function getSalesWithDetails() {
        $sql = "SELECT s.*, p.urun_adi, p.alis_fiyati, p.stok_miktari,
                (s.satis_fiyati - p.alis_fiyati - s.kargo_gideri - s.komisyon_gideri) as net_kar
                FROM sales s
                JOIN products p ON s.product_id = p.id
                ORDER BY s.satis_tarihi DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSaleById($id) {
        $sql = "SELECT * FROM sales WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateSale($id, $data) {
        $sql = "UPDATE sales SET satis_fiyati = ?, kargo_gideri = ?, komisyon_gideri = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['satis_fiyati'], $data['kargo_gideri'], $data['komisyon_gideri'], $id]);
    }

    public function deleteSale($id) {
        $sql = "DELETE FROM sales WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function deleteProduct($id) {
        $sql = "DELETE FROM products WHERE id  = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function reduceStock($productId): mixed {
    $sql = "UPDATE products SET stok_miktari = stok_miktari - 1 WHERE id = ?";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$productId]);
    }

    public function getProductById($id): mixed {
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]); // sorguyu çalıştırır
        return $stmt->fetch(PDO::FETCH_ASSOC); //veriyi çekip getirir
    }


}