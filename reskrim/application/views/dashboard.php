<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/menu'); ?>

<main class="ml-64 mt-16 p-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <a href="<?= site_url('daftar_aduan'); ?>" class="bg-white rounded-xl shadow hover:shadow-lg transition group">
            <div class="bg-[#685036] text-white text-center py-2 rounded-t-xl group-hover:bg-[#5a452e] transition">
                Laporan Masuk
            </div>
            <div class="text-center text-3xl font-bold py-6 text-[#685036]">
                10
            </div>
        </a>

        <a href="<?= site_url('daftar_aduan?status=Dibaca SPKT'); ?>"
            class="bg-white rounded-xl shadow hover:shadow-lg transition group">
            <div class="bg-[#685036] text-white text-center py-2 rounded-t-xl group-hover:bg-[#5a452e] transition">
                Dibaca SPKT
            </div>
            <div class="text-center text-3xl font-bold py-6 text-[#685036]">
                2
            </div>
        </a>

        <a href="<?= site_url('daftar_aduan?status=Diproses SPKT'); ?>"
            class="bg-white rounded-xl shadow hover:shadow-lg transition group">
            <div class="bg-[#685036] text-white text-center py-2 rounded-t-xl group-hover:bg-[#5a452e] transition">
                Diproses SPKT
            </div>
            <div class="text-center text-3xl font-bold py-6 text-[#685036]">
                3
            </div>
        </a>

        <a href="<?= site_url('daftar_aduan?status=Disetujui SPKT'); ?>"
            class="bg-white rounded-xl shadow hover:shadow-lg transition group">
            <div class="bg-[#685036] text-white text-center py-2 rounded-t-xl group-hover:bg-[#5a452e] transition">
                Disetujui SPKT
            </div>
            <div class="text-center text-3xl font-bold py-6 text-[#685036]">
                0
            </div>
        </a>

        <a href="<?= site_url('daftar_aduan?status=Dikirim ke RESKRIM'); ?>"
            class="bg-white rounded-xl shadow hover:shadow-lg transition group">
            <div class="bg-[#685036] text-white text-center py-2 rounded-t-xl group-hover:bg-[#5a452e] transition">
                Dikirim ke RESKRIM
            </div>
            <div class="text-center text-3xl font-bold py-6 text-[#685036]">
                3
            </div>
        </a>

        <a href="<?= site_url('daftar_aduan?status=Dibaca RESKRIM'); ?>"
            class="bg-white rounded-xl shadow hover:shadow-lg transition group">
            <div class="bg-[#685036] text-white text-center py-2 rounded-t-xl group-hover:bg-[#5a452e] transition">
                Dibaca RESKRIM
            </div>
            <div class="text-center text-3xl font-bold py-6 text-[#685036]">
                0
            </div>
        </a>

        <a href="<?= site_url('daftar_aduan?status=Diproses RESKRIM'); ?>"
            class="bg-white rounded-xl shadow hover:shadow-lg transition group">
            <div class="bg-[#685036] text-white text-center py-2 rounded-t-xl group-hover:bg-[#5a452e] transition">
                Diproses RESKRIM
            </div>
            <div class="text-center text-3xl font-bold py-6 text-[#685036]">
                0
            </div>
        </a>

        <a href="<?= site_url('daftar_aduan?status=Selesai'); ?>"
            class="bg-white rounded-xl shadow hover:shadow-lg transition group">
            <div class="bg-[#685036] text-white text-center py-2 rounded-t-xl group-hover:bg-[#5a452e] transition">
                Selesai
            </div>
            <div class="text-center text-3xl font-bold py-6 text-[#685036]">
                2
            </div>
        </a>

        <div class="col-span-1 md:col-span-2 lg:col-span-2 bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold mb-6">
                Aduan Masuk Masyarakat (7 Hari Terakhir)
            </h3>

            <div class="h-56 w-full">
                <canvas id="aduanChart"></canvas>
            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('aduanChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['19 Des', '20 Des', '21 Des', '22 Des', '23 Des', '24 Des', '25 Des'],
                datasets: [{
                    data: [20, 45, 30, 15, 20, 23, 30],
                    backgroundColor: '#685036',
                    borderRadius: 10,
                    borderSkipped: false
                }]
            },
            options: {
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E5E7EB'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if (isset($login) && $login): ?>
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil!',
                text: 'Selamat datang kembali di Dashboard Reskrim.',
                confirmButtonText: 'Lanjut',
                confirmButtonColor: '#685036',
                timer: 3000,
                timerProgressBar: true
            });
        <?php endif; ?>
    </script>

</main>



</body>

</html>