<?php require __DIR__ . '/../partials/header.php'; ?>

<section class="row g-4">
    <div class="col-lg-8">
        <div class="form-panel p-4 p-lg-5">
            <div class="mb-4">
                <h2 class="section-title mb-1">Form Peminjaman Buku</h2>
                <p class="section-subtitle">Pilih buku langsung dari kartu visual agar cover dan detail judul terlihat jelas sebelum dipinjam.</p>
            </div>

            <form action="index.php?module=loans&action=store" method="post">
                <div class="mb-4">
                    <label class="form-label fw-semibold d-block mb-3">Pilih Buku</label>
                    <div class="row g-3">
                        <?php if (empty($books)): ?>
                            <div class="col-12">
                                <div class="alert alert-warning mb-0">Belum ada data buku yang bisa dipinjam.</div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($books as $book): ?>
                                <div class="col-md-6">
                                    <label class="selection-card h-100 d-block p-3">
                                        <div class="d-flex gap-3">
                                            <input class="form-check-input mt-1" type="radio" name="book_id" value="<?= $book['id']; ?>" required>
                                            <div class="flex-shrink-0">
                                                <?php if (!empty($book['image'])): ?>
                                                    <img src="<?= htmlspecialchars($book['image']); ?>" alt="<?= htmlspecialchars($book['title']); ?>" class="img-thumbnail rounded-4" style="width: 88px; height: 124px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="book-cover-placeholder rounded-4" style="width: 88px; height: 124px;">No Cover</div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <h5 class="card-title mb-1"><?= htmlspecialchars($book['title']); ?></h5>
                                                <p class="mb-2 text-secondary"><?= htmlspecialchars($book['author']); ?></p>
                                                <span class="meta-chip">Tahun <?= htmlspecialchars($book['year']); ?></span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="borrower_name" class="form-label fw-semibold">Nama Peminjam</label>
                        <input type="text" class="form-control fancy-input" id="borrower_name" name="borrower_name" required>
                    </div>

                    <div class="col-md-5">
                        <label for="loan_date" class="form-label fw-semibold">Tanggal Pinjam</label>
                        <input type="date" class="form-control fancy-input" id="loan_date" name="loan_date" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-brand">Simpan Peminjaman</button>
                    <a href="index.php?module=loans" class="btn btn-soft">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="glass-card p-4 p-lg-5 h-100">
            <span class="hero-badge text-bg-light text-dark">Panduan</span>
            <h3 class="section-title mt-3 mb-3">Alur cepat peminjaman</h3>
            <div class="d-grid gap-3">
                <div class="glass-card p-3">
                    <div class="metric-label mb-1">1. Pilih Buku</div>
                    <p class="section-subtitle">Klik kartu buku yang ingin dipinjam. Cover membantu memastikan judul yang benar.</p>
                </div>
                <div class="glass-card p-3">
                    <div class="metric-label mb-1">2. Isi Data</div>
                    <p class="section-subtitle">Masukkan nama peminjam dan tanggal pinjam sesuai transaksi.</p>
                </div>
                <div class="glass-card p-3">
                    <div class="metric-label mb-1">3. Pantau Status</div>
                    <p class="section-subtitle">Setelah buku kembali, tandai transaksi pada halaman timeline peminjaman.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
