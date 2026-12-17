<?php
require 'db.php'; cek_login();
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $items = [];
    foreach ($_POST['barang'] as $i => $id) {
        $q = (int)$_POST['qty'][$i];
        if ($id && $q > 0) $items[$id] = ($items[$id] ?? 0) + $q;
    }
    if (!$items) { $pesan = 'Pilih minimal satu barang.'; }
    else {
        $db->begin_transaction();
        try {
            $total = 0; $rows = [];
            foreach ($items as $id => $q) {
                $b = $db->query("SELECT * FROM barang WHERE id=" . (int)$id . " FOR UPDATE")->fetch_assoc();
                if (!$b || $b['stok'] < $q) throw new Exception("Stok " . ($b['nama'] ?? 'barang') . " tidak cukup.");
                $rows[] = [$id, $q, $b['harga'] * $q]; $total += $b['harga'] * $q;
            }
            $st = $db->prepare("INSERT INTO transaksi (total,metode) VALUES (?,?)");
            $st->bind_param('is', $total, $_POST['metode']); $st->execute();
            $tid = $db->insert_id;
            foreach ($rows as [$id, $q, $sub]) {
                $db->query("INSERT INTO detail_transaksi (transaksi_id,barang_id,jumlah,subtotal) VALUES ($tid,$id,$q,$sub)");
                $db->query("UPDATE barang SET stok = stok - $q WHERE id=$id");
            }
            $db->commit();
            header('Location: transaksi.php?ok=1'); exit;
        } catch (Exception $e) { $db->rollback(); $pesan = $e->getMessage(); }
    }
}
$judul = 'Riwayat Transaksi';
include 'header.php';
$brg = $db->query("SELECT * FROM barang WHERE stok > 0 ORDER BY nama")->fetch_all(MYSQLI_ASSOC);
$riwayat = $db->query("SELECT t.*, GROUP_CONCAT(CONCAT(b.nama,' x',d.jumlah) SEPARATOR ', ') item
  FROM transaksi t JOIN detail_transaksi d ON d.transaksi_id=t.id JOIN barang b ON b.id=d.barang_id
  GROUP BY t.id ORDER BY t.tanggal DESC");
?>
<?php if ($pesan): ?><div class="alert"><?= h($pesan) ?></div><?php endif; ?>
<?php if (isset($_GET['ok'])): ?><div class="alert ok">Transaksi berhasil dicatat.</div><?php endif; ?>
<div class="card">
  <h3>Catat Penjualan Baru</h3>
  <form method="post">
    <?php for ($i = 0; $i < 3; $i++): ?>
    <div class="row">
      <select name="barang[]"><option value="">-- pilih barang --</option>
        <?php foreach ($brg as $b): ?><option value="<?= $b['id'] ?>"><?= h($b['nama']) ?> (<?= rp($b['harga']) ?>, stok <?= $b['stok'] ?>)</option><?php endforeach; ?>
      </select>
      <input type="number" name="qty[]" value="1" min="1" class="sm">
    </div>
    <?php endfor; ?>
    <div class="row">
      <select name="metode"><option>Tunai</option><option>QRIS</option><option>Transfer</option></select>
      <button class="btn">Simpan Transaksi</button>
    </div>
  </form>
</div>
<div class="card">
  <h3>Riwayat Pembayaran</h3>
  <table>
    <tr><th>#</th><th>Tanggal</th><th>Barang</th><th>Metode</th><th>Total</th></tr>
    <?php while ($t = $riwayat->fetch_assoc()): ?>
    <tr><td><?= $t['id'] ?></td><td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td><td><?= h($t['item']) ?></td><td><?= h($t['metode']) ?></td><td><?= rp($t['total']) ?></td></tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include 'footer.php'; ?>
