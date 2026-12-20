<?php
$statement = Database::connection()->query('SELECT id, judul, isi, created_at FROM artikel ORDER BY created_at DESC, id DESC');
$articles = $statement->fetchAll();
$articleCount = count($articles);
?>
<section class="hero-panel">
    <div class="hero-copy">
        <p class="eyebrow hero-eyebrow"><span class="status-dot"></span> RUANG CERITA DIGITAL</p>
        <h1>Ide hebat dimulai dari <span>sebuah tulisan.</span></h1>
        <p class="hero-description">Temukan inspirasi, bagikan wawasan, dan simpan cerita terbaikmu dalam satu ruang.</p>
        <div class="hero-actions">
            <?php if (Auth::check()): ?>
                <a class="button" href="<?= e(routeUrl('artikel/tambah')) ?>">Tulis artikel <span aria-hidden="true">↗</span></a>
            <?php else: ?>
                <a class="button" href="<?= e(routeUrl('auth/register')) ?>">Mulai menulis <span aria-hidden="true">↗</span></a>
                <a class="button button-hero-light" href="<?= e(routeUrl('auth/login')) ?>">Login</a>
            <?php endif; ?>
        </div>
        <div class="hero-meta"><span><strong data-article-total><?= $articleCount ?></strong> artikel tersedia</span><span class="meta-divider"></span><span>Ide untuk dibagikan</span></div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="art-orbit orbit-one"></div>
        <div class="art-orbit orbit-two"></div>
        <div class="art-spark spark-one">✦</div><div class="art-spark spark-two">✳</div>
        <div class="art-paper">
            <div class="paper-top"><span></span><span></span><span></span><b>10W</b></div>
            <div class="paper-line line-short"></div><div class="paper-line"></div>
            <div class="paper-title"></div><div class="paper-line"></div><div class="paper-line line-mid"></div>
            <div class="paper-quote"><span>“</span><i></i><i></i></div>
        </div>
        <div class="art-note"><span class="note-icon">✎</span><span><b>Cerita baru</b><small>Siap untuk dibagikan</small></span></div>
    </div>
</section>

<section class="articles-section" data-fetch-articles data-can-edit="<?= Auth::check() ? '1' : '0' ?>" data-edit-url="<?= e(routeUrl('artikel/ubah')) ?>" data-delete-url="<?= e(routeUrl('artikel/hapus')) ?>">
    <div class="section-heading">
        <div><p class="eyebrow">BACA & TEMUKAN</p><h2>Jelajahi artikel</h2></div>
        <span class="article-count" data-article-count><?= $articleCount ?> artikel</span>
        <button class="button button-light button-small" type="button" data-fetch-refresh>Muat ulang via Fetch</button>
    </div>
    <p class="alert alert-success" data-fetch-status role="status" aria-live="polite" hidden></p>
    <section class="card empty-state" data-articles-empty <?= $articles ? 'hidden' : '' ?>>
        <div class="empty-icon">✦</div>
        <h2>Halaman cerita masih kosong</h2>
        <p>Jadilah yang pertama membagikan ide dan inspirasi di sini.</p>
        <?php if (Auth::check()): ?><a class="button" href="<?= e(routeUrl('artikel/tambah')) ?>">Buat artikel pertama</a><?php else: ?><a class="text-link" href="<?= e(routeUrl('auth/register')) ?>">Daftar untuk mulai menulis <span aria-hidden="true">→</span></a><?php endif; ?>
    </section>
    <div class="article-grid" data-article-grid>
        <?php foreach ($articles as $index => $article): ?>
            <article class="card article-card" data-article-id="<?= (int) $article['id'] ?>">
                <div class="article-card-top">
                    <span class="article-category"><span class="category-dot"></span> CERITA & IDE</span>
                    <span class="article-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                </div>
                <p class="article-date"><?= e(date('d M Y', strtotime($article['created_at']))) ?></p>
                <h3><?= e($article['judul']) ?></h3>
                <p class="article-body"><?= nl2br(e($article['isi'])) ?></p>
                <div class="article-card-bottom">
                    <span class="read-label">DIPERBARUI <?= e(date('d M Y', strtotime($article['created_at']))) ?></span>
                    <?php if (Auth::check()): ?>
                        <div class="actions">
                            <a class="button button-light button-small" href="<?= e(routeUrl('artikel/ubah', ['id' => (int) $article['id']])) ?>">Ubah</a>
                            <form method="post" action="<?= e(routeUrl('artikel/hapus')) ?>" data-artikel-delete>
                                <?= Form::csrf() ?>
                                <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
                                <button class="button button-danger button-small" type="submit">Hapus</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <span class="article-arrow" aria-hidden="true">↗</span>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
