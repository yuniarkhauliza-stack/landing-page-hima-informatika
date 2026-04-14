<?php
// =============================================
// HMIT - Himpunan Mahasiswa Informatika
// Landing Page - PHP Native
// =============================================

$site_name = "HMIT";
$full_name = "Himpunan Mahasiswa Informatika";
$tagline = "Dari Inisiatif Menjadi Dampak";
$year = date('Y');

$visi = "Mewujudkan Himpunan Mahasiswa Informatika yang progresif, kolaboratif, dan berdampak melalui inisiatif-inisiatif inovatif yang relevan dengan perkembangan teknologi dan kebutuhan mahasiswa.";

$misi = [
    "Mendorong budaya inisiatif mahasiswa dalam pengembangan akademik, minat bakat, dan karya teknologi.",
    "Menghadirkan program kerja yang inovatif dan relevan guna meningkatkan kolaborasi antar anggota himpunan.",
    "Menciptakan lingkungan kerja yang solid, harmonis dan inklusif dengan tetap mengedepankan profesionalisme.",
];

$struktur = [
    ["jabatan" => "Ketua Himpunan",       "icon" => "fa-crown",          "desc" => "Memimpin dan bertanggung jawab atas seluruh kegiatan dan arah organisasi HMIT."],
    ["jabatan" => "Wakil Ketua",           "icon" => "fa-user-tie",       "desc" => "Mendampingi ketua dan mengkoordinasikan seluruh departemen dalam himpunan."],
    ["jabatan" => "Sekretaris",            "icon" => "fa-file-alt",       "desc" => "Mengelola administrasi, surat-menyurat, dan dokumentasi organisasi secara profesional."],
    ["jabatan" => "Bendahara",             "icon" => "fa-wallet",         "desc" => "Mengelola keuangan himpunan secara transparan, akuntabel, dan bertanggung jawab."],
];

$departemen = [
    [
        "nama"     => "Pengembangan Sumber Daya Mahasiswa",
        "singkat"  => "Kaderisasi",
        "proker"   => "HMIT Kaderisasi",
        "icon"     => "fa-users-cog",
        "desc"     => "Departemen yang berfokus pada pembinaan dan pengembangan kader-kader terbaik himpunan melalui program kaderisasi yang terstruktur dan berkesinambungan.",
        "color"    => "#F5C518",
    ],
    [
        "nama"     => "Sosial Masyarakat",
        "singkat"  => "HMIT Go To School",
        "proker"   => "HMIT Go To School",
        "icon"     => "fa-school",
        "desc"     => "Menjangkau masyarakat luas, khususnya pelajar sekolah, untuk mengenalkan dunia teknologi informasi dan menginspirasi generasi berikutnya.",
        "color"    => "#4FC3F7",
    ],
    [
        "nama"     => "Media",
        "singkat"  => "WINTER",
        "proker"   => "WINTER",
        "icon"     => "fa-photo-video",
        "desc"     => "Mengelola identitas digital dan konten kreatif himpunan — dari desain grafis, fotografi, videografi, hingga pengelolaan media sosial yang aktif dan relevan.",
        "color"    => "#CE93D8",
    ],
    [
        "nama"     => "Kesenian dan Olahraga",
        "singkat"  => "HMIT Futsal Cup",
        "proker"   => "HMIT Futsal Cup",
        "icon"     => "fa-futbol",
        "desc"     => "Mewadahi minat dan bakat anggota di bidang seni dan olahraga untuk mempererat silaturahmi, menjaga kesehatan, dan membangun jiwa kompetitif yang sportif.",
        "color"    => "#A5D6A7",
    ],
    [
        "nama"     => "Pengembangan Wawasan Teknologi & Informasi",
        "singkat"  => "IT Bootcamp",
        "proker"   => "IT Bootcamp",
        "icon"     => "fa-laptop-code",
        "desc"     => "Meningkatkan kompetensi teknis anggota melalui bootcamp, workshop, dan seminar teknologi yang intensif dan relevan dengan industri masa kini.",
        "color"    => "#FFAB91",
    ],
    [
        "nama"     => "Kewirausahaan",
        "singkat"  => "HMIT Kicen",
        "proker"   => "HMIT Kicen",
        "icon"     => "fa-store",
        "desc"     => "Membangun jiwa wirausaha mahasiswa informatika melalui program kreatif yang mendorong inovasi, kolaborasi bisnis, dan penciptaan produk berbasis teknologi.",
        "color"    => "#F5C518",
    ],
];

$stats = [
    ["angka" => "6",    "label" => "Departemen Aktif"],
    ["angka" => "200+", "label" => "Anggota"],
    ["angka" => "10+",  "label" => "Program Kerja"],
    ["angka" => "3",    "label" => "Tahun Berdiri"],
];

// Include Header
include 'header.php';
?>

