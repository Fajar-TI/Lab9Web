<?php
// Hanya menerima POST. Membuka URL ini lewat GET tidak menghapus apa pun.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<section class="content"><h2>Metode tidak diizinkan</h2>'
       . '<p>Penghapusan data hanya dapat dilakukan lewat tombol Hapus.</p>'
       . '<a href="index.php?page=user/list">Kembali ke daftar</a></section>';
    return;
}

if (!csrfValid()) {
    http_response_code(400);
    echo '<section class="content"><h2>Permintaan tidak valid</h2>'
       . '<p>Token keamanan salah. Data tidak dihapus.</p>'
       . '<a href="index.php?page=user/list">Kembali ke daftar</a></section>';
    return;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id !== false) {
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

header('Location: index.php?page=user/list');
exit;   