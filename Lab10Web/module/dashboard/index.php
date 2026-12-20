<?php $user = Auth::user(); ?>
<section class="card profile-card">
    <p class="eyebrow">Dashboard</p><h1>Profil saya</h1>
    <p class="muted">Informasi akun dari sesi login saat ini.</p>
    <dl class="profile-list">
        <div><dt>Nama</dt><dd><?= e($user['nama'] ?? '') ?></dd></div>
        <div><dt>Email</dt><dd><?= e($user['email'] ?? '') ?></dd></div>
        <div><dt>Role</dt><dd><span class="role-badge"><?= e($user['role'] ?? '') ?></span></dd></div>
    </dl>
</section>
