<h1>📦 Ürün Stok Takibi</h1>
    <table class="container">
    <thead>
        <tr>
            
            <th>Ürün Adı</th>
            <th>Alış Fiyatı</th>
            <th>Stok Durumu</th>
            <th>Düzenle</th>
            <th>Sil</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['urun_adi']) ?></td>
        <td><?= number_format($p['alis_fiyati'], 2) ?> TL</td>
        <td>
            <span class="badge <?= ($p['stok_miktari'] < 5) ? 'badge-loss' : 'badge-profit' ?>">
                <?= $p['stok_miktari'] ?> Adet 
                <?= ($p['stok_miktari'] < 5) ? '⚠️ Kritik!' : '✅ Yeterli' ?>
            </span>
        </td>
        <td>
            <a href="index.php?action=urun_duzenle&id=<?= $p['id'] ?>" class="btn btn-edit">✏️ Düzenle</a>
        </td>
        <td>
            <a href="index.php?action=urun_sil&id=<?= $p['id'] ?>" 
               class="btn" 
               style="background-color: #e74c3c; color: white;" 
               onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')">
               🗑️ SİL
            </a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>



