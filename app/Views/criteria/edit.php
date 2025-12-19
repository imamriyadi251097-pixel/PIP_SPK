<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kriteria - Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* BODY & BACKGROUND */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            overflow-y: auto;
            position: relative;
            color: #fff;
            padding: 2rem 1rem;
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
            width: 400px;
            height: 400px;
            background: #fff;
            top: -100px;
            left: -100px;
        }

        body::after {
            width: 600px;
            height: 600px;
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

        /* CARD GLASSMORPHISM */
        .card-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 600px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            overflow-y: auto;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5);
        }

        /* TITLE */
        h2 {
            color: #fff;
            text-align: center;
            margin-bottom: 2rem;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        /* BUTTONS */
        .btn-modern {
            border-radius: 50px;
            padding: 0.6rem 1.8rem;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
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

        /* FORM FIELDS */
        .form-control,
        select {
            border-radius: 0.75rem;
            padding: 0.7rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            backdrop-filter: blur(5px);
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control::placeholder {
            color: #eee;
            opacity: 0.7;
        }

        .form-control:focus,
        select:focus {
            border-color: #fff;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
            outline: none;
        }

        /* LABELS */
        label {
            color: #fff;
            font-weight: 600;
        }

        /* RESPONSIVE */
        @media(max-width: 576px) {
            .card-container {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="card-container">
        <h2>Edit Kriteria</h2>

        <div class="mb-4 text-center">
            <a href="/criteria" class="btn btn-secondary btn-modern"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
        </div>

        <form action="/criteria/update/<?= $criterion['id'] ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Kode</label>
                <input type="text" name="code" class="form-control" value="<?= esc($criterion['code']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Kriteria</label>
                <input type="text" name="name" class="form-control" value="<?= esc($criterion['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tipe</label>
                <select name="type" class="form-control" required>
                    <option value="benefit" <?= $criterion['type'] == 'benefit' ? 'selected' : '' ?>>Benefit</option>
                    <option value="cost" <?= $criterion['type'] == 'cost' ? 'selected' : '' ?>>Cost</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Bobot</label>
                <input type="number" step="0.01" name="weight" class="form-control" value="<?= esc($criterion['weight']) ?>" required>
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-modern"><i class="bi bi-save-fill"></i> Update</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>