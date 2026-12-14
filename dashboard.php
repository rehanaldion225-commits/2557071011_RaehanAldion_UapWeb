<?php
require 'koneksi.php';
cek_login();

$jenis     = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM peminjaman"))[0];
$unit      = hitung_total_unit();
$kalibrasi = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM peminjaman WHERE kondisi = 'Perlu Kalibrasi'"))[0];
$terbaru   = mysqli_query($koneksi, "SELECT kode_alat, nama_alat, jumlah, kondisi FROM peminjaman ORDER BY id DESC LIMIT 5");

page_head('Dashboard', false, true);
?>
<article class="card kaca setengah" id="statistik" data-nama="STATISTIK">
    <h1 class="judul">STATISTIK</h1>
    <div class="card-body">
        <p>Halo, <strong><?= e($_SESSION['nama']) ?></strong>. Ringkasan inventaris <?= e(NAMA_LAB) ?>.</p>
        <div class="grid-stat">
            <div class="stat"><span class="badge"><?= $jenis ?></span><h3>Jenis Alat</h3></div>
            <div class="stat"><span class="badge"><?= $unit ?></span><h3>Total Unit</h3></div>
            <div class="stat"><span class="badge"><?= $kalibrasi ?></span><h3>Perlu Kalibrasi</h3></div>
        </div>
        <aside>
            <h3>Kategori Alat</h3>
            <ul class="kategori">
                <?php foreach ($daftar_kategori as $k): ?><li><?= e($k) ?></li><?php endforeach; ?>
            </ul>
        </aside>
    </div>
</article>

<article class="card kaca setengah" id="jadwal" data-nama="JADWAL PIKET">
    <h1 class="judul">JADWAL PIKET</h1>
    <div class="card-body">
        <table>
            <thead>
                <tr><th rowspan="2">Hari</th><th colspan="2">Petugas Piket</th></tr>
                <tr><th>Pagi (08.00–12.00)</th><th>Siang (13.00–16.00)</th></tr>
            </thead>
            <tbody>
                <tr><td>Senin</td><td>Asisten A</td><td>Asisten B</td></tr>
                <tr><td>Selasa</td><td>Asisten C</td><td>Asisten A</td></tr>
                <tr><td>Rabu</td><td>Asisten B</td><td>Asisten C</td></tr>
                <tr><td>Kamis</td><td>Asisten A</td><td>Asisten C</td></tr>
                <tr><td>Jumat</td><td colspan="2">Inventarisasi &amp; kalibrasi alat (seluruh asisten)</td></tr>
            </tbody>
        </table>
    </div>
</article>

<article class="card kaca" id="peminjaman" data-nama="DATA PEMINJAMAN">
    <h1 class="judul">DATA PEMINJAMAN</h1>
    <div class="card-body">
        <table>
            <thead><tr><th>No</th><th>Kode</th><th>Alat</th><th>Jml</th><th>Kondisi</th></tr></thead>
            <tbody>
            <?php while ($b = mysqli_fetch_assoc($terbaru)): ?>
                <tr><td><?= nomor_urut() ?></td><td><?= e($b['kode_alat']) ?></td><td><?= e($b['nama_alat']) ?></td><td><?= (int)$b['jumlah'] ?></td><td><?= e($b['kondisi']) ?></td></tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <p><a class="btn" href="index.php">Lihat semua data</a> <a class="btn" href="tambah.php">Tambah data</a></p>
    </div>
</article>

<article class="card kaca" id="tata-tertib" data-nama="TATA TERTIB">
    <h1 class="judul">TATA TERTIB</h1>
    <div class="card-body">
        <div class="aturan-box">
            <ol>
                <li>Peminjam wajib membawa kartu mahasiswa.</li>
                <li>Periksa kondisi alat sebelum dibawa.</li>
                <li>Isi data peminjaman pada SIM-LAB.</li>
            </ol>
        </div>
        <div class="aturan-box">
            <ol start="4">
                <li>Dilarang memindahtangankan alat.</li>
                <li>Kerusakan menjadi tanggung jawab peminjam.</li>
                <li>Kembalikan alat lengkap dengan perlengkapannya.</li>
            </ol>
        </div>
        <div class="clear"></div>
    </div>
</article>
<?php page_foot(); ?>
