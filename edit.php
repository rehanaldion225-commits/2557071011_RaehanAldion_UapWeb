<?php
require 'koneksi.php';
cek_login();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM peminjaman WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();
if (!$d) { set_flash('Data tidak ditemukan.'); header('Location: index.php'); exit; }
$d['perlengkapan'] = array_map('trim', explode(',', $d['perlengkapan']));
$d['jam_pinjam']   = substr($d['jam_pinjam'], 0, 5);

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = ambil_input_alat();
    $pesan = validasi_alat($d);
    if ($pesan === '') {
        $perlengkapan = implode(", ", array_intersect($daftar_perlengkapan, $d['perlengkapan']));
        $up = $koneksi->prepare("UPDATE peminjaman SET kode_alat=?, nama_alat=?, kategori=?, jumlah=?, kondisi=?, perlengkapan=?, tanggal_pinjam=?, jam_pinjam=? WHERE id=?");
        $up->bind_param('sssissssi', $d['kode_alat'], $d['nama_alat'], $d['kategori'], $d['jumlah'], $d['kondisi'], $perlengkapan, $d['tanggal_pinjam'], $d['jam_pinjam'], $id);
        $up->execute();
        set_flash('Data peminjaman berhasil diperbarui.');
        header('Location: index.php');
        exit;
    }
}

page_head('Edit Data');
?>
<article class="card kaca sempit" id="edit" data-nama="EDIT DATA">
    <h1 class="judul">EDIT DATA</h1>
    <div class="card-body">
        <?php if ($pesan): ?><p class="notif galat"><?= e($pesan) ?></p><?php endif; ?>
        <form method="POST" action="edit.php">
            <input type="hidden" name="id" value="<?= $id ?>">
            <fieldset>
                <legend>Data Alat</legend>
                <label for="kode">Kode alat</label>
                <input type="text" id="kode" name="kode_alat" list="daftar-kode" maxlength="20" value="<?= e($d['kode_alat']) ?>" required>
                <datalist id="daftar-kode">
                    <?php foreach ($daftar_kode as $k): ?><option value="<?= e($k) ?>"><?php endforeach; ?>
                </datalist>
                <label for="nama">Nama alat</label>
                <input type="text" id="nama" name="nama_alat" maxlength="100" value="<?= e($d['nama_alat']) ?>" required>
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <?php foreach ($daftar_kategori as $k): ?>
                    <option value="<?= e($k) ?>" <?= $d['kategori'] === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="jumlah">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" min="1" value="<?= (int)$d['jumlah'] ?>" required>
            </fieldset>
            <fieldset>
                <legend>Kondisi &amp; Perlengkapan</legend>
                <div class="pilihan">
                    <?php foreach ($daftar_kondisi as $k): ?>
                    <label><input type="radio" name="kondisi" value="<?= e($k) ?>" <?= $d['kondisi'] === $k ? 'checked' : '' ?> required> <?= e($k) ?></label>
                    <?php endforeach; ?>
                </div>
                <div class="pilihan">
                    <?php foreach ($daftar_perlengkapan as $p): ?>
                    <label><input type="checkbox" name="perlengkapan[]" value="<?= e($p) ?>" <?= in_array($p, $d['perlengkapan'], true) ? 'checked' : '' ?>> <?= e($p) ?></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <fieldset>
                <legend>Waktu Peminjaman</legend>
                <label for="tgl">Tanggal pinjam</label>
                <input type="date" id="tgl" name="tanggal_pinjam" value="<?= e($d['tanggal_pinjam']) ?>" required>
                <label for="jam">Jam pinjam</label>
                <input type="time" id="jam" name="jam_pinjam" value="<?= e($d['jam_pinjam']) ?>" required>
            </fieldset>
            <button type="submit" class="btn">Perbarui data</button>
            <a class="btn" href="index.php">Batal</a>
        </form>
    </div>
</article>
<?php page_foot(); ?>
