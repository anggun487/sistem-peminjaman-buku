<?php
require __DIR__ . '/../partials/header.php';

$totalBooks = count($books);
$booksWithImages = count(array_filter($books, static fn ($book) => !empty($book['image'])));
$latestYear = !empty($books) ? max(array_map(static fn ($book) => (int) $book['year'], $books)) : '-';
?>

<section class="mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Total Buku</div>
                <div class="metric-value"><?= $totalBooks; ?></div>
                <p class="section-subtitle mt-2">Seluruh koleksi yang sudah tercatat dalam katalog.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Buku Dengan Cover</div>
                <div class="metric-value"><?= $booksWithImages; ?></div>
                <p class="section-subtitle mt-2">Judul yang sudah memiliki gambar untuk tampilan borrower.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Tahun Terbaru</div>
                <div class="metric-value"><?= htmlspecialchars((string) $latestYear); ?></div>
                <p class="section-subtitle mt-2">Indikasi cepat untuk melihat koleksi edisi terbaru.</p>
            </div>
        </div>
    </div>
</section>

<section class="content-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="section-title mb-1">Katalog Buku Visual</h2>
            <p class="section-subtitle">Tampilan berbasis kartu untuk memudahkan admin memindai cover, detail, dan aksi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?module=loans" class="btn btn-soft">Lihat Peminjaman</a>
            <a href="index.php?module=books&action=create" class="btn btn-brand">Tambah Buku</a>
        </div>
    </div>

    <?php if (empty($books)): ?>
        <div class="glass-card p-5 text-center">
            <h3 class="section-title mb-2">Belum ada data buku</h3>
            <p class="section-subtitle mb-4">Mulai isi katalog dengan judul, penulis, tahun, dan cover buku.</p>
            <a href="index.php?module=books&action=create" class="btn btn-brand">Input Buku Pertama</a>
        </div>
    <?php else: ?>
        <div class="book-grid">
            <?php foreach ($books as $book): ?>
                <article class="book-card">
                    <?php if (!empty($book['image'])): ?>
                        <img src="<?= htmlspecialchars($book['image']); ?>" alt="<?= htmlspecialchars($book['title']); ?>" class="book-cover">
                    <?php else: ?>
                        <div class="book-cover-placeholder">No Cover</div>
                    <?php endif; ?>

                    <div class="p-4">
                        <div class="book-meta mb-3">
                            <span class="meta-chip">ID #<?= (int) $book['id']; ?></span>
                            <span class="meta-chip">Tahun <?= htmlspecialchars($book['year']); ?></span>
                        </div>

                        <h3 class="h4 fw-bold mb-2 text-dark"><?= htmlspecialchars($book['title']); ?></h3>
                        <p class="mb-4 text-secondary">Ditulis oleh <strong><?= htmlspecialchars($book['author']); ?></strong></p>

                        <div class="d-flex gap-2">
                            <a href="index.php?module=books&action=edit&id=<?= $book['id']; ?>" class="btn btn-soft flex-fill">Edit</a>
                            <a href="index.php?module=books&action=delete&id=<?= $book['id']; ?>" class="btn btn-danger flex-fill" onclick="return confirm('Hapus data buku ini?');">Hapus</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
