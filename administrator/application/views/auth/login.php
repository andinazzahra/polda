<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - Kepolisian DIY</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo base_url('../assets/logo/logo.png'); ?>">
    <link rel="apple-touch-icon" href="<?php echo base_url('../assets/logo/logo.png'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-[#D9D9D9] min-h-screen flex items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-8">
        <div class="flex items-center justify-center gap-4 mb-8">
            <img src="<?= base_url('../assets/logo/logo.png'); ?>" alt="Logo" class="w-14 h-14 object-contain">
            <div class="text-left">
                <h1 class="text-lg font-bold text-gray-700 leading-tight">
                    Kepolisian
                </h1>
                <p class="text-sm font-semibold text-gray-500">
                    Daerah Istimewa Yogyakarta
                </p>
            </div>

        </div>

        <form action="<?php echo site_url('dashboard'); ?>" method="post" class="space-y-5">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">
                    Surel <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email" placeholder="Masukkan Surel" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm
                           focus:outline-none focus:ring-2 focus:ring-[#685036] focus:border-amber-700 transition"
                    required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">
                    Kata Sandi <span class="text-red-500">*</span>
                </label>

                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="******" class="w-full border border-gray-300 rounded-lg px-4 py-2 pr-10 text-sm
                               focus:outline-none focus:ring-2 focus:ring-[#685036] focus:border-amber-700 transition"
                        required>

                    <button type="button" onclick="togglePassword()"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-500">
                        <i class="bi bi-eye text-lg" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="g-recaptcha" data-sitekey="6LeVh2orAAAAAKSYbs3xuG0-n3m7t3xppxzJbiMp"></div>
            </div>
            <button type="submit"
                class="w-full bg-[#685036] hover:bg-[#685036] text-white font-semibold py-2 rounded-lg transition duration-300">
                Login
            </button>

        </form>
    </div>
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === "password") {
                password.type = "text";
                eyeIcon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                password.type = "password";
                eyeIcon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }
    </script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</body>

</html>