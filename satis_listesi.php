<h1>📊 Kar/Zarar Paneli</h1>
        <div class="nav-bar">
            <a href="index.php?action=ekle" class="btn btn-add">➕ Ürün Ekle</a>
            <a href="index.php?action=satis_yap" class="btn btn-sale">💰 Satış Yap</a>
        </div>

        <h3>Satış Geçmişi</h3>

        <?php $toplamKar = 0; ?>

        <table>
            <thead>
                <tr>
                    <th>Ürün Adı</th>
                    <th>Kalan Stok</th>
                    <th>Alış</th>
                    <th>Satış</th>
                    <th>Gider</th>
                    <th>Net Kar</th>
                    <th>İşlem</th> 
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sales)): ?>
                    <tr><td colspan="6" style="text-align:center;">Henüz bir satış yapılmadı.</td></tr>
                <?php else: ?>
                    <?php foreach ($sales as $s): 
                        $gider = $s['kargo_gideri'] + $s['komisyon_gideri'];
                        $toplamKar += $s['net_kar'];
                        $statusClass = $s['net_kar'] >= 0 ? 'badge-profit' : 'badge-loss';
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($s['urun_adi']) ?></strong></td>
                        <td><?= $s['stok_miktari'] ?> Adet</td>
                        <td><?= number_format($s['alis_fiyati'], 2) ?> TL</td>
                        <td><?= number_format($s['satis_fiyati'], 2) ?> TL</td>
                        <td><?= number_format($gider, 2) ?> TL</td>
                        <td><span class="badge <?= $statusClass ?>"><?= number_format($s['net_kar'], 2) ?> TL</span></td>
                        <td>
                            <a href="index.php?action=satis_duzenle&id=<?= $s['id'] ?>" class="btn" style="background:var(--primary); padding:5px 10px; font-size:12px; color:white;">✏️ Düzenle</a>
                            <a href="index.php?action=satis_sil&id=<?= $s['id'] ?>" class="btn" style="background:var(--danger); padding:5px 10px; font-size:12px; color:white;" onclick="return confirm('Bu satışı silmek istediğinize emin misiniz?')">🗑️ Sil</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="summary-card">
            <h2>Toplam Net Kar: <?= number_format($toplamKar, 2) ?> TL</h2>
        </div>