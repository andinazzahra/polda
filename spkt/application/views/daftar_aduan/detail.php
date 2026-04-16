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

    <p class="font-bold mb-2">Kirim Catatan :</p>

    <!-- INPUT CATATAN -->
    <div class="flex gap-3 mb-4">
        <input id="inputCatatan" type="text" placeholder="Tulis catatan untuk pelapor"
            class="flex-1 border rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-[#685036] outline-none">
        <button onclick="kirimCatatan()"
            class="bg-[#685036] text-white font-bold px-5 py-2 rounded-lg text-sm hover:bg-[#523e2a] transition">
            Kirim
        </button>
    </div>

    <!-- ACTION AREA -->
    <div class="flex items-center gap-3 w-full">

        <!-- KATEGORI -->
        <div class="relative">
            <select id="kategoriSelect" onchange="toggleKategoriLainnya()"
                class="appearance-none bg-white text-[#685036] font-medium h-10 px-4 pr-10 rounded-lg text-sm cursor-pointer border border-[#685036] focus:outline-none focus:ring-2 focus:ring-[#685036] hover:bg-[#E7E7E7] transition">
                
                <option selected disabled>Kategori</option>
                <option value="KEHILANGAN">KEHILANGAN</option>
                <option value="PENCURIAN">PENCURIAN</option>
                <option value="PENIPUAN">PENIPUAN</option>
                <option value="PENGANIAYAAN">PENGANIAYAAN</option>
                <option value="Gangguan Keamanan & Ketertiban">Gangguan Keamanan & Ketertiban</option>
                <option value="Narkotika">Narkotika</option>
                <option value="Lalu Lintas">Lalu Lintas</option>
                <option value="LAINNYA">LAINNYA (isi sendiri)</option>
            </select>
            <i class="bi bi-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-[#685036] text-xs pointer-events-none"></i>
        </div>

        <!-- INPUT LAINNYA -->
        <input type="text" id="kategoriLainnya" placeholder="Masukkan kategori..."
            class="hidden border border-gray-300 rounded-lg h-10 px-4 text-sm focus:ring-2 focus:ring-[#685036] outline-none">

        <!-- KIRIM KE RESKRIM -->
        <div class="relative">
            <select
                class="appearance-none bg-white text-[#685036] font-medium h-10 px-4 pr-10 rounded-lg text-sm cursor-pointer border border-[#685036] focus:outline-none focus:ring-2 focus:ring-[#685036] hover:bg-[#E7E7E7] transition">
                
                <option selected disabled>Kirim ke RESKRIM</option>
                <option value="RESKRIMSUS">RESKRIMSUS</option>
                <option value="RESKRIMUM">RESKRIMUM</option>
            </select>
            <i class="bi bi-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-[#685036] text-xs pointer-events-none"></i>
        </div>

        <!-- STATUS -->
        <div class="relative">
            <select
                class="appearance-none bg-white text-[#685036] font-medium h-10 w-40 px-3 pr-8 rounded-lg text-sm cursor-pointer border border-[#685036] focus:outline-none focus:ring-2 focus:ring-[#685036] hover:bg-[#E7E7E7] transition">
                
                <option selected disabled>Status</option>
                <option value="Dibaca SPKT">Dibaca SPKT</option>
                <option value="Diproses SPKT">Diproses SPKT</option>
                <option value="Disetujui SPKT">Disetujui SPKT</option>
                <option value="Dikirim ke RESKRIM">Dikirim ke RESKRIM</option>
                <option value="Selesai">Selesai</option>
            </select>
            <i class="bi bi-chevron-down absolute right-2 top-1/2 -translate-y-1/2 text-[#685036] text-xs pointer-events-none"></i>
        </div>

        <!-- FILE INPUT -->
        <input type="file" id="fileInput" name="surat" class="hidden" accept=".pdf,.doc,.docx">

        <!-- BUTTON AREA (POJOK KANAN) -->
        <div class="ml-auto flex items-center gap-3">

            <button onclick="openModal()"
                class="bg-sky-600 text-white font-bold h-10 px-5 rounded-lg text-sm hover:bg-sky-700 transition">
                Verifikasi
            </button>

            <button type="button" onclick="document.getElementById('fileInput').click()"
                class="bg-sky-600 text-white font-bold h-10 px-5 rounded-lg text-sm hover:bg-sky-700 transition">
                Kirim Surat
            </button>

        </div>

    </div>

