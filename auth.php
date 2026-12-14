<?php
require 'koneksi.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }

$pesan = ''; $sukses = '';
$aksi = $_POST['aksi'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($aksi === 'register') {
        $email = trim($_POST['email'] ?? '');
        if ($nama === '' || $email === '' || $password === '') {
            $pesan = 'Semua kolom wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = 'Format email tidak valid.';
        } elseif (strlen($password) < 6) {
            $pesan = 'Password minimal 6 karakter.';
        } else {
            $cek = $koneksi->prepare("SELECT id FROM users WHERE nama = ?");
            $cek->bind_param('s', $nama);
            $cek->execute();
            $cek->store_result();
            if ($cek->num_rows > 0) {
                $pesan = 'Nama pengguna sudah terdaftar.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $koneksi->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
                $ins->bind_param('sss', $nama, $email, $hash);
                $ins->execute();
                $sukses = 'Registrasi berhasil. Silakan login.';
            }
        }
    } elseif ($aksi === 'login') {
        if ($nama === '' || $password === '') {
            $pesan = 'Nama dan password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $pesan = 'Password minimal 6 karakter.';
        } else {
            $stmt = $koneksi->prepare("SELECT id, nama, password FROM users WHERE nama = ?");
            $stmt->bind_param('s', $nama);
            $stmt->execute();
            $stmt->bind_result($uid, $unama, $uhash);
            if ($stmt->fetch() && password_verify($password, $uhash)) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $uid;
                $_SESSION['nama']    = $unama;
                header('Location: dashboard.php');
                exit;
            }
            $pesan = 'Nama atau password salah.';
        }
    }
}

// Tab aktif: Registrasi hanya jika registrasi gagal; selain itu Login
$tab_reg = ($aksi === 'register' && $pesan !== '');

page_head('Login & Registrasi', true);
?>
<article class="card kaca kartu-auth">
    <img class="logo-auth" src="assets/logo-unila.png" alt="Logo Universitas Lampung" width="64" height="64">
    <p class="subjudul">Sistem Peminjaman Inventaris Laboratorium</p>

    <div class="tabs" role="tablist" aria-label="Pilih Login atau Registrasi">
        <button type="button" class="tab<?= $tab_reg ? '' : ' aktif' ?>" role="tab" data-panel="login" aria-selected="<?= $tab_reg ? 'false' : 'true' ?>">Login</button>
        <button type="button" class="tab<?= $tab_reg ? ' aktif' : '' ?>" role="tab" data-panel="registrasi" aria-selected="<?= $tab_reg ? 'true' : 'false' ?>">Registrasi</button>
    </div>

    <section class="panel<?= $tab_reg ? '' : ' aktif' ?>" id="login">
        <h2 class="judul">LOGIN</h2>
        <?php if ($pesan && $aksi === 'login'): ?><p class="notif galat"><?= e($pesan) ?></p><?php endif; ?>
        <?php if ($sukses): ?><p class="notif ok"><?= e($sukses) ?></p><?php endif; ?>
        <form method="POST" action="auth.php">
            <input type="hidden" name="aksi" value="login">
            <fieldset>
                <legend>Masuk Asisten Lab</legend>
                <label for="l-nama">Nama</label>
                <input type="text" id="l-nama" name="nama" required>
                <label for="l-pw">Password</label>
                <input type="password" id="l-pw" name="password" minlength="6" required>
            </fieldset>
            <button type="submit" class="btn penuh">Masuk</button>
        </form>
        <p class="kecil">Akun uji: <code>Asisten Lab</code> / <code>password</code>.<br>Belum punya akun? <a href="#registrasi">Daftar di sini</a>.</p>
    </section>

    <section class="panel<?= $tab_reg ? ' aktif' : '' ?>" id="registrasi">
        <h2 class="judul">REGISTRASI</h2>
        <?php if ($pesan && $aksi === 'register'): ?><p class="notif galat"><?= e($pesan) ?></p><?php endif; ?>
        <form method="POST" action="auth.php">
            <input type="hidden" name="aksi" value="register">
            <fieldset>
                <legend>Akun Baru</legend>
                <label for="r-nama">Nama</label>
                <input type="text" id="r-nama" name="nama" maxlength="50" required>
                <label for="r-email">Email</label>
                <input type="email" id="r-email" name="email" required>
                <label for="r-pw">Password (min. 6 karakter)</label>
                <input type="password" id="r-pw" name="password" minlength="6" required>
            </fieldset>
            <button type="submit" class="btn penuh">Daftar</button>
        </form>
        <p class="kecil">Sudah punya akun? <a href="#login">Masuk di sini</a>.</p>
    </section>
</article>
<?php page_foot(); ?>
