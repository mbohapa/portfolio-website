<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cobra Corps | Official Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container">
            <img src="gambar/Cobra Corps Fix.png" class="rounded-circle me-2" width="50" alt="Logo">
            <a class="navbar-brand fw-bold text-uppercase" href="#home">Cobra Corps</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HOME SECTION -->
    <section id="home" class="vh-100 d-flex align-items-center bg-dark text-white text-center">
        <div class="container">
            <img src="gambar/Cobra Corps Fix.png" class="rounded-circle mb-4" width="150" alt="Profile">
            <h1 class="fw-bold">Welcome to</h1>
            <h1 class="fw-bold">C O B R A C O R P S</h1>
            <p class="lead">"Karena kami banyak bisanya"</p>
            <a href="#projects" class="btn btn-danger mt-3">View Our Work</a>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-danger">About Cobra Corps</h2>
                <p class="text-secondary">Kerahasiaan. Profesionalitas. Integritas Sejak 1965.</p>
            </div>

            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="gambar/Cobra Corps Fix.png" alt="Sejarah Cobra Corps" class="img-fluid rounded shadow">
                </div>
                <div class="col-md-6">
                    <h3 class="fw-bold text-danger mb-3">Sejarah Kami</h3>
                    <p class="text-secondary fs-5">
                        Berdiri sejak <strong>1965</strong>, <span class="text-dark fw-semibold">Cobra Corps</span>
                        berawal dari
                        sebuah komunitas kecil dengan tekad kuat untuk mengabdi kepada masyarakat.
                        Melalui dedikasi dan kerja keras, komunitas ini berkembang menjadi perusahaan profesional
                        yang melayani berbagai bidang jasa dengan penuh integritas.
                    </p>
                    <p class="text-secondary fs-5">
                        Dengan semangat <span class="text-danger">merah</span> yang membara, kami menjunjung
                        tinggi nilai <span class="text-dark fw-semibold">Kerahasiaan</span>,
                        <span class="text-dark fw-semibold">Profesionalitas</span>, dan
                        <span class="text-dark fw-semibold">Integritas</span>.
                    </p>
                </div>
            </div>

            <div class="row text-center mt-5">
                <div class="col-md-4">
                    <div class="p-4 border border-danger rounded-3">
                        <h4 class="text-danger fw-bold">Rahasia Terjaga</h4>
                        <p>Setiap klien kami dijamin kerahasiaannya dengan sepenuh tanggung jawab.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 border border-danger rounded-3">
                        <h4 class="text-danger fw-bold">Profesional</h4>
                        <p>Kami memberikan hasil terbaik dengan standar kerja tinggi dan tepat waktu.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 border border-danger rounded-3">
                        <h4 class="text-danger fw-bold">Integritas</h4>
                        <p>Konsistensi dan tanggung jawab adalah nilai utama dalam setiap tindakan kami.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROJECTS SECTION -->
    <section id="projects" class="py-5 bg-dark text-white">
        <div class="container">
            <h2 class="text-center mb-4 text-danger">Few most job of what we do</h2>
            <p class="text-center mb-5 text-secondary">
                The most job we used to
            </p>

            <div class="row g-4" id="projectList">
                <!-- Project 1 -->

                <?php
                include ("config.php");
                // Ambil semua data dari tabel
                $sql = "SELECT gambar, judul, deskripsi FROM cobracorps.myjob"; // jika tabel kamu namanya bukan "projects", ubah di sini
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '
                            <div class="col-md-4">
                            <div class="card shadow-sm h-100">
                            <img src="' . htmlspecialchars($row['gambar']) . '" class="card-img-top" alt="' . htmlspecialchars($row['judul']) . '">
                            <div class="card-body">
                            <h5 class="card-title text-dark">' . htmlspecialchars($row['judul']) . '</h5>
                            <p class="card-text text-dark">' . htmlspecialchars($row['deskripsi']) . '</p>
                            </div>
                            </div>
                            </div>';
                    }
                } else {
                    echo "<p class='text-center text-muted'>Belum ada data proyek.</p>";
                }

                $conn->close();
                ?>

            <!-- Grafik Statistik -->
            <!-- Grafik Statistik -->
<canvas id="projectChart" width="400" height="200" class="mt-5"></canvas>

<?php
// Ambil data untuk chart dari database

