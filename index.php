<?php
// Memulai sesi pengguna
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menghubungkan halaman dengan database
require_once "koneksi.php";

// Mengambil data layanan dari database
$query_services = mysqli_query(
    $conn,
    "SELECT * FROM services ORDER BY id ASC"
);

$servicesData = [];

if ($query_services) {
    while ($row = mysqli_fetch_assoc($query_services)) {
        $servicesData[] = [
            "icon" => $row["icon"],
            "title" => $row["title"],
            "description" => $row["description"]
        ];
    }
}

// Mengambil data kemampuan dari database
$query_skills = mysqli_query(
    $conn,
    "SELECT * FROM skills ORDER BY id ASC"
);

$skillsData = [];

if ($query_skills) {
    while ($row = mysqli_fetch_assoc($query_skills)) {
        $skillsData[] = [
            "nama_skill" => $row["nama_skill"],
            "kategori" => $row["kategori"],
            "persentase" => (int) $row["persentase"]
        ];
    }
}

// Mengambil data proyek dari database
$query_projects = mysqli_query(
    $conn,
    "SELECT * FROM projects ORDER BY id DESC"
);

$projectsData = [];

if ($query_projects) {
    while ($row = mysqli_fetch_assoc($query_projects)) {
        $projectsData[] = [
            "title" => $row["nama_proyek"],
            "desc" => $row["deskripsi"],
            "tech" => array_values(array_filter(array_map(
                "trim",
                explode(",", $row["teknologi"])
            ))),
            "live" => $row["link_demo"],
            "code" => $row["link_github"]
        ];
    }
}

// Memeriksa status login pengguna
$sudah_login = isset($_SESSION["id"]);
$role = $_SESSION["role"] ?? "pengunjung";
$nama_user = $_SESSION["nama"] ?? "";
?>

<!-- Memanggil bagian kepala halaman -->
<?php include "includes/header.php"; ?>

<!-- Memanggil menu navigasi -->
<?php include "includes/navbar.php"; ?>

