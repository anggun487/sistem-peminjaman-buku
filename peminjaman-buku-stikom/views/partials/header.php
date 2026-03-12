<?php
$currentModule = $_GET['module'] ?? 'books';
$pageHeadings = [
    'books' => [
        'eyebrow' => 'Dashboard Buku',
        'title' => 'Kelola koleksi perpustakaan dengan tampilan yang lebih hidup.',
        'description' => 'Tambahkan buku, unggah cover, dan lihat katalog dalam format yang lebih visual dan mudah dipindai.',
    ],
    'loans' => [
        'eyebrow' => 'Dashboard Peminjaman',
        'title' => 'Pantau proses peminjaman dan pengembalian dalam satu alur.',
        'description' => 'Pilih buku dari kartu visual, cek status pinjaman, dan selesaikan pengembalian dengan cepat.',
    ],
];
$heroContent = $pageHeadings[$currentModule] ?? $pageHeadings['books'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Peminjaman Buku ITB STIKOM Bali</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-navy: #123458;
            --brand-blue: #1f6feb;
            --brand-cyan: #38bdf8;
            --brand-cream: #fdf7ec;
            --brand-gold: #f4b942;
            --brand-ink: #10233d;
            --surface: rgba(255, 255, 255, 0.78);
            --surface-strong: rgba(255, 255, 255, 0.92);
            --border-soft: rgba(18, 52, 88, 0.12);
            --shadow-soft: 0 24px 60px rgba(16, 35, 61, 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--brand-ink);
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 28%),
                radial-gradient(circle at top right, rgba(244, 185, 66, 0.18), transparent 20%),
                linear-gradient(180deg, #eef6ff 0%, #fffaf1 52%, #f7fbff 100%);
            min-height: 100vh;
        }

        .topbar {
            background: linear-gradient(135deg, rgba(18, 52, 88, 0.96), rgba(31, 111, 235, 0.92));
            box-shadow: 0 18px 40px rgba(18, 52, 88, 0.18);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .nav-pill {
            color: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            padding: 0.6rem 1rem;
            margin-left: 0.5rem;
            transition: all 0.2s ease;
        }

        .nav-pill:hover,
        .nav-pill.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.24);
        }

        .hero-shell {
            position: relative;
            overflow: hidden;
            background: linear-gradient(140deg, rgba(18, 52, 88, 0.96), rgba(31, 111, 235, 0.9) 62%, rgba(56, 189, 248, 0.8));
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 28px;
            box-shadow: var(--shadow-soft);
        }

        .hero-shell::before,
        .hero-shell::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            filter: blur(10px);
        }

        .hero-shell::before {
            width: 240px;
            height: 240px;
            right: -60px;
            top: -60px;
            background: rgba(244, 185, 66, 0.24);
        }

        .hero-shell::after {
            width: 180px;
            height: 180px;
            left: -40px;
            bottom: -50px;
            background: rgba(255, 255, 255, 0.14);
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            font-size: 0.86rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .glass-card,
        .content-card {
            background: var(--surface-strong);
            border: 1px solid var(--border-soft);
            border-radius: 24px;
            box-shadow: var(--shadow-soft);
        }

        .content-card {
            overflow: hidden;
        }

        .metric-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(250, 252, 255, 0.9));
            border: 1px solid rgba(18, 52, 88, 0.08);
            border-radius: 22px;
            padding: 1.2rem;
            height: 100%;
        }

        .metric-label {
            color: #5e7490;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
            color: var(--brand-navy);
        }

        .section-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--brand-navy);
        }

        .section-subtitle {
            color: #60748c;
            margin-bottom: 0;
        }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand-gold), #ff8a3d);
            border: none;
            color: #1f1f1f;
            font-weight: 700;
            box-shadow: 0 12px 24px rgba(244, 185, 66, 0.24);
        }

        .btn-brand:hover {
            color: #111;
            background: linear-gradient(135deg, #ffcb61, #ff9d5b);
        }

        .btn-soft {
            background: rgba(18, 52, 88, 0.06);
            border: 1px solid rgba(18, 52, 88, 0.1);
            color: var(--brand-navy);
            font-weight: 700;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
        }

        .book-card,
        .loan-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(249, 251, 255, 0.94));
            border: 1px solid rgba(18, 52, 88, 0.08);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 36px rgba(16, 35, 61, 0.08);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .book-card:hover,
        .loan-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 22px 42px rgba(16, 35, 61, 0.12);
        }

        .book-cover,
        .loan-cover {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: linear-gradient(135deg, #dbeafe, #fff2cf);
        }

        .book-cover-placeholder,
        .loan-cover-placeholder {
            width: 100%;
            height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(31, 111, 235, 0.12), rgba(244, 185, 66, 0.22));
            color: var(--brand-navy);
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .book-meta,
        .loan-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
        }

        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.75rem;
            border-radius: 999px;
            background: rgba(31, 111, 235, 0.08);
            color: var(--brand-navy);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .fancy-input,
        .fancy-select,
        .fancy-file {
            border-radius: 16px;
            border: 1px solid rgba(18, 52, 88, 0.12);
            padding: 0.85rem 1rem;
            background: rgba(255, 255, 255, 0.88);
        }

        .fancy-input:focus,
        .fancy-select:focus,
        .fancy-file:focus {
            border-color: rgba(31, 111, 235, 0.42);
            box-shadow: 0 0 0 0.25rem rgba(31, 111, 235, 0.12);
        }

        .form-panel {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(248, 251, 255, 0.94));
            border: 1px solid rgba(18, 52, 88, 0.08);
            border-radius: 28px;
            box-shadow: var(--shadow-soft);
        }

        .selection-card {
            cursor: pointer;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(18, 52, 88, 0.08);
            transition: all 0.18s ease;
        }

        .selection-card:hover {
            transform: translateY(-2px);
            border-color: rgba(31, 111, 235, 0.22);
            box-shadow: 0 16px 30px rgba(16, 35, 61, 0.08);
        }

        .selection-card input[type="radio"] {
            accent-color: var(--brand-blue);
            transform: scale(1.15);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.48rem 0.8rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.03em;
        }

        .status-pill.borrowed {
            background: rgba(244, 185, 66, 0.18);
            color: #7b4e00;
        }

        .status-pill.returned {
            background: rgba(17, 153, 106, 0.16);
            color: #0c6b4b;
        }

        .alert {
            border: none;
            border-radius: 18px;
            box-shadow: 0 14px 30px rgba(16, 35, 61, 0.08);
        }

        .footer-note {
            color: #69809c;
            font-size: 0.9rem;
        }

        @media (max-width: 991.98px) {
            .nav-pill {
                margin-left: 0;
                margin-top: 0.6rem;
            }

            .book-cover,
            .loan-cover,
            .book-cover-placeholder,
            .loan-cover-placeholder {
                height: 220px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark topbar py-3">
        <div class="container">
            <a class="navbar-brand" href="index.php">Web Peminjaman Buku ITB STIKOM Bali</a>
            <div class="navbar-nav flex-row flex-wrap">
                <a class="nav-link nav-pill <?= $currentModule === 'books' ? 'active' : ''; ?>" href="index.php?module=books">Data Buku</a>
                <a class="nav-link nav-pill <?= $currentModule === 'loans' ? 'active' : ''; ?>" href="index.php?module=loans">Peminjaman</a>
            </div>
        </div>
    </nav>

    <div class="container py-4 pb-5">
        <section class="hero-shell p-4 p-lg-5 mb-4 text-white">
            <div class="hero-content row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="hero-badge"><?= htmlspecialchars($heroContent['eyebrow']); ?></span>
                    <h1 class="display-6 fw-bold mt-3 mb-3"><?= htmlspecialchars($heroContent['title']); ?></h1>
                    <p class="mb-0 fs-6 text-white-50"><?= htmlspecialchars($heroContent['description']); ?></p>
                </div>
                <div class="col-lg-4">
                    <div class="glass-card p-4 text-dark">
                        <div class="metric-label mb-2">Portal</div>
                        <div class="metric-value mb-2">ITB STIKOM</div>
                        <p class="mb-0 footer-note">Antarmuka yang lebih visual untuk admin dan peminjam, tetap ringan untuk hosting PHP biasa.</p>
                    </div>
                </div>
            </div>
        </section>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
