<?php
require 'koneksi.php';
cek_login();

$q   = trim($_GET['q'] ?? '');
$kat = $_GET['kategori'] ?? '';
$kon = $_GET['kondisi'] ?? '';

$where = []; $tipe = ''; $param = [];
if ($q !== '') { $where[] = "(nama_alat LIKE ? OR kode_alat LIKE ?)"; $tipe .= 'ss'; $like = "%$q%"; $param[] = $like; $param[] = $like; }
if ($kat !== '') { $where[] = "kategori = ?"; $tipe .= 's'; $param[] = $kat; }
if ($kon !== '') { $where[] = "kondisi = ?";  $tipe .= 's'; $param[] = $kon; }

$sql = "SELECT * FROM peminjaman" . ($where ? " WHERE " . implode(' AND ', $where) : "") . " ORDER BY tanggal_pinjam DESC, jam_pinjam DESC, id DESC";
$stmt = $koneksi->prepare($sql);
if ($param) { $stmt->bind_param($tipe, ...$param); }
$stmt->execute();
$hasil = $stmt->get_result();
$flash = ambil_flash();

page_head('Data Peminjaman');
?>
<article class="card kaca" id="data" data-nama="DATA PEMINJAMAN">
    <h1 class="judul">DATA PEMINJAMAN</h1>
    <div class="card-body">
        <?php if ($flash): ?><p class="notif ok"><?= e($flash) ?></p><?php endif; ?>
        <form method="GET" action="index.php" class="filter">
            <input type="hidden" name="q" value="<?= e($q) ?>">
            <select name="kategori" aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                <?php foreach ($daftar_kategori as $k): ?>
                <option value="<?= e($k) ?>" <?= $kat === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="kondisi" aria-label="Filter kondisi">
                <option value="">Semua kondisi</option>
                <?php foreach ($daftar_kondisi as $k): ?>
                <option value="<?= e($k) ?>" <?= $kon === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Terapkan filter</button>
            <a class="btn" href="index.php">Reset</a>
        </form>
        <?php if ($q !== ''): ?><p class="kecil">Hasil pencarian: &ldquo;<?= e($q) ?>&rdquo;</p><?php endif; ?>
        <table>
            <thead><tr><th>No</th><th>Kode</th><th>Alat</th><th>Kategori</th><th>Jml</th><th>Kondisi</th><th>Perlengkapan</th><th>Waktu</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if ($hasil->num_rows === 0): ?>
                <tr><td colspan="9">Data tidak ditemukan. Ubah filter atau tambah data baru.</td></tr>
            <?php endif; ?>
            <?php while ($b = $hasil->fetch_assoc()): ?>
                <tr>
                    <td><?= nomor_urut() ?></td>
                    <td><?= e($b['kode_alat']) ?></td>
                    <td><?= e($b['nama_alat']) ?></td>
                    <td><?= e($b['kategori']) ?></td>
                    <td><?= (int)$b['jumlah'] ?></td>
                    <td><?= e($b['kondisi']) ?></td>
                    <td><?= e($b['perlengkapan']) ?></td>
                    <td><?= date('d/m/Y', strtotime($b['tanggal_pinjam'])) ?> <?= substr($b['jam_pinjam'], 0, 5) ?></td>
                    <td><a href="edit.php?id=<?= (int)$b['id'] ?>">Edit</a> | <a href="hapus.php?id=<?= (int)$b['id'] ?>">Hapus</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</article>
<?php page_foot(); ?>
