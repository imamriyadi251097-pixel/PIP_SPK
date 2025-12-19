<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa - Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Body & Background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            overflow: hidden;
        }

        /* Animated Background Shapes */
        body::before,
        body::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            animation: float 15s infinite alternate;
            z-index: 0;
        }

        body::before {
            top: -200px;
            left: -200px;
        }

        body::after {
            bottom: -200px;
            right: -200px;
            animation-delay: 7s;
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0);
            }

            100% {
                transform: translateY(50px) translateX(50px);
            }
        }

        /* Container Card */
        .card-container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 1.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            width: 100%;
            max-width: 600px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
        }

        /* Title */
        h2 {
            color: #4e54c8;
            margin-bottom: 2rem;
            text-align: center;
        }

        /* Buttons */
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
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .btn-modern i {
            transition: transform 0.3s;
        }

        .btn-modern:hover i {
            transform: rotate(-20deg) scale(1.2);
        }

        /* Inputs */
        .form-control,
        select,
        textarea {
            border-radius: 0.75rem;
            padding: 0.7rem 1rem;
            border: 1px solid #ddd;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus,
        select:focus,
        textarea:focus {
            border-color: #4e54c8;
            box-shadow: 0 0 10px rgba(78, 84, 200, 0.3);
        }

        /* Responsive */
        @media(max-width: 576px) {
            .card-container {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="card-container">
        <h2>Tambah/Edit Siswa</h2>

        <div class="mb-4 text-center">
            <a href="/students" class="btn btn-secondary btn-modern"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
        </div>

        <form action="<?= isset($student) ? '/students/update/' . esc($student['id']) : '/students/store' ?>" method="post">
            <div class="mb-3">
                <label class="form-label">NISN</label>
                <input type="text" name="nisn" class="form-control" value="<?= isset($student) ? esc($student['nisn']) : '' ?>" placeholder="Masukkan NISN" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="<?= isset($student) ? esc($student['name']) : '' ?>" placeholder="Masukkan nama siswa" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control" value="<?= isset($student) ? esc($student['kelas']) : '' ?>" placeholder="Masukkan kelas" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-control" required>
                    <option value="L" <?= isset($student) && $student['gender'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= isset($student) && $student['gender'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" placeholder="Masukkan alamat lengkap" required><?= isset($student) ? esc($student['alamat']) : '' ?></textarea>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success btn-modern">
                    <i class="bi bi-save-fill"></i> <?= isset($student) ? 'Update' : 'Simpan' ?>
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>