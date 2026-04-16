<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/menu'); ?>

<main class="ml-64 mt-16 p-8 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Tambah Akun</h1>
    </div>
    <div class="bg-white rounded-xl shadow p-6">

        <form action="<?= site_url('admin/simpan'); ?>" method="post" enctype="multipart/form-data">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Nama <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Surel <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" placeholder="example@gmail.com" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
                <div class="relative">
                    <label class="block mb-2 font-medium text-gray-700">
                        Kata Sandi <span class="text-red-500">*</span>
                    </label>

                    <input type="password" id="password" placeholder="********" name="password" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
                    <button type="button" onclick="togglePassword()" class="absolute right-4 top-[45px] text-gray-500">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Level <span class="text-red-500">*</span>
                    </label>
                    <select name="level" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none bg-white">
                        <option value="">Pilih Level</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Petugas">Petugas</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Foto <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="foto" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white">
                </div>
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Satker <span class="text-red-500">*</span>
                    </label>
                    <select name="satker" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none bg-white">
                        <option value="">Pilih Satker</option>
                        <option value="SPKT">SPKT</option>
                        <option value="RESKRIMSUS">RESKRIMSUS</option>
                        <option value="RESKRIMUM">RESKRIMUM</option>
                    </select>
                </div>

            </div>
            <div class="flex justify-end gap-4 mt-10">
                <a href="<?= site_url('admin'); ?>"
                    class="px-6 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition">
                    Batal
                </a>

                <button type="submit" class="px-6 py-3 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition">
                    Kirim
                </button>
            </div>

        </form>
    </div>

</main>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.querySelector('button[onclick="togglePassword()"] i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        }
    }
</script>

</body>

</html>