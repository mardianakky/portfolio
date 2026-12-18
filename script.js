// ========================================
// DATA DARI DATABASE
// ========================================

const servicesData = window.servicesFromDatabase || [];
const skillsData = window.skillsFromDatabase || [];
const portfolioData = window.projectsFromDatabase || [];

// Mengamankan teks sebelum dimasukkan ke dalam HTML.
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

// Hanya menerima tautan HTTP/HTTPS yang valid.
function safeExternalURL(value) {
    const url = String(value ?? "").trim();

    if (!url || url === "#") return "";

    try {
        const parsed = new URL(url, window.location.href);

        if (
            parsed.protocol === "http:" ||
            parsed.protocol === "https:"
        ) {
            return parsed.href;
        }
    } catch (error) {
        return "";
    }

    return "";
}

// Ikon kemampuan berdasarkan nama.
const ikonSkills = {
    "HTML": "fa-brands fa-html5",
    "CSS": "fa-brands fa-css3-alt",
    "JavaScript": "fa-brands fa-js",
    "JS": "fa-brands fa-js",
    "Bootstrap": "fa-brands fa-bootstrap",
    "PHP": "fa-brands fa-php",
    "MySQL": "fa-solid fa-database",
    "C++": "fa-solid fa-code",
    "Linux": "fa-brands fa-linux",
    "Git & GitHub": "fa-brands fa-git-alt",
    "Figma": "fa-brands fa-figma"
};


// ========================================
// FUNGSI MENAMPILKAN LAYANAN
// ========================================

function renderServices() {
    const el = document.getElementById("servicesContainer");

    if (!el) return;

    if (!servicesData.length) {
        el.innerHTML = `
            <div class="col-12">
                <p class="feature-text">
                    Belum ada layanan yang ditambahkan.
                </p>
            </div>
        `;
        return;
    }

    el.innerHTML = servicesData.map(service => `
        <div class="col-md-6 col-lg-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="${escapeHTML(service.icon)}"></i>
                </div>

                <div class="feature-title">
                    ${escapeHTML(service.title)}
                </div>

                <p class="feature-text">
                    ${escapeHTML(service.description)}
                </p>
            </div>
        </div>
    `).join("");
}


// ========================================
// FUNGSI MENAMPILKAN KEMAMPUAN
// ========================================

function renderSkills() {
    const el = document.getElementById("skillsContainer");

    if (!el) return;

    if (!skillsData.length) {
        el.innerHTML = `
            <div class="col-12">
                <p class="feature-text">
                    Belum ada kemampuan yang ditambahkan.
                </p>
            </div>
        `;
        return;
    }

    el.innerHTML = skillsData.map(skill => {
        const nama = String(skill.nama_skill ?? "");
        const ikon = ikonSkills[nama] || "fa-solid fa-code";

        const persentase = Math.min(
            100,
            Math.max(0, Number(skill.persentase) || 0)
        );

        return `
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="${ikon}"></i>
                    </div>

                    <div class="feature-title">
                        ${escapeHTML(nama)}
                    </div>

                    <p class="feature-text">
                        ${escapeHTML(skill.kategori)}
                        · ${persentase}%
                    </p>
                </div>
            </div>
        `;
    }).join("");
}


// ========================================
// FUNGSI MENAMPILKAN PORTOFOLIO
// ========================================

