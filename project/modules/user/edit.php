<?php
$idInput = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null);
$id = filter_var($idInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$user = null;
if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, nama, email FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $user = $stmt->fetch();
}

if (!$user) {
    http_response_code(404);
    echo '<section class="content"><h2>Data tidak ditemukan</h2>'
       . '<a href="index.php?page=user/list">Kembali ke daftar</a></section>';
    return;
}

$errors = [];
$nama = $user['nama'];
$email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        http_response_code(400);
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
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
            $stmt = $pdo->prepare('UPDATE users SET nama = :nama, email = :email WHERE id = :id');
            $stmt->execute([':nama' => $nama, ':email' => $email, ':id' => $id]);
            header('Location: index.php?page=user/list');
            exit;
        }
    }
}
?>
<section class="content">
    <h2>Ubah Pengguna</h2>

    <?php foreach ($errors as $err): ?>
        <p style="color:#b71c1c;"><?php echo e($err); ?></p>
    <?php endforeach; ?>

    <form method="post" action="index.php?page=user/edit&id=<?php echo (int) $id; ?>">
        <?php echo csrfField(); ?>
        <input type="hidden" name="id" value="<?php echo (int) $id; ?>">

        <label for="nama">Nama</label><br>
        <input type="text" id="nama" name="nama" value="<?php echo e($nama); ?>" required><br><br>

        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required><br><br>

        <button type="submit">Perbarui</button>
        <a href="index.php?page=user/list">Batal</a>
    </form>
</section>