<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/menu'); ?>

<main class="ml-64 mt-16 p-8 min-h-screen">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold text-gray-800">Respon Aduan</h1>
        <span class="bg-[#685036] text-white text-sm px-4 py-1 rounded">
            LAP202510273555
        </span>
    </div>
    <div class="bg-white rounded-xl shadow mb-6 overflow-hidden">
        <div class="h-3 bg-[#685036]"></div>
        <div class="p-6 grid grid-cols-2 gap-y-3 text-sm">

            <div>NIK</div>
            <div>: <span class="font-bold">01234567891012345</span></div>

            <div>Nama Lengkap</div>
            <div>: <span class="font-bold">Dhonan Ghazi Rahman</span></div>

            <div>Tempat Lahir</div>
            <div>: <span class="font-bold">Tasikmalaya</span></div>

            <div>Tanggal Lahir</div>
            <div>: <span class="font-bold">02/19/2003</span></div>

            <div>Provinsi</div>
            <div>: <span class="font-bold">Daerah Istimewa Yogyakarta</span></div>

            <div>Kabupaten</div>
            <div>: <span class="font-bold">Sleman</span></div>

            <div>Jenis Kelamin</div>
            <div>: <span class="font-bold">Laki-Laki</span></div>

            <div>Alamat Domisili</div>
            <div>: <span class="font-bold">Jl. KH Hasyim no 51 Sleman, Yogyakarta</span></div>

            <div>Pekerjaan</div>
            <div>: <span class="font-bold">Wirausaha</span></div>

            <div>No WhatsApp</div>
            <div>: <span class="font-bold">088834567891</span></div>

        </div>
    </div>
    <div class="bg-white rounded-xl shadow mb-6 p-6 text-sm">
        <div class="grid grid-cols-3 gap-6 mb-4">
            <div>
                <p class="font-bold">Judul Aduan</p>
                <p>Terjadi tawuran antar kelompok</p>
            </div>
            <div>
                <p class="font-bold">Waktu Kejadian</p>
                <p>24/01/2026 01:00</p>
            </div>
            <div>
                <p class="font-bold">Wilayah Kejadian</p>
                <p>Sleman</p>
            </div>
        </div>

        <div class="mb-3">
            <p class="font-bold">Tempat Kejadian</p>
            <p>Jl. Kaliurang Km 10, depan pom bensin jakal</p>
        </div>

        <div class="mb-3">
            <p class="font-bold">Titik Lokasi GPS</p>
            <p>WPR+7G9, Kaliurang St No.KM 10, Gentan, Sinduharjo, Ngaglik, Sleman Regency, Special Region of Yogyakarta
                55581</p>
        </div>

        <div class="mb-3">
            <p class="font-bold">Kronologi Kejadian</p>
            <p class="text-gray-700 text-justify">
                Pada hari senin 2 februari 2025 sekitar pukul 4 sore, telah terjadi tawuran antar dua kelompok
                pemuda di Jalan Kaliurang KM 8, tepatnya di depan pom bensin. Kejadian tersebut bermula dari adu
                mulut antar kelompok yang kemudian berkembang menjadi aksi saling lempar batu dan kejar-kejaran
                di jalan raya. Akibat kejadian ini, arus lalu lintas sempat terganggu dan masyarakat sekitar merasa
                resah serta khawatir.
            </p>
        </div>
        <div>
            <p class="font-bold mb-2">Bukti Pendukung</p>
            <div class="flex gap-4">
                <img src="<?= base_url('../assets/gambar/ktp.png'); ?>"
                    class="w-48 h-28 object-cover rounded-lg border">

                <img src="<?= base_url('../assets/gambar/tkp.png'); ?>"
                    class="w-48 h-28 object-cover rounded-lg border">
            </div>
        </div>

    </div>
    <div class="bg-white rounded-xl shadow p-6">

    <p class="font-bold mb-2">Kategori :</p>

    <!-- KATEGORI -->
    <div class="flex gap-3 mb-4">
        <input type="text" value="Gangguan Keamanan & Ketertiban"
            class="flex-1 border rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-[#685036] outline-none">
    </div>

    <!-- ACTION AREA -->
    <div class="flex items-center gap-3 w-full">

        <!-- STATUS (KIRI SENDIRI) -->
        <div class="relative">
            <select
                class="appearance-none bg-white text-[#685036] font-medium h-10 px-5 pr-8 rounded-lg text-sm cursor-pointer border border-[#685036] focus:outline-none focus:ring-2 focus:ring-[#685036] hover:bg-[#E7E7E7] transition">

                <option selected disabled>Status</option>
                <option value="Dibaca">Dibaca RESKRIM</option>
                <option value="Diproses">Diproses RESKRIM</option>
                <option value="Disetujui">Direspon RESKRIM</option>
                <option value="Selesai">Selesai</option>
            </select>

            <i class="bi bi-chevron-down absolute right-2 top-1/2 -translate-y-1/2 text-[#685036] text-xs pointer-events-none"></i>
        </div>

        <!-- PUSH KE KANAN -->
        <div class="ml-auto flex items-center gap-3">

            <!-- CHAT (PRIMARY - PALING KANAN & MUDAH DIAKSES) -->
            <a href="<?php echo site_url('pesan'); ?>"
                class="inline-flex items-center justify-center bg-green-600 text-white font-bold h-10 px-5 rounded-lg text-sm hover:bg-green-700 transition">
                Chat Pelapor
            </a>

            <!-- HASIL VERIFIKASI -->
            <button onclick="openModal()"
                class="bg-sky-600 text-white font-bold h-10 px-5 rounded-lg text-sm hover:bg-sky-700 transition">
                Hasil Verifikasi
            </button>

            <!-- UNDUH SURAT (TERAKHIR / LOW PRIORITY) -->
            <button disabled
                class="bg-sky-600 text-white font-bold h-10 px-5 rounded-lg text-sm opacity-50 cursor-not-allowed">
                Unduh Surat
            </button>

        </div>

    </div>

