<?php
require 'koneksi.php';
cek_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT kode_alat, nama_alat FROM peminjaman WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();
if (!$d) { set_flash('Data tidak ditemukan.'); header('Location: index.php'); exit; }

// Konfirmasi: data baru dihapus setelah pengguna menekan "Ya, hapus"
if (($_GET['konfirmasi'] ?? '') === 'ya') {
    $del = $koneksi->prepare("DELETE FROM peminjaman WHERE id = ?");
    $del->bind_param('i', $id);
    $del->execute();
    set_flash('Data ' . $d['kode_alat'] . ' berhasil dihapus.');
    header('Location: index.php');
    exit;
}

page_head('Hapus Data');
?>
<article class="card kaca sempit" id="hapus" data-nama="KONFIRMASI HAPUS">
    <h1 class="judul">HAPUS DATA?</h1>
    <div class="card-body">
        <p>Anda akan menghapus <strong><?= e($d['kode_alat']) ?></strong> — <?= e($d['nama_alat']) ?>. Tindakan ini tidak dapat dibatalkan.</p>
        <p>
            <a class="btn bahaya" href="hapus.php?id=<?= $id ?>&amp;konfirmasi=ya">Ya, hapus</a>
            <a class="btn" href="index.php">Batal</a>
        </p>
    </div>
</article>
<?php page_foot(); ?>
