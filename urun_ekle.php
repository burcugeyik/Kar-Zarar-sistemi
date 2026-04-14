<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Ürün Ekle</title>
</head>
<body>
    <h2>📦 Yeni Ürün Ekle</h2>
    <form action="index.php?action=kaydet" method="POST">
        <div>
            <label>Ürün Adı:</label><br>
            <input type="text" name="urun_adi" required>
        </div><br>
        <div>
            <label>Alış Fiyatı:</label><br>
            <input type="number" step="0.01" name="alis_fiyati" required>
        </div><br>
        <div>
            <label>Stok Miktarı:</label><br>
            <input type="number" name="stok_miktari" required>
        </div><br>
        <button type="submit">Kaydet</button>
    </form>
    <br>
    <a href="index.php">Geri Dön</a>
</body>
</html>