</div>
</main>
<div id="verifikasiModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

    <div class="bg-white w-full max-w-3xl rounded-lg shadow-lg overflow-hidden">
        <div class="bg-[#685036] h-3"></div>

        <form id="verifikasiForm">
            <div class="p-6 max-h-[80vh] overflow-y-auto">

                <h2 class="text-lg font-semibold mb-4">
                    Penilaian Petugas RESKRIM
                </h2>
                <div class="mb-4">
                    <label class="font-medium">
                        Apakah peristiwa yang terjadi sudah dilaporkan sebelumnya
                        <span class="text-red-500">*</span> :
                    </label>
                    <div class="flex gap-4 mt-2">
                        <label><input type="radio" name="lapor" value="Belum" required
                                onchange="toggleLaporDetail(false)"> Belum</label>
                        <label><input type="radio" name="lapor" value="Sudah" required
                                onchange="toggleLaporDetail(true)"> Sudah</label>
                    </div>
                    <div id="laporDetailContainer" class="hidden mt-3 space-y-3">
                        <div class="bg-amber-50 p-4 rounded-lg border border-amber-100">
                            <label class="block text-sm font-medium text-amber-900 mb-1">Tanggal Laporan Sebelumnya
                                :</label>
                            <input id="tanggalLaporan" type="date"
                                class="w-full border border-amber-200 rounded-lg px-4 py-2 text-sm focus:ring-[#685036] hover:border-[#685036] transition">

                            <label class="block text-sm font-medium text-amber-900 mt-3 mb-1">Instansi/Keterangan
                                Laporan :</label>
                            <input id="instansiLaporan" type="text" placeholder="Contoh: Polres Sleman / No. STPL..."
                                class="w-full border border-amber-200 rounded-lg px-4 py-2 text-sm focus:ring-[#685036] hover:border-[#685036] transition">
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="font-medium">Hubungan Pelapor dengan peristiwa yang terjadi:</label>
                    <div class="flex flex-wrap gap-4 mt-2">
                        <label><input type="radio" name="hubungan" value="Korban" required
                                onchange="toggleHubunganDetail(false)"> Korban</label>
                        <label><input type="radio" name="hubungan" value="Saksi" required
                                onchange="toggleHubunganDetail(false)"> Saksi</label>
                        <label><input type="radio" name="hubungan" value="Kuasa Hukum" required
                                onchange="toggleHubunganDetail(false)"> Kuasa Hukum</label>
                        <label><input type="radio" name="hubungan" value="Lain-lain" required
                                onchange="toggleHubunganDetail(true)"> Lain-lain</label>
                    </div>
                    <div id="hubunganLainnyaContainer" class="hidden mt-2">
                        <input id="hubunganLainnya" type="text" placeholder="Sebutkan hubungan lainnya..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-[#685036] hover:border-[#685036] transition">
                    </div>
                </div>
                <div class="space-y-4">

                    <div>
                        <label class="font-medium">Kerugian <span class="text-red-500">*</span></label>
                        <input id="inputKerugian" type="text" placeholder="Tulis kerugian" required
                            class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 outline-none focus:ring-2 focus:ring-[#685036]">
                    </div>

                    <div>
                        <label class="font-medium">Pasal <span class="text-red-500">*</span></label>
                        <input id="inputPasal" type="text" placeholder="Tulis Pasal" required
                            class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 outline-none focus:ring-2 focus:ring-[#685036]">
                    </div>

                    <div>
                        <label class="font-medium">Terlapor <span class="text-red-500">*</span></label>
                        <input id="inputTerlapor" type="text" placeholder="Tulis Terlapor" required
                            class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 outline-none focus:ring-2 focus:ring-[#685036]">
                    </div>

                    <div>
                        <label class="font-medium">Saksi-Saksi <span class="text-red-500">*</span></label>
                        <input id="inputSaksi" type="text" placeholder="Tulis Saksi-Saksi" required
                            class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 outline-none focus:ring-2 focus:ring-[#685036]">
                    </div>

                    <div>
                        <label class="font-medium">
                            Peristiwa yang akan dilaporkan dapat diduga merupakan
                            <span class="text-red-500">*</span>
                        </label>
                        <select id="inputPeristiwa" required
                            class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 outline-none focus:ring-2 focus:ring-[#685036] hover:border-[#685036] transition">
                            <option value="" disabled selected>Pilih jenis peristiwa</option>
                            <option value="Perlu Pendalaman">Perlu Pendalaman</option>
                            <option value="Tindak Pidana">Tindak Pidana</option>
                            <option value="Perdata">Perdata</option>
                            <option value="Bukan Peristiwa Perdata">Bukan Peristiwa Perdata</option>
                            <option value="Bukan Tindak Pidana">Bukan Tindak Pidana</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-medium">REKOMENDASI <span class="text-red-500">*</span></label>
                        <input id="inputRekomendasi" type="text" value="Surat Laporan" required
                            class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 outline-none focus:ring-2 focus:ring-[#685036] hover:border-[#685036] transition">
                    </div>

                    <div>
                        <label class="font-medium">Catatan :</label>
                        <textarea id="inputCatatan"
                            class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 outline-none focus:ring-2 focus:ring-[#685036] hover:border-[#685036] transition"
                            rows="3" placeholder="Tulis catatan untuk SPKT"></textarea>
                    </div>

                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition">
                        Batal
                    </button>
                    <button type="button" onclick="kirimVerifikasi()"
                        class="px-4 py-2 bg-[#685036] text-white rounded-lg hover:bg-[#5a452f] transition">
                        Kirim
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
    function kirimVerifikasi() {
        const form = document.getElementById('verifikasiForm');
        if (!form.reportValidity()) return;

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Penilaian berhasil disimpan.',
            confirmButtonColor: '#685036',
            confirmButtonText: 'OK',
            timer: 2500,
            timerProgressBar: true
        }).then(() => {
            window.location.href = '<?= current_url(); ?>';
        });
    }
</script>
<script>
    function openModal() {
        const modal = document.getElementById('verifikasiModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('verifikasiModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    function toggleLaporDetail(show) {
        const container = document.getElementById('laporDetailContainer');
        if (show) {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }

    function toggleHubunganDetail(show) {
        const container = document.getElementById('hubunganLainnyaContainer');
        if (show) {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }
</script>

<script>
    function toggleKategoriLainnya() {
        const select = document.getElementById("kategoriSelect");
        const input = document.getElementById("kategoriLainnya");

        if (select.value === "LAINNYA") {
            input.classList.remove("hidden");
            input.required = true;
        } else {
            input.classList.add("hidden");
            input.required = false;
            input.value = "";
        }
    }
</script>
</body>

</html>