<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f7, #f8f9fc);
            min-height: 100vh;
        }

        .profile-card {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .12);
            animation: fadeUp .5s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-gradient {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            border: none;
            transition: .3s;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .3);
        }

        .icon-input {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 .25rem rgba(78, 115, 223, .25);
        }

        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .2);
            transition: .3s;
        }

        .camera-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #2575fc;
            color: #fff;
            border-radius: 50%;
            padding: 10px;
            cursor: pointer;
            transition: .3s;
        }

        .camera-btn:hover {
            background: #6a11cb;
            transform: scale(1.1);
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">

                <div class="card profile-card p-4">

                    <h4 class="text-center fw-bold mb-4">
                        <i class="bi bi-person-circle me-2"></i> Profil Saya
                    </h4>

                    <!-- Flash Message -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Foto Profil -->
                    <form action="<?= base_url('profile/photo/upload') ?>" method="post" enctype="multipart/form-data" class="text-center mb-4">
                        <?= csrf_field() ?>

                        <div class="position-relative d-inline-block">
                            <img id="profilePreview"
                                class="profile-img"
                                src="<?= base_url($user['photo'] ?? session('user_photo') ?? 'images/default-profile.png') ?>">

                            <label for="photoUpload" class="camera-btn">
                                <i class="bi bi-camera-fill"></i>
                            </label>

                            <input type="file" id="photoUpload" name="photo" class="d-none" accept="image/*">
                        </div>

                        <div class="mt-3">
                            <button class="btn btn-gradient rounded-pill px-4">
                                <i class="bi bi-upload me-2"></i> Upload Foto
                            </button>
                        </div>
                    </form>

                    <!-- Update Profil -->
                    <form action="<?= base_url('profile/update') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3 position-relative">
                            <i class="bi bi-person-fill icon-input"></i>
                            <input type="text"
                                name="name"
                                class="form-control ps-5 rounded-pill"
                                value="<?= esc($user['name']) ?>"
                                placeholder="Nama Lengkap"
                                required>
                        </div>

                        <div class="mb-3 position-relative">
                            <i class="bi bi-envelope-fill icon-input"></i>
                            <input type="email"
                                name="email"
                                class="form-control ps-5 rounded-pill"
                                value="<?= esc($user['email']) ?>"
                                placeholder="Email"
                                required>
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-gradient rounded-pill py-2 fw-bold">
                                <i class="bi bi-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>

                    <!-- Logout -->
                    <div class="text-center mt-4">
                        <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger rounded-pill px-4">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Preview Foto -->
    <script>
        const upload = document.getElementById('photoUpload');
        const preview = document.getElementById('profilePreview');

        upload.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.style.transform = 'scale(1.05)';
                    setTimeout(() => preview.style.transform = 'scale(1)', 300);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>