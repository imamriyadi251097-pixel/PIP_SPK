<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem PIP</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: -1;
            top: 0;
            left: 0;
        }

        .glass {
            backdrop-filter: blur(20px);
            background: rgba(0, 0, 0, 0.4);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: fadeInUp 1s ease forwards;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(50px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .input-icon {
            transition: 0.3s ease;
        }

        input:focus+.input-icon {
            transform: translateX(-5px);
            color: #4facfe;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen">

    <div id="particles-js"></div>

    <div class="glass p-8 sm:p-10 w-full max-w-md mx-4">
        <h2 class="text-3xl sm:text-4xl font-bold text-center mb-6 text-cyan-400 drop-shadow-lg">Login Sistem PIP</h2>

        <!-- Flash Message -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-500 text-white p-2 rounded mb-4 text-center">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php elseif (session()->getFlashdata('success')): ?>
            <div class="bg-green-500 text-white p-2 rounded mb-4 text-center">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/login" class="space-y-6">
            <?= csrf_field() ?>

            <!-- Username -->
            <div class="relative">
                <input type="text" name="username" placeholder=" " required
                    class="peer w-full border-b-2 border-cyan-400/50 focus:border-cyan-400 outline-none py-2 pl-10 text-cyan-300 placeholder-transparent transition-all bg-transparent rounded">
                <label
                    class="absolute left-10 top-2 text-cyan-300/70 text-sm peer-placeholder-shown:top-2 peer-focus:-top-3 peer-focus:text-cyan-400 transition-all">
                    Username
                </label>
                <i class="fas fa-user absolute left-2 top-3 text-cyan-300/70"></i>
            </div>

            <!-- Password -->
            <div class="relative">
                <input type="password" name="password" placeholder=" " required
                    class="peer w-full border-b-2 border-cyan-400/50 focus:border-cyan-400 outline-none py-2 pl-10 text-cyan-300 placeholder-transparent transition-all bg-transparent rounded">
                <label
                    class="absolute left-10 top-2 text-cyan-300/70 text-sm peer-placeholder-shown:top-2 peer-focus:-top-3 peer-focus:text-cyan-400 transition-all">
                    Password
                </label>
                <i class="fas fa-lock absolute left-2 top-3 text-cyan-300/70"></i>
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-purple-500 via-pink-500 to-red-500 text-white font-bold py-3 rounded-xl shadow-lg transition-all hover:scale-105">
                Masuk
            </button>
        </form>

        <div class="text-center mt-6 space-y-2">
            <a href="#" class="text-sm sm:text-base text-cyan-300/70 hover:text-cyan-400 block">Lupa password?</a>
            <span class="text-cyan-300/70 text-sm sm:text-base">Belum punya akun?</span>
            <a href="/register"
                class="inline-block mt-1 bg-gradient-to-r from-green-400 to-teal-400 hover:from-teal-400 hover:to-green-400 text-white font-semibold py-2 sm:py-3 px-6 sm:px-8 rounded-xl transition-all duration-300 text-sm sm:text-base">
                Daftar Sekarang
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        particlesJS("particles-js", {
            "particles": {
                "number": {
                    "value": 80
                },
                "color": {
                    "value": "#ffffff"
                },
                "shape": {
                    "type": "circle"
                },
                "opacity": {
                    "value": 0.5,
                    "random": true
                },
                "size": {
                    "value": 3,
                    "random": true
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#ffffff",
                    "opacity": 0.3,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 2
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "grab"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    }
                }
            },
            "retina_detect": true
        });
    </script>

</body>

</html>