function renderPortfolio() {
    const el = document.getElementById("portfolioContainer");

    if (!el) return;

    if (!portfolioData.length) {
        el.innerHTML = `
            <div class="col-12">
                <p class="feature-text">
                    Belum ada proyek yang ditambahkan.
                </p>
            </div>
        `;
        return;
    }

    el.innerHTML = portfolioData.map(project => {
        const teknologi = Array.isArray(project.tech)
            ? project.tech
            : [];

        const demoURL = safeExternalURL(project.live);
        const githubURL = safeExternalURL(project.code);

        // Tombol demo hanya muncul jika tautannya tersedia.
        const tombolDemo = demoURL
            ? `
                <a
                    class="btn btn-accent btn-sm is-magnetic"
                    href="${escapeHTML(demoURL)}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <i class="fa-solid fa-globe me-2"></i>
                    Lihat Demo
                </a>
            `
            : "";

        // Tombol GitHub hanya muncul jika tautannya tersedia.
        const tombolGithub = githubURL
            ? `
                <a
                    class="btn btn-outline-accent btn-sm is-magnetic"
                    href="${escapeHTML(githubURL)}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <i class="fa-brands fa-github me-2"></i>
                    Lihat Code
                </a>
            `
            : "";

        return `
            <div class="col-lg-6">
                <div class="feature-card">

                    <div class="feature-title">
                        ${escapeHTML(project.title)}
                    </div>

                    <p class="feature-text">
                        ${escapeHTML(project.desc)}
                    </p>

                    <ul class="tech-list">
                        ${teknologi.map(item => `
                            <li>${escapeHTML(item)}</li>
                        `).join("")}
                    </ul>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        ${tombolDemo}
                        ${tombolGithub}
                    </div>

                </div>
            </div>
        `;
    }).join("");
}


// ========================================
// MENGATUR JUMLAH DATA
// ========================================

function setStats() {
    const p = document.getElementById("statProjects");
    const s = document.getElementById("statSkills");

    if (p) {
        p.textContent = portfolioData.length;
    }

    if (s) {
        s.textContent = skillsData.length;
    }
}


// ========================================
// NAVIGASI SPA
// ========================================

function showSection(sectionId, event) {
    if (event) event.preventDefault();

    const sections = document.querySelectorAll(".spa-section");
    const links = document.querySelectorAll(".nav-link-spa");

    sections.forEach(sec => {
        sec.classList.remove("active-section");
    });

    links.forEach(link => {
        link.classList.remove("active");
    });

    const target = document.getElementById(sectionId);

    if (target) {
        target.classList.add("active-section");
    }

    // Mengatur menu navigasi yang sedang aktif.
    links.forEach(link => {
        const onClick = link.getAttribute("onclick") || "";

        if (onClick.includes(`'${sectionId}'`)) {
            link.classList.add("active");
        }
    });

    // Menutup menu navigasi pada perangkat mobile.
    const navMenu = document.getElementById("navMenu");

    if (
        navMenu &&
        navMenu.classList.contains("show") &&
        window.bootstrap?.Collapse
    ) {
        const bsCollapse =
            bootstrap.Collapse.getInstance(navMenu) ||
            new bootstrap.Collapse(navMenu);

        bsCollapse.hide();
    }

    // Mengembalikan halaman ke bagian atas.
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}


// ========================================
// MENGATUR TEMA TERANG DAN GELAP
// ========================================

const themeBtn = document.getElementById("theme-toggle");

function applyTheme(theme) {
    document.body.classList.remove(
        "theme-dark",
        "theme-light"
    );

    document.body.classList.add(theme);

    const icon = themeBtn?.querySelector("i");

    if (icon) {
        icon.classList.remove("fa-moon", "fa-sun");

        icon.classList.add(
            theme === "theme-light" ? "fa-sun" : "fa-moon"
        );
    }

    localStorage.setItem("theme", theme);
}


// Mengambil tema yang tersimpan.
(function initTheme() {
    const saved = localStorage.getItem("theme");

    if (
        saved === "theme-light" ||
        saved === "theme-dark"
    ) {
        applyTheme(saved);
    } else {
        applyTheme("theme-dark");
    }
})();


// Mengubah tema ketika tombol ditekan.
themeBtn?.addEventListener("click", () => {
    const isLight =
        document.body.classList.contains("theme-light");

    applyTheme(
        isLight ? "theme-dark" : "theme-light"
    );
});


// ========================================
// VALIDASI FORM KONTAK
// ========================================

const contactForm = document.getElementById("contactForm");