<section class="hero" id="tentang">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-microchip"></i>
                Himpunan Mahasiswa Informatika
            </div>

            <div class="hero-tagline"><?= $tagline ?></div>

            <h1 class="hero-title">
                Progresif.<br>
                Kolaboratif.<br>
                <span class="y">Berdampak.</span>
            </h1>

            <p class="hero-desc">
                Kami adalah wadah bagi mahasiswa informatika untuk <span class="hl">berinovasi</span>,
                berkolaborasi, dan menciptakan <span class="hl">dampak nyata</span>
                melalui teknologi dan inisiatif yang relevan.
            </p>

            <div class="hero-buttons">
                <a href="#program-kerja" class="btn btn-primary">
                    <i class="fas fa-rocket"></i> Lihat Program Kerja
                </a>
                <a href="#visi-misi" class="btn btn-outline">
                    <i class="fas fa-compass"></i> Visi & Misi
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card">
                <div class="hero-logo-center">
                    <img src="logo-removebg-preview.png" alt="Logo HMIT" style="width: 100px; height: 100px; object-fit: contain; border-radius: 50%; box-shadow: 0 0 0 12px rgba(245,197,24,0.1), 0 0 0 24px rgba(245,197,24,0.05); margin: 0 auto;">
                </div>
                <div class="hero-stat-grid">
                    <?php foreach ($stats as $stat): ?>
                    <div class="hero-stat">
                        <span class="num"><?= $stat['angka'] ?></span>
                        <span class="lbl"><?= $stat['label'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section visi-misi" id="visi-misi">
    <div class="container">
        <div class="reveal">
            <span class="section-tag"><i class="fas fa-star"></i> Visi & Misi</span>
            <h2 class="section-title">Arah & <span class="accent">Tujuan</span> Kami</h2>
            <p class="section-subtitle">Landasan gerak HMIT dalam membangun himpunan yang bermakna bagi setiap anggotanya.</p>
        </div>

        <div class="vm-grid reveal">
            <div class="vm-card">
                <div class="vm-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Visi</h3>
                <p><?= $visi ?></p>
            </div>

            <div class="vm-card">
                <div class="vm-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Misi</h3>
                <ul class="misi-list">
                    <?php foreach ($misi as $m): ?>
                    <li><?= $m ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section proker" id="program-kerja">
    <div class="container">
        <div class="proker-header reveal">
            <span class="section-tag"><i class="fas fa-layer-group"></i> Program Kerja</span>
            <h2 class="section-title">Departemen & <span class="accent">Program</span> Unggulan</h2>
            <p class="section-subtitle">Setiap departemen hadir dengan program kerja yang dirancang untuk memberikan dampak nyata bagi anggota dan masyarakat.</p>
        </div>

        <div class="proker-list">
            <?php foreach ($departemen as $i => $dept): ?>
            <?php $is_reverse = ($i % 2 !== 0) ? 'reverse' : ''; ?>
            <div class="proker-item <?= $is_reverse ?> reveal">

                <div class="proker-visual">
                    <div class="proker-visual-box" style="--accent: <?= $dept['color'] ?>;">
                        <span class="proker-number"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                        <div class="proker-visual-icon">
                            <i class="fas <?= $dept['icon'] ?>"></i>
                        </div>
                        <div class="proker-visual-label"><?= $dept['nama'] ?></div>
                    </div>
                </div>

                <div class="proker-content">
                    <span class="proker-tag">
                        <i class="fas <?= $dept['icon'] ?>"></i>
                        Departemen <?= $i + 1 ?>
                    </span>
                    <h3 class="proker-title"><?= $dept['nama'] ?></h3>
                    <p class="proker-subtitle">— <?= $dept['singkat'] ?></p>
                    <p class="proker-desc"><?= $dept['desc'] ?></p>
                    <span class="proker-proker-badge">
                        <i class="fas fa-calendar-star"></i>
                        Program: <?= $dept['proker'] ?>
                    </span>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section struktur" id="struktur">
    <div class="container">
        <div class="struktur-header reveal">
            <span class="section-tag"><i class="fas fa-sitemap"></i> Struktur Organisasi</span>
            <h2 class="section-title" style="color:var(--white)">Tim <span class="accent">Penggerak</span> HMIT</h2>
            <p class="section-subtitle">Para pemimpin dan departemen yang berdedikasi untuk mewujudkan visi himpunan.</p>
        </div>

        <div class="strukturcard-grid reveal">
            <?php foreach ($struktur as $s): ?>
            <div class="struktur-card">
                <div class="s-icon"><i class="fas <?= $s['icon'] ?>"></i></div>
                <h4><?= $s['jabatan'] ?></h4>
                <p><?= $s['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <p class="dept-title reveal">Departemen</p>
        <div class="dept-grid reveal">
            <?php foreach ($departemen as $dept): ?>
            <div class="dept-card">
                <div class="dept-card-icon">
                    <i class="fas <?= $dept['icon'] ?>"></i>
                </div>
                <div class="dept-card-info">
                    <h5><?= $dept['nama'] ?></h5>
                    <span><?= $dept['singkat'] ?> &middot; <?= $dept['proker'] ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section cta-section" id="gabung">
    <div class="container">
        <div class="cta-box reveal">
            <div class="container">
                <span class="section-tag"><i class="fas fa-hand-sparkles"></i> Bergabung</span>
                <h2>Siap Menjadi Bagian dari <span>Perubahan</span>?</h2>
                <p>Jadilah bagian dari komunitas mahasiswa informatika yang progresif, kolaboratif, dan berdampak. Bersama kita wujudkan inisiatif menjadi dampak nyata.</p>
                <div class="cta-buttons">
                    <a href="#" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                    <a href="#tentang" class="btn btn-outline">
                        <i class="fas fa-info-circle"></i> Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include Footer
include 'footer.php';
?>