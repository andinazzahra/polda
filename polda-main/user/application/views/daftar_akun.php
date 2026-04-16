<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Lapor Polda DIY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>


    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center sm:p-12 p-6">

    <div class="w-100  bg-white shadow-xl rounded-lg p-8 border-t-4 border-[#BD0808]">

        <!-- Logo -->
        <div class="text-center mb-6">
            <div class="flex">
                <a href="<?php echo base_url("Welcome"); ?>"
                    class="relative inline-block text-sm text-black font-medium
                    after:absolute after:left-1/2 after:-translate-x-1/2 after:-bottom-[-25px] after:h-[2px] after:bg-[#B55A5A] after:w-0 
                    after:transition-all after:duration-300 hover:after:w-full">
                    Kembali
                </a>


                <img src="<?php echo base_url('../assets/logo.png') ?>" alt="Logo" class="w-10 mx-auto relative right-9">

            </div>
            <h2 class="text-2xl font-bold text-gray-900 mt-4 tracking-wide">
                Daftar Akun
            </h2>

        </div>

        <form action="<?php echo base_url('auth/proses_daftar'); ?>" method="POST" class="space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

          
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" required
                        class="w-full border border-gray-300 rounded px-3 py-3 focus:ring-2 focus:ring-[#B55A5A] focus:outline-none"
                        placeholder="Masukkan Nama  Anda">
                </div>
                <!-- No Telepon -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">No WA/Telepon <span class="text-red-500">*</span></label>
                    <input type="tel" name="nomor_hp" maxlength="14" required
                        class="w-full border border-gray-300 rounded px-3 py-3 focus:ring-2 focus:ring-[#B55A5A] focus:outline-none"
                        placeholder="08xxxxxxxxxx">
                </div>

        
                <!-- Email -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required
                        class="w-full border border-gray-300 rounded px-3 py-3 focus:ring-2 focus:ring-[#B55A5A] focus:outline-none"
                        placeholder="Masukkan Email Anda">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            class="w-full border border-gray-300 rounded px-3 py-3 pr-12 focus:ring-2 focus:ring-[#B55A5A] focus:outline-none"
                            placeholder="Masukkan Password Anda">
                        <i class='bx bx-hide absolute right-3 top-1/2 -translate-y-1/2 text-xl cursor-pointer hover:text-black transition'
                            id="togglePassword"></i>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="password" id="confirm_password" name="confirm_password" required
                            class="w-full border border-gray-300 rounded px-3 py-3 pr-12 focus:ring-2 focus:ring-[#B55A5A] focus:outline-none"
                            placeholder="Ulangi Password">
                        <i class='bx bx-hide absolute right-3 top-1/2 -translate-y-1/2 text-xl cursor-pointer hover:text-black transition'
                            id="toggleConfirmPassword"></i>
                    </div>
                </div>

                <!-- Captcha -->
                <div class="md:col-span-2 flex justify-center">
                    <div class="g-recaptcha" data-sitekey="6LeVh2orAAAAAKSYbs3xuG0-n3m7t3xppxzJbiMp"></div>
                </div>

                <!-- Button -->
                <div class="md:col-span-2">
                    <button type="submit"
                        class="w-full bg-[#B55A5A] text-white font-bold py-3 rounded hover:brightness-110 transition">
                        Daftar Akun
                    </button>
                </div>
            </div>
        </form>


        <!-- Link Lain -->
        <div class="text-center text-sm mt-5 text-gray-700">
            <p>Sudah punya akun? <a href="<?php echo base_url('User/masuk'); ?>" class="text-[#B55A5A] font-semibold">Masuk</a></p>

        </div>

        <!-- Divider -->
        <div class="flex items-center my-4">
            <hr class="flex-grow border-gray-300">
            <span class="px-3 text-gray-500 text-sm">atau</span>
            <hr class="flex-grow border-gray-300">
        </div>

        <!-- Login dengan Google -->
        <a href="<?php echo base_url('auth/googleLogin'); ?>"
            class="w-full flex items-center justify-center gap-3 border border-gray-300 py-3 rounded-md hover:bg-gray-100 transition">
            <i class='bx bxl-google text-xl text-[#B55A5A]'></i>
            <span class="font-semibold text-gray-700">Daftar dengan Google</span>
        </a>
    </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function() {
            const type = password.type === "password" ? "text" : "password";
            password.type = type;
            this.classList.toggle('bx-show');
            this.classList.toggle('bx-hide');
        });

        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirm_password = document.querySelector('#confirm_password');

        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirm_password.type === "password" ? "text" : "password";
            confirm_password.type = type;
            this.classList.toggle('bx-show');
            this.classList.toggle('bx-hide');
        });
    </script>


    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!-- SweetAlert -->
    <?php if (!empty($success)): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?php echo $success; ?>',
                confirmButtonColor: '#BD0808'
            });
        </script>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: '<?php echo $error; ?>',
                confirmButtonColor: '#BD0808'
            });
        </script>
    <?php endif; ?>



</body>

</html>