if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const name = document.getElementById("name")?.value.trim();
        const email = document.getElementById("email")?.value.trim();
        const message = document.getElementById("message")?.value.trim();

        const formMessage =
            document.getElementById("form-message");

        // Memeriksa kelengkapan formulir.
        if (!name || !email || !message) {
            if (formMessage) {
                formMessage.style.color = "tomato";
                formMessage.textContent =
                    "Please fill in all fields.";
            }

            return;
        }

        // Memeriksa format email.
        if (!/\S+@\S+\.\S+/.test(email)) {
            if (formMessage) {
                formMessage.style.color = "tomato";
                formMessage.textContent =
                    "Please enter a valid email.";
            }

            return;
        }

        // Menampilkan pesan berhasil.
        if (formMessage) {
            formMessage.style.color = "limegreen";
            formMessage.textContent =
                "Message sent successfully!";
        }

        contactForm.reset();
    });
}


// ========================================
// EFEK TOMBOL MAGNETIC
// ========================================

function magneticEffect() {
    const magnets = document.querySelectorAll(".is-magnetic");

    magnets.forEach(btn => {
        btn.addEventListener("mousemove", (e) => {
            const rect = btn.getBoundingClientRect();

            const x =
                e.clientX - rect.left - rect.width / 2;

            const y =
                e.clientY - rect.top - rect.height / 2;

            btn.style.transform =
                `translate(${x * 0.08}px, ${y * 0.08}px)`;
        });

        btn.addEventListener("mouseleave", () => {
            btn.style.transform = "translate(0px, 0px)";
        });
    });
}


// ========================================
// EFEK GERAK FOTO PROFIL
// ========================================

(function profileTilt() {
    const wrap = document.getElementById("profileWrap");

    if (!wrap) return;

    wrap.addEventListener("mousemove", (e) => {
        const r = wrap.getBoundingClientRect();

        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;

        wrap.style.transform =
            `rotateY(${x * 10}deg) rotateX(${y * -10}deg)`;
    });

    wrap.addEventListener("mouseleave", () => {
        wrap.style.transform =
            "rotateY(0deg) rotateX(0deg)";
    });
})();


// ========================================
// EFEK TEKS BERGANTI
// ========================================

(function typingEffect() {
    const el = document.getElementById("typingText");

    if (!el) return;

    const words = [
        { text: "Web Developer", color: "#ff4a57" },
        {
            text: "Joki Tugas Makalah, ppt, & Laporan",
            color: "#4db5ff"
        },
        {
            text: "Mahasiswa Uniba Madura",
            color: "#a66cff"
        },
        {
            text: "Teknik Informatika",
            color: "#00c896"
        },
        {
            text: "PHP & MySQL Developer",
            color: "#ffd166"
        }
    ];

    let wordIndex = 0;
    let charIndex = 0;
    let deleting = false;

    function tick() {
        const current = words[wordIndex];

        el.style.color = current.color;

        if (!deleting) {
            charIndex++;

            el.textContent =
                current.text.substring(0, charIndex);

            if (charIndex === current.text.length) {
                deleting = true;

                setTimeout(tick, 1200);
                return;
            }
        } else {
            charIndex--;

            el.textContent =
                current.text.substring(0, charIndex);

            if (charIndex === 0) {
                deleting = false;

                wordIndex =
                    (wordIndex + 1) % words.length;
            }
        }

        setTimeout(tick, deleting ? 40 : 70);
    }

    tick();
})();


// ========================================
// EFEK KURSOR RIPPLE
// ========================================