include ("config.php");
$chartQuery = "SELECT Nama, Jumlah FROM cobracorps.grafik";
$chartResult = $conn->query($chartQuery);

$labels = [];
$data = [];

if ($chartResult->num_rows > 0) {
    while ($row = $chartResult->fetch_assoc()) {
        $labels[] = $row['Nama'];
        $data[] = $row['Jumlah'];
    }
}

// Kirim data ke JavaScript
echo "<script>
    const chartLabels = " . json_encode($labels) . ";
    const chartData = " . json_encode($data) . ";
</script>";

$conn->close();
?>

        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-5 bg-dark text-white">
        <div class="container">
            <h2 class="text-center mb-4 text-danger">Contact Us</h2>

            <form id="contactForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea id="message" name="message" class="form-control" rows="4" required></textarea>
                </div>

                <button type="submit" class="btn btn-danger w-100">Send</button>
            </form>

            <!-- Tempat pesan terima kasih muncul -->
            <div id="thankYouMessage" class="text-center mt-4" style="display: none;">
                <h4 class="text-success">Thank you for trusting us.<br>We will get back to you within 1–2 business days.
                </h4>
            </div>
        </div>
    </section>

    <script>
        // Tangani event submit form
        document.getElementById("contactForm").addEventListener("submit", function (event) {
            event.preventDefault(); // Mencegah reload halaman

            // (opsional) bisa tambahkan pengiriman data ke server di sini nanti

            // Sembunyikan form
            this.style.display = "none";

            // Tampilkan pesan terima kasih
            document.getElementById("thankYouMessage").style.display = "block";
        });
    </script>

    <!-- FOOTER -->
    <footer class="bg-danger text-white text-center py-3">
        <p class="mb-0">&copy; 2025 Cobra Corps | Born to Fullfill Your Need Anything & Anytime
    </footer>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        console.log("Website Cobra Corps aktif!");

        // Smooth scroll
        $(document).ready(function () {
            $("a.nav-link").on("click", function (e) {
                if (this.hash !== "") {
                    e.preventDefault();
                    $("html, body").animate({
                        scrollTop: $(this.hash).offset().top - 70
                    }, 800);
                }
            });
        });

        // Chart.js
        const ctx = document.getElementById('projectChart').getContext('2d');
let projectChart; // simpan instance chart

// Fungsi ambil data terbaru
async function fetchChartData() {
    const response = await fetch('get_chart_data.php');
    const result = await response.json();
    return result;
}

// Fungsi update chart
async function updateChart() {
    const result = await fetchChartData();

    if (projectChart) {
        // Update data chart yang sudah ada
        projectChart.data.labels = result.labels;
        projectChart.data.datasets[0].data = result.data;
        projectChart.update();
    } else {
        // Buat chart baru pertama kali
        projectChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: result.labels,
                datasets: [{
                    label: 'Jumlah Proyek',
                    data: result.data,
                    backgroundColor: [
                        '#FFD700', '#8B0000', '#A52A2A', '#DC143C',
                        '#800000', '#FF4500', '#C71585', '#B22222', '#CD5C5C'
                    ]
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: 'white' },
                        grid: { color: 'rgba(255,255,255,0.2)' }
                    },
                    x: {
                        ticks: { color: 'white' },
                        grid: { color: 'rgba(255,255,255,0.1)' }
                    }
                },
                plugins: {
                    legend: { labels: { color: 'white' } }
                }
            }
        });
    }
}

// Jalankan pertama kali
updateChart();

// Auto-update setiap 5 detik (bisa kamu ubah)
setInterval(updateChart, 5000);

        // Form alert
        document.getElementById("contactForm").addEventListener("submit", function (e) {
            e.preventDefault();
            const name = document.getElementById("name").value;
            alert("Terima kasih, " + name + "! Pesanmu telah terkirim.");

        });
        // Tombol More/Less untuk Project Section
        document.getElementById("toggleMore").addEventListener("click", function () {
            const extraJobs = document.querySelectorAll(".extra-job");
            const isHidden = extraJobs[0].classList.contains("d-none");

            extraJobs.forEach(job => {
                job.classList.toggle("d-none");
            });

            // Ubah teks tombol
            this.textContent = isHidden ? "Less" : "More";

            // Smooth scroll ke bagian tombol agar tampak rapi
            this.scrollIntoView({ behavior: "smooth", block: "center" });
        });

    </script>

</body>

</html>