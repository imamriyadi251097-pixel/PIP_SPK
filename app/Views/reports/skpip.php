<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>SK PIP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap untuk styling tombol -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        h2,
        h3 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: center;
        }

        .section-title {
            margin-top: 30px;
            margin-bottom: 10px;
            font-weight: bold;
            background-color: #f2f2f2;
            padding: 5px;
        }

        .ttd {
            margin-top: 50px;
            width: 50%;
            float: right;
            text-align: center;
        }

        .btn-back {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <!-- Tombol kembali -->
    <a href="<?= base_url('reports') ?>" class="btn btn-secondary btn-back">
        <i class="bi bi-arrow-left"></i> Kembali ke Reports
    </a>

    <h2>SURAT KEPUTUSAN</h2>
    <h3>Penerima PIP Tahun <?= date('Y') ?></h3>

    <!-- TABEL LAYAK -->
    <div class="section-title">Daftar Siswa Layak</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Nilai SAW</th>
                <th>Ranking</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($layak as $s): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($s['nisn']) ?></td>
                    <td><?= esc($s['name']) ?></td>
                    <td><?= esc($s['kelas']) ?></td>
                    <td><?= number_format($s['score'], 2, ',', '.') ?></td>
                    <td><?= $s['ranking'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($layak)): ?>
                <tr>
                    <td colspan="6">Tidak ada siswa layak</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- TABEL TIDAK LAYAK -->
    <div class="section-title">Daftar Siswa Tidak Layak</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Nilai SAW</th>
                <th>Ranking</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($tidakLayak as $s): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($s['nisn']) ?></td>
                    <td><?= esc($s['name']) ?></td>
                    <td><?= esc($s['kelas']) ?></td>
                    <td><?= number_format($s['score'], 2, ',', '.') ?></td>
                    <td><?= $s['ranking'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($tidakLayak)): ?>
                <tr>
                    <td colspan="6">Tidak ada siswa tidak layak</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="ttd">
        <p>Tanggal: <?= $tanggal ?></p>
        <p>Kepala Sekolah</p>
        <br><br><br>
        <p><strong><?= $kepalaSekolah ?></strong></p>
    </div>

</body>

</html>