(function rippleCursor() {
    let last = 0;

    function spawnRipple(x, y) {
        const ring = document.createElement("span");

        ring.className = "ripple-ring";
        ring.style.left = x + "px";
        ring.style.top = y + "px";

        document.body.appendChild(ring);

        ring.addEventListener("animationend", () => {
            ring.remove();
        });
    }

    // Membuat titik kecil mengikuti kursor.
    const dot = document.createElement("span");

    dot.className = "ripple-dot";

    document.body.appendChild(dot);

    let mx = innerWidth / 2;
    let my = innerHeight / 2;

    let dx = mx;
    let dy = my;

    window.addEventListener("mousemove", (e) => {
        mx = e.clientX;
        my = e.clientY;

        const now = Date.now();

        if (now - last > 90) {
            spawnRipple(mx, my);
            last = now;
        }
    });

    // Membuat efek ketika layar diklik.
    window.addEventListener("click", (e) => {
        spawnRipple(e.clientX, e.clientY);

        setTimeout(() => {
            spawnRipple(e.clientX, e.clientY);
        }, 70);
    });

    // Menggerakkan titik mengikuti kursor.
    function loop() {
        dx += (mx - dx) * 0.25;
        dy += (my - dy) * 0.25;

        dot.style.left = dx + "px";
        dot.style.top = dy + "px";

        requestAnimationFrame(loop);
    }

    loop();
})();


// ========================================
// INISIALISASI HALAMAN
// ========================================

renderServices();
renderSkills();
renderPortfolio();
setStats();
magneticEffect();


// ========================================
// ANIMASI BACKGROUND PARTICLES
// ========================================

const canvas = document.getElementById("particles");
const ctx = canvas ? canvas.getContext("2d") : null;

let w = 0;
let h = 0;
let dpr = 1;

function resizeCanvas() {
    if (!canvas || !ctx) return;

    dpr = Math.min(window.devicePixelRatio || 1, 2);

    w = window.innerWidth;
    h = window.innerHeight;

    canvas.width = Math.floor(w * dpr);
    canvas.height = Math.floor(h * dpr);

    canvas.style.width = w + "px";
    canvas.style.height = h + "px";

    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
}

window.addEventListener("resize", resizeCanvas);

resizeCanvas();

const particles = Array.from({ length: 55 }, () => ({
    x: Math.random() * w,
    y: Math.random() * h,
    r: Math.random() * 2.2 + 0.8,
    vx: (Math.random() - 0.5) * 0.6,
    vy: (Math.random() - 0.5) * 0.6
}));

let running = true;

document.addEventListener("visibilitychange", () => {
    running = !document.hidden;
});

function draw() {
    if (!canvas || !ctx) return;

    if (!running) {
        requestAnimationFrame(draw);
        return;
    }

    ctx.clearRect(0, 0, w, h);

    const isLight =
        document.body.classList.contains("theme-light");

    const dotColor = isLight
        ? "rgba(0,0,0,0.25)"
        : "rgba(255,255,255,0.35)";

    // Menggambar titik partikel.
    ctx.beginPath();

    for (const p of particles) {
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0) p.x = w;
        if (p.x > w) p.x = 0;
        if (p.y < 0) p.y = h;
        if (p.y > h) p.y = 0;

        ctx.moveTo(p.x, p.y);
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
    }

    ctx.fillStyle = dotColor;
    ctx.fill();

    // Menghubungkan partikel dengan garis.
    for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
            const a = particles[i];
            const b = particles[j];

            const dx = a.x - b.x;
            const dy = a.y - b.y;

            const dist = Math.sqrt(dx * dx + dy * dy);

            if (dist < 140) {
                ctx.strokeStyle = isLight
                    ? `rgba(0,0,0,${(1 - dist / 140) * 0.12})`
                    : `rgba(255,255,255,${(1 - dist / 140) * 0.12})`;

                ctx.lineWidth = 1;

                ctx.beginPath();
                ctx.moveTo(a.x, a.y);
                ctx.lineTo(b.x, b.y);
                ctx.stroke();
            }
        }
    }

    requestAnimationFrame(draw);
}

draw();


// ========================================
// EFEK KLIK PADA KARTU
// ========================================

document.querySelectorAll(".feature-card").forEach(card => {
    card.addEventListener("click", () => {
        card.classList.toggle("card-active");
    });
});