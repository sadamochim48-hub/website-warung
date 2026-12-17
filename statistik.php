<?php
$judul = 'Statistik Penjualan';
include 'header.php';
$res = $db->query("SELECT b.nama, SUM(d.jumlah) terjual, SUM(d.subtotal) omzet
  FROM detail_transaksi d JOIN barang b ON b.id=d.barang_id GROUP BY b.id ORDER BY terjual DESC");
$rows = $res->fetch_all(MYSQLI_ASSOC);
$tot = $db->query("SELECT COUNT(*) n, COALESCE(SUM(total),0) s FROM transaksi")->fetch_assoc();
?>
<div class="stats">
  <div class="card stat"><span>Total Transaksi</span><b><?= $tot['n'] ?></b></div>
  <div class="card stat"><span>Total Pendapatan</span><b><?= rp($tot['s']) ?></b></div>
  <div class="card stat"><span>Barang Terlaris</span><b><?= h($rows[0]['nama'] ?? '-') ?></b></div>
</div>
<div class="card">
  <h3>Barang Paling Laku Terjual</h3>
  <?php if ($rows): ?><canvas id="grafik" height="110"></canvas><?php else: ?><p>Belum ada data penjualan.</p><?php endif; ?>
</div>
<div class="card">
  <table>
    <tr><th>Peringkat</th><th>Barang</th><th>Jumlah Terjual</th><th>Omzet</th></tr>
    <?php foreach ($rows as $i => $r): ?>
    <tr><td><?= $i + 1 ?></td><td><?= h($r['nama']) ?></td><td><?= $r['terjual'] ?></td><td><?= rp($r['omzet']) ?></td></tr>
    <?php endforeach; ?>
  </table>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const d = <?= json_encode($rows) ?>;
if (d.length) new Chart(document.getElementById('grafik'), {
  type: 'bar',
  data: { labels: d.map(x => x.nama), datasets: [{ label: 'Jumlah terjual', data: d.map(x => +x.terjual), backgroundColor: '#2f855a' }] },
  options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>
<?php include 'footer.php'; ?>
