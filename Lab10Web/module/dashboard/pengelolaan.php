<?php
$users = Database::connection()->query('SELECT id, nama, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
?>
<section class="page-heading">
    <div><p class="eyebrow">Khusus admin</p><h1>Pengelolaan pengguna</h1><p class="muted">Daftar akun dan role yang terdaftar.</p></div>
</section>
<section class="card table-card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th></tr></thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr><td><?= e($user['nama']) ?></td><td><?= e($user['email']) ?></td><td><span class="role-badge"><?= e($user['role']) ?></span></td><td><?= e(date('d M Y', strtotime($user['created_at']))) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$users): ?><tr><td colspan="4">Belum ada pengguna.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