</div>
</main>
<div id="verifikasiModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

    <div class="bg-white w-full max-w-3xl rounded-lg shadow-lg overflow-hidden">
        <div class="bg-[#685036] h-3"></div>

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
                    <label class="flex items-center gap-2 hover:text-[#685036] transition-colors cursor-pointer">
                        <input type="radio" name="lapor" checked disabled class="accent-[#685036]"> Belum
                    </label>
                    <label class="flex items-center gap-2 hover:text-[#685036] transition-colors cursor-pointer">
                        <input type="radio" name="lapor" disabled class="accent-[#685036]"> Sudah
                    </label>
                </div>
            </div>
            <div class="mb-4">
                <label class="font-medium">Hubungan Pelapor dengan peristiwa yang terjadi:</label>
                <div class="flex flex-wrap gap-4 mt-2">
                    <label class="flex items-center gap-2 hover:text-[#685036] transition-colors cursor-pointer">
                        <input type="radio" name="hubungan" checked disabled class="accent-[#685036]"> Korban
                    </label>
                    <label class="flex items-center gap-2 hover:text-[#685036] transition-colors cursor-pointer">
                        <input type="radio" name="hubungan" disabled class="accent-[#685036]"> Saksi
                    </label>
                    <label class="flex items-center gap-2 hover:text-[#685036] transition-colors cursor-pointer">
                        <input type="radio" name="hubungan" disabled class="accent-[#685036]"> Kuasa Hukum
                    </label>
                    <label class="flex items-center gap-2 hover:text-[#685036] transition-colors cursor-pointer">
                        <input type="radio" name="hubungan" disabled class="accent-[#685036]"> Lain-lain
                    </label>
                </div>
            </div>
            <div class="space-y-4">

                <div>
                    <label class="font-medium">Kerugian <span class="text-red-500">*</span></label>
                    <input type="text" value="Rp. 13.760.000" readonly
                        class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 cursor-default outline-none">
                </div>

                <div>
                    <label class="font-medium">Pasal <span class="text-red-500">*</span></label>
                    <input type="text" value="UU ITE" readonly
                        class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 cursor-default outline-none">
                </div>

                <div>
                    <label class="font-medium">Terlapor <span class="text-red-500">*</span></label>
                    <input type="text" value="Dalam Lidik" readonly
                        class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 cursor-default outline-none">
                </div>

                <div>
                    <label class="font-medium">Saksi-Saksi <span class="text-red-500">*</span></label>
                    <input type="text" value="Shandra Sreshta (22 th) Perempuan" readonly
                        class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 cursor-default outline-none">
                </div>

                <div>
                    <label class="font-medium">
                        Peristiwa yang akan dilaporkan dapat diduga merupakan
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" value="Perlu Pendalaman" readonly
                        class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 cursor-default outline-none">
                </div>

                <div>
                    <label class="font-medium">REKOMENDASI <span class="text-red-500">*</span></label>
                    <input type="text" value="Surat Laporan" readonly
                        class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 cursor-default outline-none">
                </div>

                <div>
                    <label class="font-medium">Catatan :</label>
                    <textarea readonly
                        class="w-full border rounded-lg px-4 py-2 mt-1 bg-gray-50 cursor-default outline-none"
                        rows="3">-</textarea>
                </div>

            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button onclick="closeModal()"
                    class="px-6 py-2 bg-[#685036] text-white rounded-lg hover:bg-[#523e2a] transition">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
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

    function kirimCatatan() {
        const input = document.getElementById('inputCatatan');
        if (!input.value.trim()) {
            Swal.fire({
                icon: 'warning',
                title: 'Catatan Kosong',
                text: 'Silakan isi catatan terlebih dahulu.',
                confirmButtonColor: '#685036',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Catatan berhasil dikirim.',
            confirmButtonColor: '#685036',
            confirmButtonText: 'OK',
            timer: 3000,
            timerProgressBar: true
        });

        input.value = '';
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