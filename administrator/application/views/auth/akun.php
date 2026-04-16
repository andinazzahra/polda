<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/menu'); ?>

<main class="ml-64 mt-16 p-8 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Profil</h1>
    </div>
    <div class="bg-white rounded-xl shadow p-6">

        <form action="<?= site_url('auth/update'); ?>" method="post" enctype="multipart/form-data">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Nama <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" value="Andin"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#685036] focus:border-[#685036] outline-none transition-colors">
                </div>
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Surel <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="andinazzahra@gmail.com" placeholder="example@gmail.com"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#685036] focus:border-[#685036] outline-none transition-colors">
                </div>
                <div class="relative">
                    <label class="block mb-2 font-medium text-gray-700">
                        Kata Sandi <span class="text-red-500">*</span>
                    </label>

                    <input type="password" id="password" placeholder="********" name="password"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#685036] focus:border-[#685036] outline-none transition-colors">
                    <button type="button" onclick="togglePassword()" class="absolute right-4 top-[45px] text-gray-500">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Level <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="hidden" name="level" id="levelInput" value="Petugas">
                        <button type="button" onclick="toggleCustomDropdown('levelDropdown', 'levelArrow')"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#685036] focus:border-[#685036] outline-none bg-white transition-colors text-left flex justify-between items-center group">
                            <span id="levelText">Petugas</span>
                            <i id="levelArrow" class="bi bi-chevron-down text-gray-500 transition-transform duration-200"></i>
                        </button>
                        <ul id="levelDropdown" class="hidden absolute w-full mt-1 bg-white border border-gray-100 rounded-xl shadow-xl z-20 overflow-hidden">
                            <li onclick="selectCustomOption('level', 'Petugas', 'Petugas')" 
                                class="px-4 py-3 cursor-pointer hover:bg-[#685036] hover:text-white transition-colors border-b border-gray-50 last:border-0">
                                Petugas
                            </li>
                            <li onclick="selectCustomOption('level', 'Administrator', 'Administrator')" 
                                class="px-4 py-3 cursor-pointer hover:bg-[#685036] hover:text-white transition-colors border-b border-gray-50 last:border-0">
                                Administrator
                            </li>
                        </ul>
                    </div>
                </div>
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Foto <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="foto" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white">
                </div>
                <div>
                    <label class="block mb-2 font-medium text-gray-700">
                        Satker <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="hidden" name="satker" id="satkerInput" value="RESKRIMSUS">
                        <button type="button" onclick="toggleCustomDropdown('satkerDropdown', 'satkerArrow')"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#685036] focus:border-[#685036] outline-none bg-white transition-colors text-left flex justify-between items-center group">
                            <span id="satkerText">RESKRIMSUS</span>
                            <i id="satkerArrow" class="bi bi-chevron-down text-gray-500 transition-transform duration-200"></i>
                        </button>
                        <ul id="satkerDropdown" class="hidden absolute w-full mt-1 bg-white border border-gray-100 rounded-xl shadow-xl z-20 overflow-hidden">
                            <li onclick="selectCustomOption('satker', 'RESKRIMSUS', 'RESKRIMSUS')" 
                                class="px-4 py-3 cursor-pointer hover:bg-[#685036] hover:text-white transition-colors border-b border-gray-50 last:border-0">
                                RESKRIMSUS
                            </li>
                            <li onclick="selectCustomOption('satker', 'SPKT', 'SPKT')" 
                                class="px-4 py-3 cursor-pointer hover:bg-[#685036] hover:text-white transition-colors border-b border-gray-50 last:border-0">
                                SPKT
                            </li>
                            <li onclick="selectCustomOption('satker', 'RESKRIMUM', 'RESKRIMUM')" 
                                class="px-4 py-3 cursor-pointer hover:bg-[#685036] hover:text-white transition-colors border-b border-gray-50 last:border-0">
                                RESKRIMUM
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
            <div class="flex justify-end gap-4 mt-10">
                <a href="<?= site_url('dashboard'); ?>"
                    class="px-6 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition">
                    Batal
                </a>

                <button type="submit" class="px-6 py-3 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition">
                    Simpan
                </button>
            </div>

        </form>
    </div>

</main>
<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.querySelector('.bi-eye, .bi-eye-slash');

        if (password.type === "password") {
            password.type = "text";
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            password.type = "password";
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // Custom Dropdown Logic
    function toggleCustomDropdown(dropdownId, arrowId) {
        const dropdown = document.getElementById(dropdownId);
        const arrow = document.getElementById(arrowId);
        
        // Close other dropdowns
        document.querySelectorAll('[id$="Dropdown"]').forEach(el => {
            if (el.id !== dropdownId) el.classList.add('hidden');
        });
        document.querySelectorAll('[id$="Arrow"]').forEach(el => {
            if (el.id !== arrowId) el.classList.remove('rotate-180');
        });

        dropdown.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }

    function selectCustomOption(name, value, label) {
        document.getElementById(name + 'Input').value = value;
        document.getElementById(name + 'Text').innerText = label;
        document.getElementById(name + 'Dropdown').classList.add('hidden');
        document.getElementById(name + 'Arrow').classList.remove('rotate-180');
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.relative')) {
            document.querySelectorAll('[id$="Dropdown"]').forEach(el => {
                el.classList.add('hidden');
            });
            document.querySelectorAll('[id$="Arrow"]').forEach(el => {
                el.classList.remove('rotate-180');
            });
        }
    });
</script>
</body>

</html>