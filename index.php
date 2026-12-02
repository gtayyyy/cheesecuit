<?php
// Data Konfigurasi & Konten Cheesecuit (Sesuai Proposal Bisnis)
$brand_name = "Cheesecuit";
$tagline = "Cheese Meets Biscuit, A Delightful Treat";
$whatsapp_number = "6281383034367"; // Format internasional untuk link WA (0813-8303-4367)
$whatsapp_display = "0813-8303-4367";
$location = "Pekanbaru, Riau";

$variants = [
    [
        "id" => "original",
        "name" => "Cheesecuit Original",
        "short_name" => "Original",
        "desc" => "Krim keju dengan remahan dan potongan biskuit cokelat, rasa gurih-manis yang klasik.",
        "topping" => "Remahan & potongan biskuit cokelat",
        "price" => 12000,
        "color" => "#D97706",
        "bg_soft" => "#FEF3C7",
        // Menggunakan placeholder ilustrasi estetik (bisa diganti path foto produk asli Anda)
        "image" => "https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=600&q=80"
    ],
    [
        "id" => "choco",
        "name" => "Cheesecuit Choco",
        "short_name" => "Choco",
        "desc" => "Krim keju cokelat dengan remahan biskuit dan potongan cokelat untuk rasa yang lebih pekat.",
        "topping" => "Remahan biskuit & potongan cokelat",
        "price" => 12000,
        "color" => "#5C3A21",
        "bg_soft" => "#EFE5DC",
        "image" => "https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80"
    ],
    [
        "id" => "strawberry",
        "name" => "Cheesecuit Strawberry",
        "short_name" => "Strawberry",
        "desc" => "Krim keju stroberi dengan stroberi segar dan remahan stroberi sehingga rasanya manis dan sedikit asam.",
        "topping" => "Stroberi segar & remahan stroberi",
        "price" => 12000,
        "color" => "#E11D48",
        "bg_soft" => "#FFE4E6",
        "image" => "https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=600&q=80"
    ],
    [
        "id" => "matcha",
        "name" => "Cheesecuit Matcha",
        "short_name" => "Matcha",
        "desc" => "Krim keju matcha dengan taburan matcha yang berasa khas dan sedikit earthy.",
        "topping" => "Taburan bubuk matcha khas",
        "price" => 12000,
        "color" => "#15803D",
        "bg_soft" => "#DCFCE7",
        "image" => "https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?auto=format&fit=crop&w=600&q=80"
    ]
];

$packages = [
    [
        "title" => "Satuan (1 Cup)",
        "detail" => "Semua varian rasa (Original, Choco, Strawberry, Matcha)",
        "price" => "Rp12.000",
        "badge" => "Harga Mahasiswa"
    ],
    [
        "title" => "Paket 3 Cup",
        "detail" => "Bebas pilih varian rasa sesuai selera",
        "price" => "Rp34.000",
        "badge" => "Hemat Rp2.000"
    ],
    [
        "title" => "Paket 5 Cup",
        "detail" => "Bebas pilih varian rasa sesuai selera",
        "price" => "Rp55.000",
        "badge" => "Hemat Rp5.000"
    ]
];

$advantages = [
    [
        "icon" => "🥄",
        "title" => "Creamy dan renyah",
        "desc" => "Krim keju lembut berpadu dengan remahan biskuit."
    ],
    [
        "icon" => "🥡",
        "title" => "Praktis dibawa",
        "desc" => "Kemasan tertutup dengan sendok sehingga mudah dinikmati di sela kuliah."
    ],
    [
        "icon" => "💸",
        "title" => "Harga mahasiswa",
        "desc" => "Mulai Rp12.000 per cup dengan pilihan paket hemat."
    ],
    [
        "icon" => "❄️",
        "title" => "Dibuat sesuai pesanan",
        "desc" => "Diproduksi dalam batch kecil agar kualitas dan kebersihan lebih terjaga."
    ]
];

