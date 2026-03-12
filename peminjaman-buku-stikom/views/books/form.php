<?php require __DIR__ . '/../partials/header.php'; ?>

<section class="row g-4 align-items-start">
    <div class="col-lg-5">
        <div class="glass-card p-4 p-lg-5 h-100">
            <span class="hero-badge text-bg-light text-dark">Editor Buku</span>
            <h2 class="section-title mt-3 mb-3"><?= htmlspecialchars($pageTitle); ?></h2>
            <p class="section-subtitle mb-4">Lengkapi informasi buku dan tambahkan cover agar tampilan katalog serta halaman borrower terasa lebih hidup.</p>

            <?php if (!empty($book['image'])): ?>
                <img src="<?= htmlspecialchars($book['image']); ?>" alt="<?= htmlspecialchars($book['title'] ?? 'Buku'); ?>" class="img-fluid rounded-4 shadow-sm mb-3" style="max-height: 360px; object-fit: cover;">
            <?php else: ?>
                <div class="book-cover-placeholder rounded-4 mb-3" style="height: 360px;">Preview Cover</div>
            <?php endif; ?>

            <div class="book-meta">
                <span class="meta-chip">Format: JPG/PNG/WEBP</span>
                <span class="meta-chip">Ukuran max 2MB</span>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="form-panel p-4 p-lg-5">
            <form action="<?= htmlspecialchars($formAction); ?>" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="title" class="form-label fw-semibold">Judul Buku</label>
                        <input type="text" class="form-control fancy-input" id="title" name="title" value="<?= htmlspecialchars($book['title'] ?? ''); ?>" required>
                    </div>

                    <div class="col-md-7">
                        <label for="author" class="form-label fw-semibold">Penulis</label>
                        <input type="text" class="form-control fancy-input" id="author" name="author" value="<?= htmlspecialchars($book['author'] ?? ''); ?>" required>
                    </div>

                    <div class="col-md-5">
                        <label for="year" class="form-label fw-semibold">Tahun Terbit</label>
                        <input type="number" class="form-control fancy-input" id="year" name="year" value="<?= htmlspecialchars($book['year'] ?? ''); ?>" required>
                    </div>

                    <div class="col-12">
                        <label for="image" class="form-label fw-semibold">Upload Gambar Buku</label>
                        <input type="file" class="form-control fancy-file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Gunakan cover vertikal agar hasil kartu katalog terlihat lebih rapi.</div>
                    </div>

                    <?php if (!empty($book['image'])): ?>
                        <div class="col-12">
                            <div class="glass-card p-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                    <label class="form-check-label" for="remove_image">Hapus gambar saat ini jika ingin mengganti tampilan cover.</label>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-brand">Simpan Buku</button>
                    <a href="index.php?module=books" class="btn btn-soft">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
