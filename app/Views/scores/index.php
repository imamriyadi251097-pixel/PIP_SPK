<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Penilaian - Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
        }

        .container-main {
            max-width: 1200px;
            margin: auto;
            padding: 2rem;
        }

        .card {
            border-radius: 1.5rem;
            background: linear-gradient(135deg, #8f94fb, #4e54c8);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            padding: 2rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.6);
        }

        .btn-modern {
            border-radius: 50px;
            padding: 0.6rem 1.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            border: none;
            color: #fff;
            text-decoration: none;
        }

        .btn-modern:hover {
            transform: translateY(-3px) scale(1.05);
            background: linear-gradient(135deg, #185a9d, #43cea2);
        }

        .btn-modern i {
            transition: transform 0.3s;
        }

        .btn-modern:hover i {
            transform: rotate(-20deg) scale(1.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 1rem;
            overflow: hidden;
            background: #2e2b5f;
        }

        table th,
        table td {
            padding: 12px 15px;
            text-align: center;
            color: #fff;
        }

        table th {
            background: linear-gradient(135deg, #43cea2, #185a9d);
        }

        table tr:hover {
            background-color: #5a4b9c;
            transition: background-color 0.3s;
        }

        input.form-control {
            border-radius: 0.5rem;
            border: 1px solid #43cea2;
            background-color: #3a3570;
            color: #fff;
        }

        input.form-control:focus {
            border-color: #185a9d;
            box-shadow: 0 0 8px rgba(67, 206, 162, 0.6);
            background-color: #3a3570;
            color: #fff;
        }

        input.rupiah,
        input.persen {
            color: #fff;
            text-align: right;
        }

        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
    <div class="container-main">
        <div class="card">
            <div class="d-flex justify-content-between mb-4">
                <h2>Input Penilaian</h2>
                <a href="/dashboard" class="btn btn-modern"><i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard</a>
            </div>
            <form action="/scores/save" method="post">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless align-middle text-center">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <?php foreach ($criteria as $c): ?>
                                    <th>
                                        <?php
                                        $icon = '';
                                        if ($c['name'] == 'Kehadiran') $icon = '<i class="bi bi-check-circle"></i>';
                                        elseif ($c['name'] == 'Pendapatan Orang Tua') $icon = '<i class="bi bi-cash-stack"></i>';
                                        elseif ($c['name'] == 'Jarak Rumah') $icon = '<i class="bi bi-house"></i>';
                                        ?>
                                        <?= $icon ?> <?= esc($c['name']) ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $s): ?>
                                <tr>
                                    <td class="text-start"><?= esc($s['name']) ?></td>
                                    <?php foreach ($criteria as $c):
                                        $step = "0.01";
                                        $min = 0;
                                        $max = '';
                                        $placeholder = '';
                                        $class = "form-control";
                                        $value = $scores[$s['id']][$c['id']] ?? '';

                                        if ($c['name'] == 'Kehadiran') {
                                            $class .= " persen";
                                            if ($value) $value = $value . "%";
                                        } elseif ($c['name'] == 'Pendapatan Orang Tua') {
                                            $class .= " rupiah";
                                            if ($value) $value = number_format($value, 0, ',', '.');
                                        } elseif ($c['name'] == 'Jarak Rumah') {
                                            $step = 0.1;
                                            $placeholder = "km";
                                        }
                                    ?>
                                        <td>
                                            <input type="text"
                                                name="scores[<?= $s['id'] ?>][<?= $c['id'] ?>]"
                                                class="<?= $class ?>"
                                                step="<?= $step ?>"
                                                min="<?= $min ?>"
                                                <?= $max ? "max=$max" : "" ?>
                                                placeholder="<?= $placeholder ?>"
                                                required
                                                value="<?= $value ?>">
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-center">
                    <button type="submit" class="btn btn-modern"><i class="bi bi-save"></i> Simpan Penilaian</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Rupiah otomatis
            const rupiahInputs = document.querySelectorAll('.rupiah');
            rupiahInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    let value = this.value.replace(/\D/g, '');
                    if (value === '') value = '0';
                    this.value = parseInt(value).toLocaleString('id-ID');
                });
                input.form.addEventListener('submit', function(e) {
                    rupiahInputs.forEach(rInput => {
                        rInput.value = rInput.value.replace(/\./g, '');
                    });
                });
            });

            // Persen otomatis
            const persenInputs = document.querySelectorAll('.persen');
            persenInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    let value = this.value.replace(/\D/g, '');
                    if (value === '') value = '0';
                    if (parseInt(value) > 100) value = '100';
                    this.value = value + '%';
                });
                input.form.addEventListener('submit', function(e) {
                    persenInputs.forEach(pInput => {
                        pInput.value = pInput.value.replace('%', '');
                    });
                });
            });
        });
    </script>
</body>

</html>