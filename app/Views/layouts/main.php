<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'SPK PIP' ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: #343a40;
            color: #fff;
            transition: all 0.3s;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #3b4148;
            text-align: center;
            font-weight: bold;
        }

        #sidebar ul li a {
            color: #fff;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        #sidebar ul li a:hover {
            background: #495057;
        }

        #sidebar ul li.active>a {
            background: #495057;
        }

        #content {
            width: 100%;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        #sidebarCollapse {
            background: #343a40;
            color: #fff;
            border: none;
            border-radius: 5px;
            width: 40px;
            height: 40px;
            cursor: pointer;
        }

        #sidebarCollapse:hover {
            background: #495057;
        }

        @media(max-width:768px) {
            #sidebar {
                margin-left: -250px
            }

            #sidebar.active {
                margin-left: 0
            }
        }
    </style>
</head>

<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header"><i class="bi bi-mortarboard-fill"></i> SPK PIP</div>
            <ul class="list-unstyled components">
                <li class="<?= (uri_string() == 'dashboard') ? 'active' : '' ?>"><a href="/dashboard"><i class="bi bi-house-fill"></i> Dashboard</a></li>
                <li class="<?= (uri_string() == 'students') ? 'active' : '' ?>"><a href="/students"><i class="bi bi-people-fill"></i> Siswa</a></li>
                <li class="<?= (uri_string() == 'criteria') ? 'active' : '' ?>"><a href="/criteria"><i class="bi bi-list-check"></i> Kriteria</a></li>
                <li class="<?= (uri_string() == 'scores') ? 'active' : '' ?>"><a href="/scores"><i class="bi bi-journal-text"></i> Penilaian</a></li>
                <li class="<?= (uri_string() == 'saw') ? 'active' : '' ?>"><a href="/saw"><i class="bi bi-bar-chart-fill"></i> Hasil SAW</a></li>
                <li class="<?= (uri_string() == 'report') ? 'active' : '' ?>"><a href="/report"><i class="bi bi-file-earmark-text"></i> Laporan</a></li>
                <li class="<?= (uri_string() == 'users') ? 'active' : '' ?>"><a href="/users"><i class="bi bi-person-badge-fill"></i> User</a></li>
                <li><a href="/auth/logout"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn"><i class="bi bi-list"></i></button>
                    <h4 class="ms-3"><?= $title ?? '' ?></h4>
                    <div class="collapse navbar-collapse justify-content-end">
                        <ul class="navbar-nav">
                            <li class="nav-item"><span class="nav-link"><i class="bi bi-person-circle"></i> <?= session()->get('username') ?></span></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebarToggle = document.getElementById('sidebarCollapse');
        const sidebar = document.getElementById('sidebar');
        sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('active'));
    </script>
</body>

</html>