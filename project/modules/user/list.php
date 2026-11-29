<?php
$users = $pdo->query('SELECT id, nama, email FROM users ORDER BY id DESC')->fetchAll();
?>
<section class="content">
    <h2>Data Pengguna</h2>
    <p><a href="index.php?page=user/add">Tambah Pengguna</a></p>

    <table>
        <thead>
            <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo (int) $u['id']; ?></td>
                <td><?php echo e($u['nama']); ?></td>
                <td><?php echo e($u['email']); ?></td>
                    <td>
                        <a href="index.php?page=user/edit&id=<?php echo (int) $u['id']; ?>">Ubah</a>
                        <form method="post" action="index.php?page=user/delete"
                            style="display:inline;"
                            onsubmit="return confirm('Hapus pengguna ini?');">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="id" value="<?php echo (int) $u['id']; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>