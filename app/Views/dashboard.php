<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard SPK PIP Premium</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            margin: 0;
        }

        /* ================= SIDEBAR ================= */
        #sidebar {
            width: 260px;
            background: linear-gradient(180deg, #4e73df, #1a3b8b);
            color: #fff;
            position: fixed;
            height: 100vh;
            transition: .4s;
            box-shadow: 4px 0 15px rgba(0, 0, 0, .2);
        }

        #sidebar.active {
            margin-left: -260px;
        }

        #sidebar .sidebar-header {
            padding: 25px;
            font-size: 1.4rem;
            font-weight: bold;
            text-align: center;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
        }

        #sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        #sidebar ul li a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            margin: 6px 10px;
            transition: .3s;
        }

        #sidebar ul li a:hover,
        #sidebar ul li.active a {
            background: rgba(255, 255, 255, .15);
            padding-left: 35px;
        }

        /* ================= CONTENT ================= */
        #content {
            margin-left: 260px;
            padding: 25px;
            transition: .4s;
        }

        /* ================= CARD ================= */
        .dashboard-card {
            border-radius: 15px;
            color: #fff;
            transition: .3s;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
        }

        .dashboard-card:hover {
            transform: scale(1.05);
        }

        .card-icon {
            font-size: 2.2rem;
        }

        /* ================= TOP PERFORMER ================= */
        .top-performer-card {
            background: linear-gradient(135deg, #f6d365, #fda085);
            color: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
        }

        /* ================= SAW STATISTIC ================= */
        .saw-card {
            border-radius: 16px;
            overflow: hidden;
        }

        .saw-card .card-header {
            background: linear-gradient(135deg, #4e73df, #1a3b8b);
            color: #fff;
            padding: 18px 22px;
        }

        .ranking-item {
            display: flex;
            align-items: center;
            background: #fff;
            padding: 10px 14px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
            margin-bottom: 10px;
        }

        .rank-badge {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #4e73df;
            color: #fff;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rank-1 {
            background: linear-gradient(135deg, #f6d365, #fda085);
            color: #000;
        }

        /* ================= RESPONSIVE ================= */
        @media(max-width:768px) {
            #sidebar {
                margin-left: -260px;
            }

            #sidebar.active {
                margin-left: 0;
            }

            #content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <!-- ================= SIDEBAR ================= -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-mortarboard-fill me-2"></i>SPK PIP
        </div>
        <ul>
            <li class="active"><a href="<?= base_url('dashboard') ?>"><i class="bi bi-house-fill me-2"></i>Dashboard</a></li>
            <li><a href="<?= base_url('students') ?>"><i class="bi bi-people-fill me-2"></i>Siswa</a></li>
            <li><a href="<?= base_url('criteria') ?>"><i class="bi bi-list-check me-2"></i>Kriteria</a></li>
            <li><a href="<?= base_url('scores') ?>"><i class="bi bi-journal-text me-2"></i>Penilaian</a></li>
            <li><a href="<?= base_url('saw') ?>"><i class="bi bi-bar-chart-fill me-2"></i>Hasil SAW</a></li>
            <li><a href="<?= base_url('reports') ?>"><i class="bi bi-file-earmark-text me-2"></i>Laporan</a></li>
            <li><a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
    </nav>

    <!-- ================= CONTENT ================= -->
    <div id="content">

        <!-- ================= NAVBAR ATAS (ASLI & UTUH) ================= -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm rounded mb-4">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn btn-primary">
                    <i class="bi bi-list"></i>
                </button>

                <h5 class="ms-3 mb-0 fw-bold">
                    DASHBOARD SPK PIP MI MUHAMMADIYAH KADURANCA
                </h5>

                <div class="collapse navbar-collapse justify-content-end">
                    <ul class="navbar-nav align-items-center">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                                <img src="<?= session()->get('user_photo') ?? '/images/default-profile.png' ?>"
                                    class="rounded-circle me-2" width="40" height="40">
                                <span><?= session()->get('username') ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li class="px-3 py-2">
                                    <strong><?= session()->get('username') ?></strong><br>
                                    <small class="text-muted"><?= session()->get('email') ?></small>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="/profile">Atur Profil</a></li>
                                <li><a class="dropdown-item" href="/profile/photo">Ubah Foto</a></li>
                                <li><a class="dropdown-item text-danger" href="/logout">Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- ================= INFO CARDS ================= -->
        <div class="row g-4 mb-4">
            <?php
            $cards = [
                ['Total Siswa', $totalSiswa, 'bi-people-fill', '#4e73df'],
                ['Total Kriteria', $totalKriteria, 'bi-list-check', '#1cc88a'],
                ['Nilai Terinput', $nilaiTerinput, 'bi-journal-text', '#f6c23e'],
                ['Hasil SAW', $hasilSaw, 'bi-bar-chart-fill', '#e74a3b']
            ];
            foreach ($cards as $c):
            ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card dashboard-card" style="background:<?= $c[3] ?>">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6><?= $c[0] ?></h6>
                                <h4><?= $c[1] ?></h4>
                            </div>
                            <i class="bi <?= $c[2] ?> card-icon"></i>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>

        <!-- ================= TOP PERFORMER ================= -->
        <div class="card top-performer-card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Top Performer</h6>
                    <h4><?= $topPerformer['student_name'] ?> (<?= $topPerformer['score'] ?>)</h4>
                </div>
                <i class="bi bi-trophy-fill card-icon"></i>
            </div>
        </div>

        <!-- ================= STATISTIK SAW ================= -->
        <div class="card saw-card shadow">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-bar-chart-fill me-2"></i>Statistik SAW
                    </h6>
                    <small>Top 5 Siswa Nilai Tertinggi</small>
                </div>
                <span class="badge bg-warning text-dark px-3 py-2">TOP 5</span>
            </div>

            <div class="card-body bg-light">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <canvas id="sawChart" height="130"></canvas>
                    </div>
                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <?php foreach ($chartLabels as $i => $siswa): ?>
                            <div class="ranking-item">
                                <span class="rank-badge <?= $i == 0 ? 'rank-1' : '' ?>">
                                    <?= $i + 1 ?>
                                </span>
                                <div class="ms-2">
                                    <strong><?= esc($siswa) ?></strong><br>
                                    <small>Skor SAW: <?= esc($chartData[$i]) ?></small>
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= SCRIPT ================= -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarCollapse').onclick = () =>
            document.getElementById('sidebar').classList.toggle('active');

        const ctx = document.getElementById('sawChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(78,115,223,0.9)');
        gradient.addColorStop(1, 'rgba(78,115,223,0.3)');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartLabels) ?>,
                datasets: [{
                    data: <?= json_encode($chartData) ?>,
                    backgroundColor: gradient,
                    borderRadius: 12
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>