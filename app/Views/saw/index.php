<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Perhitungan SAW</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            padding: 40px 10px;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #667eea, #764ba2, #89f7fe, #66a6ff);
            background-size: 400% 400%;
            animation: gradientBG 20s ease infinite;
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
            max-width: 1000px;
            margin: auto;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        table th {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: #fff;
            text-align: center;
        }

        table,
        th,
        td {
            color: #fff;
            vertical-align: middle;
            text-align: center;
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
    </style>
</head>

<body>

    <div class="table-container">

        <h3 class="text-center text-white mb-4">
            <i class="bi bi-bar-chart-line-fill"></i>
            Hasil Perhitungan SAW – Penentuan PIP
        </h3>

        <?php
        // =============================
        // LOGIKA KELAYAKAN PIP
        // =============================
        $total = count($results);
        $kuotaPersen = 0.3; // 30%
        $batasLayak = ceil($total * $kuotaPersen);
        ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Nama Siswa</th>
                        <th>Nilai SAW</th>
                        <th>Status PIP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($results)): ?>
                        <?php foreach ($results as $r): ?>
                            <?php
                            $rank = $r['ranking'];
                            $status = ($rank <= $batasLayak) ? 'LAYAK' : 'TIDAK LAYAK';
                            ?>
                            <tr>
                                <td>
                                    <?php if ($rank <= 3): ?>
                                        <span class="badge-ranking rank-<?= $rank ?>">
                                            <i class="bi bi-trophy-fill"></i> <?= $rank ?>
                                        </span>
                                    <?php else: ?>
                                        <?= $rank ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($r['student_name']) ?></td>
                                <td><?= number_format($r['score'], 6, ',', '.') ?></td>
                                <td>
                                    <?php if ($status === 'LAYAK'): ?>
                                        <span class="badge badge-layak">LAYAK</span>
                                    <?php else: ?>
                                        <span class="badge badge-tidak">TIDAK LAYAK</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Data tidak tersedia</td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="/dashboard" class="btn btn-light">
                <i class="bi bi-house-door-fill"></i> Kembali ke Dashboard
            </a>
        </div>

    </div>

</body>

</html>