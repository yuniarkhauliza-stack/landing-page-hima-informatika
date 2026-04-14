<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="navbar-brand">
                    <img src="logo-removebg-preview.png" alt="Logo HMIT" style="width: 42px; height: auto;">
                    <div class="navbar-title">
                        <?= $site_name ?>
                        <small><?= $full_name ?></small>
                    </div>
                </div>
                <p class="footer-desc">Himpunan yang progresif, kolaboratif, dan berdampak. Mewujudkan inisiatif mahasiswa informatika menjadi karya nyata.</p>
                <span class="footer-tagline">"<?= $tagline ?>"</span>
            </div>

            <div class="footer-col">
                <h5>Navigasi</h5>
                <ul class="footer-links">
                    <li><a href="#tentang"><i class="fas fa-chevron-right"></i> Tentang HMIT</a></li>
                    <li><a href="#visi-misi"><i class="fas fa-chevron-right"></i> Visi & Misi</a></li>
                    <li><a href="#program-kerja"><i class="fas fa-chevron-right"></i> Program Kerja</a></li>
                    <li><a href="#struktur"><i class="fas fa-chevron-right"></i> Struktur Org.</a></li>
                    <li><a href="#gabung"><i class="fas fa-chevron-right"></i> Bergabung</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Departemen</h5>
                <ul class="footer-links">
                    <?php foreach ($departemen as $dept): ?>
                    <li><a href="#program-kerja"><i class="fas fa-chevron-right"></i> <?= $dept['singkat'] ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= $year ?> <span><?= $full_name ?></span>. All rights reserved.</p>
            <div class="social-links">
                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-link"><i class="fab fa-github"></i></a>
            </div>
        </div>
    </div>
</footer>

<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
// ----- Navbar scroll effect -----
const navbar = document.getElementById('navbar');
const scrollTopBtn = document.getElementById('scrollTop');

window.addEventListener('scroll', () => {
    if (window.scrollY > 60) {
        navbar.classList.add('scrolled');
        scrollTopBtn.classList.add('visible');
    } else {
        navbar.classList.remove('scrolled');
        scrollTopBtn.classList.remove('visible');
    }
});

// ----- Reveal on scroll -----
const reveals = document.querySelectorAll('.reveal');

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, idx) => {
        if (entry.isIntersecting) {
            // Stagger delay based on siblings
            const siblings = [...entry.target.parentElement.querySelectorAll('.reveal')];
            const delay = siblings.indexOf(entry.target) * 80;
            setTimeout(() => {
                entry.target.classList.add('visible');
            }, delay);
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

reveals.forEach(el => observer.observe(el));

// ----- Mobile menu toggle (simple) -----
function toggleMenu() {
    const links = document.querySelector('.nav-links');
    if (!links) return;
    const isOpen = links.style.display === 'flex';
    links.style.display = isOpen ? 'none' : 'flex';
    links.style.flexDirection = 'column';
    links.style.position = 'absolute';
    links.style.top = '80px';
    links.style.right = '1.5rem';
    links.style.background = 'rgba(10,15,44,0.98)';
    links.style.padding = '1.5rem';
    links.style.borderRadius = '14px';
    links.style.border = '1px solid rgba(255,255,255,0.1)';
    links.style.gap = '1.2rem';
    links.style.minWidth = '200px';
    links.style.backdropFilter = 'blur(20px)';

    if (isOpen) {
        links.style.display = 'none';
    }
}

// ----- Smooth active nav highlight -----
const sections = document.querySelectorAll('section[id]');
const navAnchors = document.querySelectorAll('.nav-links a');

window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(sec => {
        if (window.scrollY >= sec.offsetTop - 120) current = sec.id;
    });
    navAnchors.forEach(a => {
        a.style.color = a.getAttribute('href') === '#' + current
            ? 'var(--yellow)'
            : '';
    });
});
</script>

</body>
</html>