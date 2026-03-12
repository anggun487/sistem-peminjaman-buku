<?php
require __DIR__ . '/../partials/header.php';

$totalLoans = count($loans);
$activeLoans = count(array_filter($loans, static fn ($loan) => $loan['status'] === 'borrowed'));
$returnedLoans = count(array_filter($loans, static fn ($loan) => $loan['status'] === 'returned'));
?>

<section class="mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Total Transaksi</div>
                <div class="metric-value"><?= $totalLoans; ?></div>
                <p class="section-subtitle mt-2">Seluruh riwayat peminjaman yang tercatat di sistem.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Masih Dipinjam</div>
                <div class="metric-value"><?= $activeLoans; ?></div>
                <p class="section-subtitle mt-2">Buku yang belum ditandai kembali oleh admin.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Sudah Kembali</div>
                <div class="metric-value"><?= $returnedLoans; ?></div>
                <p class="section-subtitle mt-2">Pinjaman yang sudah selesai dan tertutup.</p>
            </div>
        </div>
    </div>
</section>

<section class="content-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="section-title mb-1">Timeline Peminjaman</h2>
            <p class="section-subtitle">Setiap transaksi tampil sebagai kartu agar cover buku dan status lebih cepat terbaca.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?module=books" class="btn btn-soft">Katalog Buku</a>
            <a href="index.php?module=loans&action=create" class="btn btn-brand">Pinjam Buku</a>
        </div>
    </div>

    <?php if (empty($loans)): ?>
        <div class="glass-card p-5 text-center">
            <h3 class="section-title mb-2">Belum ada transaksi peminjaman</h3>
            <p class="section-subtitle mb-4">Buka form peminjaman dan pilih buku dari katalog visual.</p>
            <a href="index.php?module=loans&action=create" class="btn btn-brand">Buat Peminjaman</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($loans as $loan): ?>
                <div class="col-lg-6">
                    <article class="loan-card h-100">
                        <?php if (!empty($loan['image'])): ?>
                            <img src="<?= htmlspecialchars($loan['image']); ?>" alt="<?= htmlspecialchars($loan['title']); ?>" class="loan-cover">
                        <?php else: ?>
                            <div class="loan-cover-placeholder">No Cover</div>
                        <?php endif; ?>

                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <h3 class="h4 fw-bold mb-1 text-dark"><?= htmlspecialchars($loan['title']); ?></h3>
                                    <p class="mb-0 text-secondary">Peminjam: <strong><?= htmlspecialchars($loan['borrower_name']); ?></strong></p>
                                </div>
                                <span class="status-pill <?= htmlspecialchars($loan['status']); ?>">
                                    <?= htmlspecialchars($loan['status'] === 'returned' ? 'Dikembalikan' : 'Dipinjam'); ?>
                                </span>
                            </div>

                            <div class="book-meta mb-4">
                                <span class="meta-chip">Pinjam: <?= htmlspecialchars($loan['loan_date']); ?></span>
                                <span class="meta-chip">Kembali: <?= htmlspecialchars($loan['return_date'] ?: '-'); ?></span>
                            </div>

                            <?php if ($loan['status'] === 'borrowed'): ?>
                                <a href="index.php?module=loans&action=return&id=<?= $loan['id']; ?>" class="btn btn-brand w-100" onclick="return confirm('Tandai buku ini sebagai sudah dikembalikan?');">Tandai Sudah Dikembalikan</a>
                            <?php else: ?>
                                <div class="text-center py-2 text-success fw-bold">Transaksi selesai</div>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
