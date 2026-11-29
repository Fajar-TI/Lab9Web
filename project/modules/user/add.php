<?php
$errors = [];
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        http_response_code(400);
        $errors[] = 'Token keamanan tidak    valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $nama  = trim((string) ($_POST['nama'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        if ($nama === '' || mb_strlen($nama) > 100) {
            $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if (!validasiEmail($email)) {
            $errors[] = 'Format email tidak valid.';
        }

        if (!$errors) {
            $stmt = $pdo->prepare('INSERT INTO users (nama, email) VALUES (:nama, :email)');
            $stmt->execute([':nama' => $nama, ':email' => $email]);
            header('Location: index.php?page=user/list');
            exit;
        }
    }
}
?>
<section class="content">
    <h2>Tambah Pengguna</h2>

    <?php foreach ($errors as $err): ?>
        <p style="color:#b71c1c;"><?php echo e($err); ?></p>
    <?php endforeach; ?>

    <form method="post" action="index.php?page=user/add">
        <?php echo csrfField(); ?>

        <label for="nama">Nama</label><br>
        <input type="text" id="nama" name="nama" value="<?php echo e($nama); ?>" required><br><br>

        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required><br><br>

        <button type="submit">Simpan</button>
        <a href="index.php?page=user/list">Batal</a>
    </form>
</section>