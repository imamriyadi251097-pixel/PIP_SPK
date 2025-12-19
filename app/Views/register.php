<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi User - Sistem PIP</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        .fade-in {
            animation: fadeIn 1s ease forwards;
            opacity: 0;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .input-icon i {
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .input-icon input:focus+i,
        .input-icon select:focus+i {
            transform: translateY(-50%) scale(1.2);
            color: #6366f1;
        }

        .animated-gradient {
            background-size: 200% 200%;
            animation: gradientMove 3s ease infinite;
        }

        @keyframes gradientMove {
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
    </style>
</head>

<body class="bg-gradient-to-r from-purple-600 to-blue-500 min-h-screen flex items-center justify-center font-sans">

    <div class="fade-in bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl p-10 w-full max-w-md">

        <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">
            Registrasi User Baru
        </h2>

        <!-- Success -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6 text-sm">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- Errors -->
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded mb-6 text-sm space-y-1">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <p><?= esc($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('register/save') ?>" method="post" class="space-y-5">
            <?= csrf_field() ?>

            <!-- Username -->
            <div class="relative input-icon">
                <input type="text" name="username" value="<?= old('username') ?>" placeholder="Username"
                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500"
                    required>
                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Nama -->
            <div class="relative input-icon">
                <input type="text" name="name" value="<?= old('name') ?>" placeholder="Nama Lengkap"
                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500"
                    required>
                <i class="fas fa-id-card absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Email -->
            <div class="relative input-icon">
                <input type="email" name="email" value="<?= old('email') ?>" placeholder="Email"
                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500"
                    required>
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Password -->
            <div class="relative input-icon">
                <input type="password" name="password" placeholder="Password"
                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500"
                    required>
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Role -->
            <div class="relative input-icon">
                <select name="role"
                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500"
                    required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" <?= old('role') == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="operator" <?= old('role') == 'operator' ? 'selected' : '' ?>>Operator</option>
                </select>
                <i class="fas fa-user-shield absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full py-3 rounded-xl font-semibold text-white animated-gradient
                       bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500
                       hover:scale-105 transition">
                Daftar
            </button>

            <a href="<?= base_url('/') ?>"
                class="block text-center py-3 rounded-xl border border-gray-300 hover:bg-gray-100 transition">
                Kembali ke Login
            </a>
        </form>
    </div>

</body>

</html>