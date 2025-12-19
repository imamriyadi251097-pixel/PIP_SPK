<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan PIP – Hasil Perhitungan SAW</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #667eea, #764ba2, #89f7fe, #66a6ff);
            background-size: 400% 400%;
            animation: gradientBG 20s ease infinite;
            min-height: 100vh;
            padding: 25px 10px;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .table-container {
            max-width: 1200px;
            margin: auto;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        h3 {
            text-align: center;
            color: #fff;
            margin-bottom: 25px;
        }

        table th {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: #fff;
            text-align: center;
        }

        table td {
            color: #fff;
            vertical-align: middle;
        }

        table tbody tr:hover {
            background: rgba(255, 255, 255, 0.15);
            transition: 0.3s;
        }

        .badge-ranking {
            padding: 6px 12px;
            border-radius: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .rank-1 {
            background: #ffd700;
            color: #000;
        }

        .rank-2 {
            background: #c0c0c0;
            color: #000;
        }

        .rank-3 {
            background: #cd7f32;
            color: #fff;
        }

        .badge-layak {
            background: #198754;
        }

        .badge-tidak {
            background: #dc3545;
        }

        .btn-action {
            border-radius: 12px;
            padding: 8px 18px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            color: #fff;
        }

        .btn-pdf {
            background: #dc3545;
        }

        .btn-pdf:hover {
            background: #bb2d3b;
        }

        .btn-excel {
            background: #198754;
        }

        .btn-excel:hover {
            background: #157347;
        }

        .btn-dashboard {
            background: #6c757d;
        }

        .btn-dashboard:hover {
            background: #5a6268;
        }

        @media(max-width:768px) {
            .btn-action {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="table-container">

        <!-- TITLE -->
        <h3><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan PIP – Hasil Perhitungan SAW</h3>

        <!-- ACTION BUTTONS -->
        <div class="row mb-3 g-2 text-center">
            <div class="col-md-4 col-12">
                <a href="<?= base_url('reports/skpip') ?>" class="btn btn-action btn-pdf w-100">
                    <i class="bi bi-file-earmark-pdf-fill"></i> Cetak SK PIP
                </a>
            </div>
            <div class="col-md-4 col-12">
                <a href="<?= base_url('reports/excel-dapodik') ?>" class="btn btn-action btn-excel w-100">
                    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel Dapodik
                </a>
            </div>
            <div class="col-md-4 col-12">
                <a href="<?= base_url('dashboard') ?>" class="btn btn-action btn-dashboard w-100">
                    <i class="bi bi-house-fill"></i> Kembali Dashboard
                </a>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Nilai</th>
                        <th>Ranking</th>
                        <th>Status PIP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = count($results);
                    $batasLayak = ceil($total * 0.3);
                    $no = 1;
                    ?>
                    <?php if (!empty($results)): ?>
                        <?php foreach ($results as $r):
                            $rank = $r['ranking'] ?? '-';
                            $status = ($rank <= $batasLayak) ? 'LAYAK' : 'TIDAK LAYAK';
                            $badge = match ($rank) {
                                1 => 'rank-1',
                                2 => 'rank-2',
                                3 => 'rank-3',
                                default => ''
                            };
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($r['nisn'] ?? '-') ?></td>
                                <td><?= esc($r['name'] ?? '-') ?></td>
                                <td><?= isset($r['score']) ? number_format($r['score'], 2, ',', '.') : '-' ?></td>
                                <td>
                                    <?php if ($rank >= 1 && $rank <= 3): ?>
                                        <span class="badge-ranking <?= $badge ?>"><i class="bi bi-trophy-fill"></i> <?= $rank ?></span>
                                    <?php else: ?>
                                        <?= $rank ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= ($status === 'LAYAK') ? 'badge-layak' : 'badge-tidak' ?>">
                                        <?= $status ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-white">Data tidak tersedia</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>