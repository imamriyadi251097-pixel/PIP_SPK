<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        /* Body & Background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            position: relative;
            overflow-x: hidden;
        }

        /* Floating abstract shapes */
        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
            animation: float 20s infinite alternate;
        }

        body::before {
            width: 500px;
            height: 500px;
            background: #ffffff;
            top: -150px;
            left: -150px;
        }

        body::after {
            width: 700px;
            height: 700px;
            background: #fffc;
            bottom: -200px;
            right: -200px;
            animation-delay: 10s;
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
            }

            100% {
                transform: translateY(50px) translateX(50px) rotate(45deg);
            }
        }

        /* Container */
        .container-main {
            max-width: 1300px;
            margin: auto;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        /* Card */
        .card {
            border-radius: 1rem;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        /* Buttons */
        .btn-modern {
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Stats Card */
        .stats-card {
            color: white;
            transition: transform 0.3s;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        }

        /* Table */
        table.dataTable thead {
            background: linear-gradient(90deg, #4e54c8, #8f94fb);
            color: white;
        }

        table.dataTable tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transition: background-color 0.3s;
        }

        /* Stats Gradient Backgrounds */
        .stats-card.total-siswa {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
        }

        .stats-card.total-kelas {
            background: linear-gradient(135deg, #f7971e, #ffd200);
        }

        .stats-card.gender {
            background: linear-gradient(135deg, #00b09b, #96c93d);
        }
    </style>
</head>

<body>
    <div class="container-main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Dashboard Siswa Premium</h2>
            <div class="d-flex gap-2">
                <a href="/dashboard" class="btn btn-secondary btn-modern"><i class="bi bi-arrow-left-circle"></i> Dashboard</a>
                <a href="/students/create" class="btn btn-success btn-modern"><i class="bi bi-plus-circle"></i> Tambah Siswa</a>
            </div>
        </div>

        <!-- Card Statistik -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card stats-card total-siswa p-4 text-center">
                    <h5>Total Siswa</h5>
                    <h2><?= count($students) ?></h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stats-card total-kelas p-4 text-center">
                    <h5>Total Kelas</h5>
                    <h2>10</h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stats-card gender p-4 text-center">
                    <h5>Perempuan / Laki-laki</h5>
                    <h2>50 / 45</h2>
                </div>
            </div>
        </div>

        <!-- Tabel Interaktif -->
        <div class="card p-4">
            <table id="studentsTable" class="table table-hover table-borderless align-middle text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $index => $s): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($s['nisn']) ?></td>
                            <td><?= esc($s['name']) ?></td>
                            <td><?= esc($s['kelas']) ?></td>
                            <td><?= esc($s['gender']) ?></td>
                            <td><?= esc($s['alamat']) ?></td>
                            <td>
                                <a href="/students/edit/<?= $s['id'] ?>" class="btn btn-sm btn-primary me-1"><i class="bi bi-pencil-square"></i></a>
                                <a href="/students/delete/<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus siswa ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#studentsTable').DataTable({
                paging: true,
                searching: true,
                info: false,
                lengthChange: false
            });
        });
    </script>

</body>

</html>