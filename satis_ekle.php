<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Satış Yap</title>
</head>
<body>
    <h2>💰 Yeni Satış Kaydı</h2>
    <form action="index.php?action=satis_kaydet" method="POST">
        <label>Satılan Ürün:</label><br>
        <select name="product_id" required>
            <?php foreach($products as $p): ?>
                <option value="<?= $p['id'] ?>"><?= $p['urun_adi'] ?> (Alış: <?= $p['alis_fiyati'] ?> TL)</option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Satış Fiyatı:</label><br>
        <input type="number" step="0.01" name="satis_fiyati" required><br><br>

        <label>Kargo Gideri:</label><br>
        <input type="number" step="0.01" name="kargo_gideri" value="0"><br><br>

        <label>Komisyon Gideri:</label><br>
        <input type="number" step="0.01" name="komisyon_gideri" value="0"><br><br>

        <button type="submit">Satışı Onayla</button>
    </form>
    <br>
    <a href="index.php">İptal ve Geri Dön</a>
</body>
</html>