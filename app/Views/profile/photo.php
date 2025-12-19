<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Foto Profil - SPK PIP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 1.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        }

        .profile-card img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #4e73df;
            margin-bottom: 1rem;
            transition: transform 0.3s;
        }

        .profile-card img:hover {
            transform: scale(1.05);
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
            border-color: #4e73df;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            border: none;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        label[for="photoUpload"] {
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="profile-card">
        <h3 class="fw-bold mb-3">Ubah Foto Profil</h3>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="/profile/photo/upload" method="post" enctype="multipart/form-data">
            <div class="mb-4 position-relative">
                <img id="profilePreview" src="<?= $user['photo'] ?? '/images/default-profile.png' ?>" alt="Foto Profil">
                <label for="photoUpload" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-3" style="transform: translate(25%, 25%);">
                    <i class="bi bi-camera-fill"></i>
                </label>
                <input type="file" id="photoUpload" name="photo" class="d-none" accept="image/*" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-gradient rounded-pill py-2 fw-bold">
                    <i class="bi bi-upload me-2"></i> Upload Foto
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const photoUpload = document.getElementById('photoUpload');
        const profilePreview = document.getElementById('profilePreview');

        photoUpload.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePreview.src = e.target.result;
                    profilePreview.style.transform = "scale(1.05)";
                    setTimeout(() => profilePreview.style.transform = "scale(1)", 300);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>