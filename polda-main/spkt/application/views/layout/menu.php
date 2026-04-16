<aside class="fixed top-0 left-0 w-64 h-screen bg-[#E7E7E7] flex flex-col justify-between z-50 shadow-xl">
    <div>
        <div class="flex items-center gap-4 px-6 pt-6">
            <img src="<?= base_url('../assets/logo/logo.png'); ?>" class="h-14">

            <div>
                <div class="text-lg font-extrabold tracking-wide">
                    KEPOLISIAN
                </div>
                <div class="text-xs">
                    Daerah Istimewa Yogyakarta
                </div>
            </div>
        </div>
        <?php
        $current = $this->uri->segment(1);
        ?>
        <nav class="mt-10 space-y-6 px-6">

            <a href="<?php echo site_url('dashboard'); ?>"
                class="flex items-center gap-3 px-4 py-2 rounded-xl transition
       <?= ($current == 'dashboard' || $current == '') ? 'bg-[#685036] text-white' : 'text-black hover:bg-gray-300'; ?>">
                <i class="bi bi-house text-[20px]"></i>
                <span class="font-semibold">Dashboard</span>
            </a>

            <a href="<?php echo site_url('daftar_aduan'); ?>" class="flex items-center gap-3 px-4 py-2 rounded-xl transition
       <?= ($current == 'daftar_aduan') ? 'bg-[#685036] text-white' : 'text-black hover:bg-gray-300'; ?>">
                <i class="bi bi-files text-[20px]"></i>
                <span class="font-semibold">Daftar Aduan</span>
            </a>

            <a href="<?php echo site_url('rekomendasi'); ?>" class="flex items-center gap-3 px-4 py-2 rounded-xl transition
       <?= ($current == 'rekomendasi') ? 'bg-[#685036] text-white' : 'text-black hover:bg-gray-300'; ?>">
                <i class="bi bi-bell text-[20px]"></i>
                <span class="font-semibold">Rekomendasi</span>
            </a>

        </nav>
    </div>
    <div class="px-6 pb-6">
        <a href="<?= site_url('auth/login'); ?>"
            class="block text-center bg-red-500 text-white py-2 rounded-xl hover:bg-red-600 transition">
            Keluar
        </a>
    </div>

</aside>