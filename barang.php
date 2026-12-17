<?php
require 'db.php'; cek_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['aksi'] === 'tambah_barang') {
        $st = $db->prepare("INSERT INTO barang (nama,harga,stok) VALUES (?,?,?)");
        $st->bind_param('sii', $_POST['nama'], $_POST['harga'], $_POST['stok']);
        $st->execute();
    } elseif ($_POST['aksi'] === 'stok') {
        $jml = max(1, (int)$_POST['jumlah']);
        $sql = $_POST['op'] === 'tambah'
            ? "UPDATE barang SET stok = stok + ? WHERE id=?"
            : "UPDATE barang SET stok = GREATEST(stok - ?, 0) WHERE id=?";
        $st = $db->prepare($sql);
        $st->bind_param('ii', $jml, $_POST['id']);
        $st->execute();
    }
    header('Location: barang.php'); exit;
}
$judul = 'Daftar Barang';
include 'header.php';
$data = $db->query("SELECT * FROM barang ORDER BY nama");
?>
<div class="card">
  <h3>Tambah Barang Baru</h3>
  <form method="post" class="row">
    <input type="hidden" name="aksi" value="tambah_barang">
    <input name="nama" placeholder="Nama barang" required>
    <input type="number" name="harga" placeholder="Harga (Rp)" min="0" required>
    <input type="number" name="stok" placeholder="Stok awal" min="0" value="0" required>
    <button class="btn">Simpan</button>
  </form>
</div>
<div class="card">
  <h3>Stok Barang</h3>
  <table>
    <tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Restock / Kurangi Stok</th></tr>
    <?php while ($b = $data->fetch_assoc()): ?>
    <tr>
      <td><?= h($b['nama']) ?></td>
      <td><?= rp($b['harga']) ?></td>
      <td><span class="badge <?= $b['stok'] <= 5 ? 'low' : '' ?>"><?= $b['stok'] ?></span></td>
      <td>
        <form method="post" class="row">
          <input type="hidden" name="aksi" value="stok"><input type="hidden" name="id" value="<?= $b['id'] ?>">
          <input type="number" name="jumlah" value="1" min="1" class="sm">
          <button name="op" value="tambah" class="btn green">+ Tambah</button>
          <button name="op" value="kurang" class="btn red">− Kurangi</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include 'footer.php'; ?>
