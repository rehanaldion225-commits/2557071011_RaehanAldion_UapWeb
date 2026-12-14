<?php
// koneksi.php — konfigurasi, konstanta, array, fungsi bersama & kerangka halaman
if (session_status() === PHP_SESSION_NONE) { session_start(); }

define('NAMA_LAB', 'Unila Digital Lab — SIM-LAB');

$daftar_kategori     = ['Multimedia', 'Jaringan', 'Elektronika', 'Komputer', 'Lainnya'];
$daftar_kondisi      = ['Baik', 'Perlu Kalibrasi'];
$daftar_perlengkapan = ['Kabel Power', 'Tas/Case', 'Manual Book'];
$daftar_kode         = ['LAB-PRJ-01', 'LAB-RTR-02', 'LAB-KBL-03', 'LAB-MLT-04'];

$koneksi = mysqli_connect('localhost',
 'root', '12345',
 'db_uap_simlab');
if (!$koneksi) { die('Koneksi database gagal: ' . mysqli_connect_error()); }
mysqli_set_charset($koneksi, 'utf8mb4');

// Fungsi 1 — GLOBAL scope: memakai $koneksi dari luar fungsi
function hitung_total_unit() {
    global $koneksi;
    $r = mysqli_query($koneksi, "SELECT COALESCE(SUM(jumlah),0) AS total FROM peminjaman");
    $b = mysqli_fetch_assoc($r);
    return (int)$b['total'];
}

// Fungsi 2 — STATIC scope: nomor urut otomatis, nilai tersimpan antar pemanggilan
function nomor_urut() {
    static $n = 0;
    return ++$n;
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function cek_login() {
    if (empty($_SESSION['user_id'])) { header('Location: auth.php'); exit; }
}

function set_flash($t) { $_SESSION['flash'] = $t; }
function ambil_flash() {
    if (!empty($_SESSION['flash'])) { $t = $_SESSION['flash']; unset($_SESSION['flash']); return $t; }
    return '';
}

function ambil_input_alat() {
    return [
        'kode_alat'      => trim($_POST['kode_alat'] ?? ''),
        'nama_alat'      => trim($_POST['nama_alat'] ?? ''),
        'kategori'       => $_POST['kategori'] ?? '',
        'jumlah'         => (int)($_POST['jumlah'] ?? 0),
        'kondisi'        => $_POST['kondisi'] ?? '',
        'perlengkapan'   => isset($_POST['perlengkapan']) && is_array($_POST['perlengkapan']) ? $_POST['perlengkapan'] : [],
        'tanggal_pinjam' => $_POST['tanggal_pinjam'] ?? '',
        'jam_pinjam'     => $_POST['jam_pinjam'] ?? '',
    ];
}

function validasi_alat($d) {
    global $daftar_kategori, $daftar_kondisi, $daftar_perlengkapan;
    if ($d['kode_alat'] === '' || $d['nama_alat'] === '' || $d['kategori'] === '' || $d['kondisi'] === '' || $d['tanggal_pinjam'] === '' || $d['jam_pinjam'] === '') {
        return 'Semua kolom wajib diisi.';
    }
    if (strlen($d['kode_alat']) > 20 || strlen($d['nama_alat']) > 100) { return 'Kode maksimal 20 karakter dan nama maksimal 100 karakter.'; }
    if (!in_array($d['kategori'], $daftar_kategori, true)) { return 'Kategori tidak valid.'; }
    if (!in_array($d['kondisi'], $daftar_kondisi, true)) { return 'Kondisi tidak valid.'; }
    if ($d['jumlah'] < 1) { return 'Jumlah minimal 1 unit.'; }
    if (count(array_intersect($d['perlengkapan'], $daftar_perlengkapan)) < 1) { return 'Pilih minimal satu perlengkapan.'; }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d['tanggal_pinjam'])) { return 'Format tanggal tidak valid.'; }
    return '';
}

// ---------- Kerangka halaman ----------

function page_head($judul, $auth = false, $hero = false) {
    $kelas = $auth ? 'halaman-auth' : 'halaman-app';
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> | <?= e(NAMA_LAB) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $kelas ?>">
<header>
    <div class="atas">
        <a class="brand" href="dashboard.php">
            <img src="assets/logo-unila.png" alt="Logo Universitas Lampung" width="42" height="42">
            <span class="teks-brand">
                <strong>UNIVERSITAS LAMPUNG SIM-LAB</strong>
                <em>Sistem Peminjaman Inventaris Laboratorium</em>
            </span>
        </a>
        <div class="kanan">
            <div class="aksi">
                <?php if (!$auth): ?>
                <a class="tombol-kecil" href="index.php">Cari data</a>
                <a class="tombol-kecil biru" href="logout.php">Keluar</a>
                <?php else: ?>
                <a class="tombol-kecil biru" href="auth.php#login">Masuk</a>
                <?php endif; ?>
            </div>
            <ul class="sosial">
                <li><a class="fb" href="https://www.unila.ac.id" target="_blank" rel="noopener" aria-label="Facebook">f</a></li>
                <li><a class="tw" href="https://www.unila.ac.id" target="_blank" rel="noopener" aria-label="Twitter">t</a></li>
                <li><a class="yt" href="https://www.unila.ac.id" target="_blank" rel="noopener" aria-label="YouTube">&#9654;</a></li>
                <li><a class="ig" href="https://www.unila.ac.id" target="_blank" rel="noopener" aria-label="Instagram">&#9679;</a></li>
                <li><a class="em" href="https://www.unila.ac.id" target="_blank" rel="noopener" aria-label="Email">&#9993;</a></li>
            </ul>
        </div>
    </div>
    <?php if (!$auth): ?>
    <nav class="menu" aria-label="Menu utama">
        <a class="rumah" href="dashboard.php" aria-label="Beranda">&#8962;</a>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="index.php">Data Peminjaman</a></li>
            <li><a href="tambah.php">Tambah Data</a></li>
            <li><a href="dashboard.php#tata-tertib">Tata Tertib</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        <form class="cari" method="GET" action="index.php">
            <input type="search" name="q" placeholder="CARI DATA INVENTARIS..." aria-label="Cari data inventaris">
        </form>
    </nav>
    <?php endif; ?>
</header>
<?php if ($hero): ?>
<section class="hero" id="hero" aria-label="Sorotan SIM-LAB">
    <div class="slide aktif s1"><p class="caption">Sistem Peminjaman Inventaris Lab</p></div>
    <div class="slide s2"><p class="caption">Periksa kondisi alat sebelum dibawa</p></div>
    <div class="slide s3"><p class="caption">Kembalikan alat lengkap dengan perlengkapannya</p></div>
    <img class="hero-logo" src="assets/logo-unila.png" alt="Logo Universitas Lampung" width="150" height="150">
    <button type="button" class="panah kiri" id="hero-prev" aria-label="Slide sebelumnya">&#8249;</button>
    <button type="button" class="panah kanan" id="hero-next" aria-label="Slide berikutnya">&#8250;</button>
    <div class="titik" id="hero-titik"></div>
</section>
<?php endif; ?>
<main>
<div class="ruang">
<section class="stage" id="stage">
<?php
}

function page_foot() {
    ?>
</section>
</div>
</main>
<footer>
    <img class="logo-footer" src="assets/logo-unila.png" alt="Logo Universitas Lampung" width="28" height="28">
    <span>&copy; 2026 <?= e(NAMA_LAB) ?></span>
    <a href="https://www.unila.ac.id" target="_blank" rel="noopener">www.unila.ac.id</a>
</footer>
<script src="app.js"></script>
</body>
</html>
<?php
}