$steps = [
    [
        "num" => "1",
        "title" => "Pilih Rasa & Jumlah",
        "desc" => "Pilih rasa dan jumlah cup pada kotak pemesanan."
    ],
    [
        "num" => "2",
        "title" => "Kirim Lewat WhatsApp",
        "desc" => "Kirim pesanan lewat WhatsApp; pesan terisi otomatis."
    ],
    [
        "num" => "3",
        "title" => "Konfirmasi & Bayar",
        "desc" => "Konfirmasi pesanan, total, jadwal, dan cara bayar (tunai atau digital) bersama admin."
    ],
    [
        "num" => "4",
        "title" => "Ambil atau Diantar",
        "desc" => "Ambil di kampus atau terima pesanan sesuai jadwal pre-order."
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $brand_name ?> — <?= $tagline ?></title>
    <!-- Font sesuai rancangan di PDF: Bricolage Grotesque & Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- 1. HEADER -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="#" class="logo">
                <span class="logo-badge">🧀</span>
                <span><?= $brand_name ?></span>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="#varian">Varian</a>
                <a href="#harga">Harga</a>
                <a href="#cara-pesan">Cara pesan</a>
                <a href="#keunggulan">Kenapa Cheesecuit</a>
            </nav>

            <div class="nav-actions">
                <button id="themeToggle" class="theme-btn" aria-label="Ganti Mode Terang/Gelap" title="Ganti Tema">
                    🌙
                </button>
                <button class="hamburger" id="hamburgerBtn" aria-label="Buka Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- 2. HERO DAN PEMESANAN INTERAKTIF -->
    <section class="hero" id="pesan">
        <div class="container hero-grid">
            <!-- Kolom Kiri: Teks & Kotak Pemesanan -->
            <div class="hero-content reveal">
                <div class="pill-tag">✨ <?= $tagline ?> • Pre-Order Batch Kecil</div>
                <h1>Biskuit renyah, krim keju lembut, dalam satu cup.</h1>
                <p class="hero-subtitle">
                    Dessert dalam cup yang memadukan remahan biskuit dengan krim keju yang lembut dan creamy, disajikan dalam kondisi dingin untuk menemani aktivitas kuliah maupun santai Anda.
                </p>

                <!-- Kotak Pemesanan Interaktif -->
                <div class="order-box" id="orderBox">
                    <div class="order-header">
                        <h3>Pesan Sekarang</h3>
                        <span class="badge-cold">❄️ Disajikan Dingin</span>
                    </div>

                    <div class="form-group">
                        <label>Pilih Varian Rasa:</label>
                        <div class="flavor-selector" id="flavorSelector">
                            <?php foreach ($variants as $index => $v): ?>
                                <button type="button" 
                                        class="flavor-btn <?= $index === 0 ? 'active' : '' ?>" 
                                        data-id="<?= $v['id'] ?>"
                                        data-name="<?= $v['short_name'] ?>"
                                        data-color="<?= $v['color'] ?>"
                                        data-bg="<?= $v['bg_soft'] ?>"
                                        data-img="<?= $v['image'] ?>">
                                    <?= $v['short_name'] ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="order-row">
                        <div class="form-group">
                            <label>Jumlah Cup:</label>
                            <div class="qty-control">
                                <button type="button" id="btnMinus" class="qty-btn" aria-label="Kurangi">−</button>
                                <span id="qtyValue" class="qty-display">1</span>
                                <button type="button" id="btnPlus" class="qty-btn" aria-label="Tambah">+</button>
                            </div>
                        </div>

                        <div class="price-summary">
                            <span class="price-label">Total Harga:</span>
                            <div class="total-price" id="totalPrice">Rp12.000</div>
                            <span class="savings-badge" id="savingsBadge">Harga satuan Rp12.000/cup</span>
                        </div>
                    </div>

                    <a href="#" id="waOrderBtn" target="_blank" class="btn-wa">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
                        Pesan lewat WhatsApp
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Preview Foto Produk Dinamis -->
            <div class="hero-visual reveal">
                <div class="product-showcase" id="showcaseCard">
                    <div class="floating-badge" id="activeVariantBadge">Varian: Original</div>
                    <div class="img-wrapper">
                        <img src="<?= $variants[0]['image'] ?>" alt="Cheesecuit" id="heroProductImg">
                    </div>
                    <div class="showcase-caption">
                        <strong><?= $brand_name ?></strong>
                        <span><?= $location ?> • Dibuat sesuai pesanan</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. VARIAN RASA -->
    <section class="section" id="varian">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Empat Pilihan Rasa</span>
                <h2>Varian Cheesecuit</h2>
                <p>Susunan remahan biskuit sebagai dasar, krim keju sebagai lapisan utama, dan topping sesuai varian rasa.</p>
            </div>

            <div class="variants-grid">
                <?php foreach ($variants as $v): ?>
                    <div class="variant-card reveal" style="--accent: <?= $v['color'] ?>;">
                        <div class="variant-img-box">
                            <img src="<?= $v['image'] ?>" alt="<?= $v['name'] ?>" loading="lazy">
                            <span class="price-pill">Rp12.000/cup</span>
                        </div>
                        <div class="variant-body">
                            <h3><?= $v['name'] ?></h3>
                            <p class="variant-desc"><?= $v['desc'] ?></p>
                            <div class="topping-info">
                                <span>Topping:</span> <?= $v['topping'] ?>
                            </div>
                            <button type="button" class="btn-select-variant" data-select-id="<?= $v['id'] ?>">
                                Pilih rasa ini
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. HARGA & PAKET HEMAT -->
    <section class="section section-alt" id="harga">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Daftar Harga</span>
                <h2>Harga & Paket Hemat</h2>
                <p>Semua varian memiliki harga yang sama. Tersedia pilihan paket bebas pilih rasa.</p>
            </div>

            <div class="pricing-grid">
                <?php foreach ($packages as $idx => $pkg): ?>
                    <div class="pricing-card reveal <?= $idx === 1 ? 'featured' : '' ?>">
                        <span class="pkg-badge"><?= $pkg['badge'] ?></span>
                        <h3><?= $pkg['title'] ?></h3>
                        <div class="pkg-price"><?= $pkg['price'] ?></div>
                        <p><?= $pkg['detail'] ?></p>
                        <a href="#pesan" class="btn-pkg" data-qty="<?= $idx === 0 ? 1 : ($idx === 1 ? 3 : 5) ?>">
                            Pilih Paket Ini
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Tabel Menu Ringkas sesuai Tabel 2 di PDF -->
            <div class="table-wrapper reveal">
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Keterangan</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($variants as $v): ?>
                        <tr>
                            <td><strong><?= $v['name'] ?></strong></td>
                            <td><?= $v['desc'] ?></td>
                            <td><span class="table-price">Rp12.000/cup</span></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="highlight-row">
                            <td><strong>Paket 3 cup</strong></td>
                            <td>Bebas pilih varian.</td>
                            <td><span class="table-price">Rp34.000 (hemat Rp2.000)</span></td>
                        </tr>
                        <tr class="highlight-row">
                            <td><strong>Paket 5 cup</strong></td>
                            <td>Bebas pilih varian.</td>
                            <td><span class="table-price">Rp55.000 (hemat Rp5.000)</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 5. KENAPA CHEESECUIT (KEUNGGULAN) -->
    <section class="section" id="keunggulan">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Keunggulan Produk</span>
                <h2>Kenapa Cheesecuit?</h2>
                <p>Dirancang khusus sebagai camilan manis praktis dan higienis untuk mahasiswa maupun masyarakat umum.</p>
            </div>

            <div class="features-grid">
                <?php foreach ($advantages as $adv): ?>
                    <div class="feature-card reveal">
                        <div class="feature-icon"><?= $adv['icon'] ?></div>
                        <h3><?= $adv['title'] ?></h3>
                        <p><?= $adv['desc'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 6. CARA PEMESANAN & PEMBAYARAN -->
    <section class="section section-alt" id="cara-pesan">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Alur Pre-Order</span>
                <h2>Cara Pemesanan & Pembayaran</h2>
                <p>Pesan dalam empat langkah singkat. Mendukung pembayaran Tunai (Cash) maupun Digital (QRIS atau Transfer).</p>
            </div>

            <div class="steps-grid">
                <?php foreach ($steps as $step): ?>
                    <div class="step-card reveal">
                        <div class="step-number"><?= $step['num'] ?></div>
                        <h3><?= $step['title'] ?></h3>
                        <p><?= $step['desc'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="payment-banner reveal">
                <div class="payment-item">
                    <strong>💵 Pembayaran Tunai (Cash)</strong>
                    <span>Konsumen membayar langsung menggunakan uang tunai saat pesanan diambil atau diterima.</span>
                </div>
                <div class="payment-divider"></div>
                <div class="payment-item">
                    <strong>📱 Pembayaran Digital (QRIS / Transfer)</strong>
                    <span>Konsumen membayar melalui kode QRIS atau transfer ke rekening kelompok sesuai konfirmasi pesanan.</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. FOOTER -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <div class="logo">
                    <span class="logo-badge">🧀</span>
                    <span><?= $brand_name ?></span>
                </div>
                <p class="footer-tagline">"<?= $tagline ?>"</p>
                <p class="footer-loc">📍 <?= $location ?> • Dibuat sesuai pesanan</p>
            </div>

            <div class="footer-contact">
                <h4>Hubungi & Ikuti Kami</h4>
                <ul>
                    <li>📱 WhatsApp: <a href="https://wa.me/<?= $whatsapp_number ?>" target="_blank"><?= $whatsapp_display ?></a></li>
                    <li>📸 Instagram: <a href="#">@cheesecuit</a></li>
                    <li>🎵 TikTok: <a href="#">@cheesecuit</a></li>
                </ul>
            </div>

            <div class="footer-academic">
                <h4>Informasi Proyek</h4>
                <p>Tugas Mata Kuliah: <strong>IT Entrepreneurship</strong></p>
                <p>Program Studi Sistem Informasi, Fakultas Sains dan Teknologi</p>
                <p><strong>UIN Sultan Syarif Kasim Riau (TP 2026)</strong></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= $brand_name ?> — Kelompok IT Entrepreneurship Sistem Informasi UIN Suska Riau.</p>
        </div>
    </footer>

    <script>
        // Mengirim nomor WA dari PHP ke JavaScript secara aman
        const WA_NUMBER = "<?= $whatsapp_number ?>";
    </script>
    <script src="script.js"></script>
</body>
</html>
