document.addEventListener("DOMContentLoaded", () => {
    // State Pemesanan
    let selectedFlavor = "Original";
    let quantity = 1;

    // Elemen DOM
    const flavorBtns = document.querySelectorAll(".flavor-btn");
    const selectVariantCards = document.querySelectorAll(".btn-select-variant");
    const pkgBtns = document.querySelectorAll(".btn-pkg");
    const btnMinus = document.getElementById("btnMinus");
    const btnPlus = document.getElementById("btnPlus");
    const qtyDisplay = document.getElementById("qtyValue");
    const totalPriceEl = document.getElementById("totalPrice");
    const savingsBadgeEl = document.getElementById("savingsBadge");
    const waOrderBtn = document.getElementById("waOrderBtn");
    const heroProductImg = document.getElementById("heroProductImg");
    const activeVariantBadge = document.getElementById("activeVariantBadge");

    // Format Rupiah
    function formatRupiah(angka) {
        return "Rp" + angka.toLocaleString("id-ID");
    }

    // Kalkulasi Harga Paket Otomatis (Sesuai Aturan Paket 3 & 5 Cup)
    function calculatePrice(qty) {
        let remaining = qty;
        let total = 0;

        // Hitung kelipatan Paket 5 cup (Rp55.000)
        const pack5 = Math.floor(remaining / 5);
        total += pack5 * 55000;
        remaining %= 5;

        // Hitung kelipatan Paket 3 cup (Rp34.000)
        const pack3 = Math.floor(remaining / 3);
        total += pack3 * 34000;
        remaining %= 3;

        // Sisa dihitung harga satuan (Rp12.000)
        total += remaining * 12000;

        const normalPrice = qty * 12000;
        const savings = normalPrice - total;

        return { total, savings };
    }

    // Perbarui Tampilan Harga & Link WhatsApp
    function updateOrderUI() {
        qtyDisplay.textContent = quantity;
        const { total, savings } = calculatePrice(quantity);
        totalPriceEl.textContent = formatRupiah(total);

        if (savings > 0) {
            savingsBadgeEl.textContent = `🎉 Hemat ${formatRupiah(savings)} (Harga Paket)`;
            savingsBadgeEl.style.background = "#DCFCE7";
            savingsBadgeEl.style.color = "#15803D";
        } else {
            savingsBadgeEl.textContent = "Harga satuan Rp12.000/cup";
            savingsBadgeEl.style.background = "#FEF3C7";
            savingsBadgeEl.style.color = "#B45309";
        }

        // Susun Pesan WhatsApp Otomatis
        const message = `Halo admin Cheesecuit! Saya mau pre-order:\n` +
                        `• Varian Rasa: *${selectedFlavor}*\n` +
                        `• Jumlah: *${quantity} cup*\n` +
                        `• Total Harga: *${formatRupiah(total)}*\n\n` +
                        `Mohon konfirmasi jadwal dan pembayarannya ya. Terima kasih!`;

        waOrderBtn.href = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(message)}`;
    }

    // Ganti Varian Rasa & Tema Warna
    function selectFlavorByButton(btn) {
        flavorBtns.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        selectedFlavor = btn.dataset.name;
        const accentColor = btn.dataset.color;
        const softBg = btn.dataset.bg;
        const newImg = btn.dataset.img;

        // Update variabel CSS untuk tema dinamis
        document.documentElement.style.setProperty("--active-accent", accentColor);
        document.documentElement.style.setProperty("--active-soft", softBg);

        // Animasi transisi gambar produk
        heroProductImg.style.opacity = "0.3";
        setTimeout(() => {
            heroProductImg.src = newImg;
            heroProductImg.style.opacity = "1";
        }, 180);

        activeVariantBadge.textContent = `Varian: ${selectedFlavor}`;
        updateOrderUI();
    }

    // Event Listener Tombol Varian di Hero
    flavorBtns.forEach(btn => {
        btn.addEventListener("click", () => selectFlavorByButton(btn));
    });

    // Event Listener Tombol "Pilih rasa ini" di Kartu Varian
    selectVariantCards.forEach(cardBtn => {
        cardBtn.addEventListener("click", () => {
            const targetId = cardBtn.dataset.selectId;
            const matchingHeroBtn = document.querySelector(`.flavor-btn[data-id="${targetId}"]`);
            if (matchingHeroBtn) {
                selectFlavorByButton(matchingHeroBtn);
                document.getElementById("pesan").scrollIntoView({ behavior: "smooth" });
            }
        });
    });

    // Event Listener Tombol Pilih Paket
    pkgBtns.forEach(pkgBtn => {
        pkgBtn.addEventListener("click", () => {
            quantity = parseInt(pkgBtn.dataset.qty, 10) || 1;
            updateOrderUI();
        });
    });

    // Tombol Tambah & Kurang Jumlah
    btnMinus.addEventListener("click", () => {
        if (quantity > 1) {
            quantity--;
            updateOrderUI();
        }
    });

    btnPlus.addEventListener("click", () => {
        quantity++;
        updateOrderUI();
    });

    // Dark Mode Otomatis mengikuti Perangkat + Toggle Manual
    const themeToggle = document.getElementById("themeToggle");
    const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
    if (prefersDark) {
        document.body.classList.add("dark-mode");
        themeToggle.textContent = "☀️";
    }

    themeToggle.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
        const isDark = document.body.classList.contains("dark-mode");
        themeToggle.textContent = isDark ? "☀️" : "🌙";
    });

    // Menu Hamburger Mobile
    const hamburgerBtn = document.getElementById("hamburgerBtn");
    const navLinks = document.getElementById("navLinks");
    hamburgerBtn.addEventListener("click", () => {
        navLinks.classList.toggle("open");
    });

    // Animasi Scroll Reveal (Fade In Up)
    const revealElements = document.querySelectorAll(".reveal");
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealElements.forEach(el => observer.observe(el));

    // Inisialisasi Awal
    updateOrderUI();
});
