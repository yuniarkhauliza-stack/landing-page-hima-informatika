#  Landing Page — Himpunan Mahasiswa Informatika (HMIT)

> **"Dari Inisiatif Menjadi Dampak"**

Landing page resmi **Himpunan Mahasiswa Informatika (HMIT)** yang dibangun menggunakan **PHP Native** dengan gaya desain Modern Minimalist. Menampilkan profil organisasi, visi misi, program kerja per departemen, dan struktur organisasi secara lengkap.

---

##  Struktur Proyek

```
LANDING_PAGE_HIMA_LIZA/
├── index.php                   # Halaman utama (entry point)
├── header.php                  # Komponen navigasi & head HTML
├── footer.php                  # Komponen footer & script JS
├── logo-removebg-preview.png   # Asset logo HMIT
└── README.md                   # Dokumentasi proyek ini
```

---

##  Deskripsi File

| File | Deskripsi |
|------|-----------|
| `index.php` | Halaman utama yang meng-include header & footer, berisi semua section: Hero, Visi Misi, Program Kerja, Struktur Organisasi, dan CTA |
| `header.php` | Berisi tag `<head>` (meta, font, CSS, FontAwesome) dan komponen navbar transparan yang berubah saat di-scroll |
| `footer.php` | Berisi section footer, tombol scroll-to-top, dan semua script JavaScript (navbar scroll, reveal animation, mobile menu) |
| `logo-removebg-preview.png` | Logo resmi HMIT dalam format PNG transparan untuk digunakan di navbar dan hero |

---

##  Fitur

- **Navbar Transparan** — berubah menjadi solid navy saat halaman di-scroll
- **Hero Section** — background navy blue pekat dengan teks putih & highlight kuning
- **Visi & Misi** — ditampilkan dalam card layout 2 kolom
- **Program Kerja Zigzag** — layout bergantian (gambar kiri–teks kanan / teks kiri–gambar kanan)
- **Struktur Organisasi** — menampilkan pengurus harian dan 6 departemen
- **Reveal on Scroll** — animasi elemen muncul saat terlihat di viewport
- **Hover Effects** — CSS transition pada semua tombol dan card
- **Responsive** — tampil optimal di desktop, tablet, dan mobile

---

##  Struktur Organisasi

**Pengurus Harian**
- Ketua Himpunan
- Wakil Ketua
- Sekretaris
- Bendahara

**Departemen**

| No | Departemen | Program Kerja |
|----|------------|---------------|
| 1 | Pengembangan Sumber Daya Mahasiswa | Kaderisasi |
| 2 | Sosial Masyarakat | HMIT Go To School |
| 3 | Media | WINTER |
| 4 | Kesenian dan Olahraga | HMIT Futsal Cup |
| 5 | Pengembangan Wawasan Teknologi & Informasi | IT Bootcamp |
| 6 | Kewirausahaan | HMIT Kicen |

---

##  Skema Warna

| Nama | Hex | Penggunaan |
|------|-----|------------|
| Navy Blue | `#0A0F2C` | Background utama (Hero, Struktur, Footer) |
| Navy Mid | `#0D1540` | Background section sekunder |
| Kuning | `#F5C518` | Highlight, aksen, tombol utama, ikon |
| Putih | `#FFFFFF` | Teks utama di background gelap |
| Abu Muda | `#F8F9FF` | Background section terang |

---

##  Teknologi

- **PHP Native** — tanpa framework
- **HTML5 & CSS3** — layout modern dengan CSS Variables & Grid
- **Vanilla JavaScript** — scroll effect, reveal animation, mobile menu
- **Google Fonts** — Syne (heading) + DM Sans (body)
- **Font Awesome 6** — ikon pada seluruh halaman

---

##  Cara Menjalankan

1. **Clone / copy** seluruh file ke dalam folder project kamu
2. Pastikan sudah menginstall local server seperti **XAMPP**, **Laragon**, atau **MAMP**
3. Letakkan folder `LANDING_PAGE_HIMA_LIZA/` di dalam direktori `htdocs/` (XAMPP) atau `www/` (Laragon)
4. Buka browser dan akses:
   ```
   http://localhost/LANDING_PAGE_HIMA_LIZA/
   ```
5. Halaman akan langsung terbuka via `index.php`

> **Catatan:** Tidak memerlukan database. Semua data bersifat statis dan dikelola melalui array PHP di `index.php`.

---

##  Penggunaan Logo

Logo (`logo-removebg-preview.png`) dipanggil di `header.php` pada bagian navbar:

```php
<img src="logo-removebg-preview.png" alt="Logo HMIT" class="navbar-logo-img">
```

Pastikan file logo berada di **root folder** yang sama dengan `index.php`.

---

## Visi & Misi

**Visi:**
> Mewujudkan Himpunan Mahasiswa Informatika yang progresif, kolaboratif, dan berdampak melalui inisiatif-inisiatif inovatif yang relevan dengan perkembangan teknologi dan kebutuhan mahasiswa.

**Misi:**
1. Mendorong budaya inisiatif mahasiswa dalam pengembangan akademik, minat bakat, dan karya teknologi.
2. Menghadirkan program kerja yang inovatif dan relevan guna meningkatkan kolaborasi antar anggota himpunan.
3. Menciptakan lingkungan kerja yang solid, harmonis dan inklusif dengan tetap mengedepankan profesionalisme.

---

## Developer

Dibuat dengan  untuk **Himpunan Mahasiswa Informatika**

---

*&copy; <?php echo date('Y'); ?> Himpunan Mahasiswa Informatika. All rights reserved.*