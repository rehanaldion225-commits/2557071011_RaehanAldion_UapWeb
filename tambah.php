<?php
require 'koneksi.php';
cek_login();

$pesan = '';
$d = ['kode_alat'=>'','nama_alat'=>'','kategori'=>'','jumlah'=>1,'kondisi'=>'Baik','perlengkapan'=>[],'tanggal_pinjam'=>date('Y-m-d'),'jam_pinjam'=>date('H:i')];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = ambil_input_alat();
    $pesan = validasi_alat($d);
    if ($pesan === '') {
        $perlengkapan = implode(", ", array_intersect($daftar_perlengkapan, $d['perlengkapan']));
        $stmt = $koneksi->prepare("INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssissss', $d['kode_alat'], $d['nama_alat'], $d['kategori'], $d['jumlah'], $d['kondisi'], $perlengkapan, $d['tanggal_pinjam'], $d['jam_pinjam']);
        $stmt->execute();
        set_flash('Data peminjaman berhasil ditambahkan.');
        header('Location: index.php');
        exit;
    }
}

page_head('Tambah Data');
?>
<article class="card kaca sempit" id="tambah" data-nama="TAMBAH DATA">
    <h1 class="judul">TAMBAH DATA</h1>
    <div class="card-body">
        <?php if ($pesan): ?><p class="notif galat"><?= e($pesan) ?></p><?php endif; ?>
        <form method="POST" action="tambah.php">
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
                    <option value="">-- Pilih kategori --</option>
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
            <button type="submit" class="btn">Simpan data</button>
            <a class="btn" href="index.php">Batal</a>
        </form>
    </div>
</article>
<?php page_foot(); ?>
