<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kriteria - Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            position: relative;
            color: #fff;
            overflow-y: auto;
        }

        /* Floating shapes */
        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: 0.05;
            z-index: 0;
            animation: float 25s infinite alternate;
        }

        body::before {
            width: 500px;
            height: 500px;
            background: #fff;
            top: -150px;
            left: -150px;
        }

        body::after {
            width: 700px;
            height: 700px;
            background: #fffc;
            bottom: -200px;
            right: -200px;
            animation-delay: 12s;
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
            }

            100% {
                transform: translateY(60px) translateX(60px) rotate(45deg);
            }
        }

        /* Container & Card */
        .container-main {
            max-width: 1200px;
            margin: auto;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .card {
            border-radius: 1.5rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s, box-shadow 0.3s;
            padding: 2rem;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5);
        }

        /* Buttons */
        .btn-modern {
            border-radius: 50px;
            padding: 0.6rem 1.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }

        .btn-modern:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.3);
        }

        .btn-modern i {
            transition: transform 0.3s;
        }

        .btn-modern:hover i {
            transform: rotate(-20deg) scale(1.3);
        }

        /* Table */
        table.dataTable thead {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
        }

        table.dataTable tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transition: background-color 0.3s;
        }

        /* Responsive */
        @media(max-width: 576px) {
            .card {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="container-main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Daftar Kriteria</h2>
            <div class="d-flex gap-2">
                <a href="/dashboard" class="btn btn-secondary btn-modern"><i class="bi bi-arrow-left-circle"></i> Dashboard</a>
                <a href="/criteria/create" class="btn btn-success btn-modern"><i class="bi bi-plus-circle"></i> Tambah Kriteria</a>
            </div>
        </div>

        <div class="card">
            <table id="criteriaTable" class="table table-hover table-borderless align-middle text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Tipe</th>
                        <th>Bobot</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($criteria as $index => $c): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($c['code']) ?></td>
                            <td><?= esc($c['name']) ?></td>
                            <td><?= esc($c['type']) ?></td>
                            <td><?= esc($c['weight']) ?></td>
                            <td>
                                <a href="/criteria/edit/<?= $c['id'] ?>" class="btn btn-sm btn-primary me-1"><i class="bi bi-pencil-square"></i></a>
                                <a href="/criteria/delete/<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kriteria ini?')"><i class="bi bi-trash"></i></a>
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
            $('#criteriaTable').DataTable({
                paging: true,
                searching: true,
                info: false,
                lengthChange: false
            });
        });
    </script>

</body>

</html>