<!-- Mengirim data layanan, kemampuan, dan proyek dari PHP ke JavaScript -->
<script>
    window.servicesFromDatabase = <?= json_encode(
        $servicesData,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    window.skillsFromDatabase = <?= json_encode(
        $skillsData,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    window.projectsFromDatabase = <?= json_encode(
        $projectsData,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;
</script>

<!-- Bagian utama halaman -->
<main class="container py-4 py-lg-5">

    <!-- BAGIAN BERANDA -->
    <section id="home" class="spa-section active-section">
        <div class="row align-items-center g-4 g-lg-5">

            <div class="col-lg-7">
                <div class="hero-card">

                    <p class="pill mb-3">
                        <i class="fa-solid fa-sparkles me-2"></i>
                        <span id="typingText">Web Developer</span>
                        <span class="typing-caret">|</span>
                    </p>

                    <h1 class="display-5 fw-bold mb-3">
                        Saya <span class="text-accent">Bakri Al Bukhari</span>
                    </h1>

                    <p class="lead text-muted-soft mb-4">
                        Saya adalah mahasiswa Informatika yang memiliki ketertarikan pada pengembangan web, teknologi, serta pembuatan website modern, responsif, dan mudah digunakan.
                    </p>

                    <div class="d-flex flex-wrap gap-3">

                        <button class="btn btn-accent is-magnetic"
                                onclick="showSection('portfolio', event)">
                            <i class="fa-solid fa-briefcase me-2"></i>
                            Portfolio Saya
                        </button>

                        <a class="btn btn-outline-accent is-magnetic"
                           href="image/CV_Bakri_Al_Bukhari.pdf" download>
                            <i class="fa-solid fa-download me-2"></i>
                            Download CV
                        </a>

                    </div>

                    <div class="mini-stats mt-4">
                        <div class="mini-stat">
                            <div class="mini-stat-icon">
                                <i class="fa-solid fa-bolt"></i>
                            </div>

                            <div>
                                <div class="mini-stat-title">Focus</div>
                                <div class="mini-stat-value">Pengembangan diri</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-5">
                <div class="profile-wrap pro-tilt" id="profileWrap">

                    <div class="profile-orbit">
                        <span class="orb o1"></span>
                        <span class="orb o2"></span>
                        <span class="orb o3"></span>
                    </div>

                    <div class="profile-ring"></div>

                    <img src="image/akky.jpeg"
                         alt="Bakri Al Bukhari"
                         class="profile-img">

                </div>
            </div>

        </div>
    </section>

    <!-- BAGIAN LAYANAN -->
    <section id="services" class="spa-section">

        <div class="section-head">
            <h2 class="section-title">Layanan Saya</h2>
            <p class="section-sub">
                Apa yang bisa saya lakukan untuk Anda
            </p>
        </div>

        <!-- Menampilkan data layanan dari database -->
        <div id="servicesContainer" class="row g-4"></div>

    </section>

    <!-- BAGIAN TENTANG SAYA -->
    <section id="about" class="spa-section">

        <div class="section-head">
            <h2 class="section-title">Tentang Saya</h2>
        </div>

        <div class="card card-glass p-4 p-lg-5">

            <div class="row g-4 align-items-center">

                <div class="col-lg-4">

                    <div class="about-badge">
                        <i class="fa-solid fa-user-astronaut me-2"></i>
                        Mahasiswa Teknik Informatika
                    </div>

                    <div class="about-badge mt-2">
                        <i class="fa-solid fa-location-dot me-2"></i>
                        Sumenep
                    </div>

                </div>

                <div class="col-lg-8">

                    <p class="mb-0 text-muted-soft">
                        Halo, saya <b>Bakri Al Bukhari</b> 👋
                        <br><br>

                        Saya adalah mahasiswa Informatika yang memiliki ketertarikan pada teknologi, pengembangan website, dan pengelolaan database.

                        Saya senang membuat website modern, mempelajari teknologi baru, serta mengembangkan kemampuan di bidang pemrograman.

                        <br><br>
                        Terus belajar, berkarya, dan berkembang.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- BAGIAN KEMAMPUAN -->
    <section id="skills" class="spa-section">

        <div class="section-head">
            <h2 class="section-title">My Skills</h2>

            <p class="section-sub">
                Alat dan Teknologi yang Saya Gunakan.
            </p>
        </div>

        <div id="skillsContainer" class="row g-4"></div>

    </section>

    <!-- BAGIAN PORTFOLIO -->
    <section id="portfolio" class="spa-section">

        <div class="section-head">
            <h2 class="section-title">Portfolio Saya</h2>

            <p class="section-sub">
                Beberapa Hasil Karya Terbaru Saya.
            </p>
        </div>

        <div id="portfolioContainer" class="row g-4"></div>

    </section>

    <!-- BAGIAN KONTAK -->
    <section id="contact" class="spa-section">

        <div class="section-head">
            <h2 class="section-title">Kontak Saya</h2>

            <p class="section-sub">
                Mari Wujudkan Ide Bersama
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-5">

                <div class="card card-glass p-4 h-100">

                    <h5 class="fw-semibold mb-3">Ayo Ngobrol</h5>

                    <p class="text-muted-soft">
                        Jangan ragu untuk menghubungi saya jika ingin bekerja sama, membahas proyek, atau sekadar berbincang santai.
                    </p>

                    <div class="contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span>akkymdr@gmail.com</span>
                    </div>

                    <div class="contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <span>+62 82326964276</span>
                    </div>

                    <div class="contact-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Sumenep</span>
                    </div>

                </div>

            </div>

            <div class="col-lg-7">

                <div class="card card-glass p-4 h-100">

                    <form id="contactForm" class="row g-3">

                        <div class="col-md-6">
                            <input type="text"
                                   id="name"
                                   class="form-control form-control-glass"
                                   placeholder="Your Name"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <input type="email"
                                   id="email"
                                   class="form-control form-control-glass"
                                   placeholder="Your Email"
                                   required>
                        </div>

                        <div class="col-12">
                            <textarea id="message"
                                      class="form-control form-control-glass"
                                      rows="5"
                                      placeholder="Your Message"
                                      required></textarea>
                        </div>

                        <div class="col-12 d-flex align-items-center gap-3">

                            <button type="submit" class="btn btn-accent is-magnetic">
                                <i class="fa-solid fa-paper-plane me-2"></i>
                                Send Message
                            </button>

                            <span id="form-message" class="small"></span>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>

</main>

<!-- Memanggil bagian bawah halaman -->
<?php include "includes/footer.php"; ?>