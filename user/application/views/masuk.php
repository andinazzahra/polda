
<section class="px-10 py-8 flex justify-center mx-auto bg-[#D9D9D9]">
    <div class="w-full mt-20 w-[850px] bg-white shadow-lg rounded-lg px-10 py-8">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-extrabold text-[25px] text-gray-900 mt-4 tracking-wide">
                Form Pengajuan Aduan Akun
            </h2>
            <p class="text-[20px] mt-2">Silahkan isi form dibawah ini untuk mengajukan aduan</p>
        </div>

        <form action="<?= base_url('Simulasi/aduan'); ?>" method="post" class="space-y-5">

            <div>
                <label class="block font-semibold mb-1">
                    Nama Lengkap<span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" required
                    class="w-full outline-none border rounded-lg px-3 py-3 focus:ring-2 focus:ring-[#685036]"
                    placeholder="Masukkan nama lengkap Anda">
            </div>

            <div>
                <label class="block font-semibold mb-1">
                    NIK (Nomor Induk Kependudukan) <span class="text-red-500">*</span>
                </label>
                <input required type="text" name="nik" value="<?= isset($nik) ? $nik : '' ?>" inputmode="numeric"
                    maxlength="16" minlength="16" pattern="[0-9]{16}" title="NIK harus tepat 16 digit angka"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                    class="outline-none mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
            </div>

            <div>
                <label class="block font-semibold mb-1">
                    Nomor WhatsApp Aktif <span class="text-red-500">*</span>
                </label>
                <div class="flex gap-2">
                    <input type="text" required name="wa"
                        class="w-full outline-none border rounded-lg px-3 py-3 focus:ring-2 focus:ring-[#685036]"
                        id="waNumber" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                        oninput="this.value=this.value.replace(/[^0-9]/g,'') placeholder=" 08xxxxxxxxxx">
                    <button type="button" onclick="sendKodeWA()"
                        class="bg-[#42A5F5] px-4 rounded-lg text-white font-semibold">
                        Verifikasi
                    </button>
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">
                    Kode Verifikasi WhatsApp Aktif <span class="text-red-500">*</span>
                </label>
                <input type="text" name="kode_verifikasi" inputmode="numeric"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')" required
                    class="w-full outline-none border rounded-lg px-3 py-3 focus:ring-2 focus:ring-[#685036]"
                    id="kodeVerifikasi" placeholder="Masukkan kode OTP yang dikirimkan ke WhatsApp Anda">
            </div>

            <div class="mt-6">
                <div class="g-recaptcha" data-sitekey="6LeVh2orAAAAAKSYbs3xuG0-n3m7t3xppxzJbiMp">
                </div>
            </div>

            <div class="flex items-center mt-4">
                <input type="checkbox" required class="mr-2">
                <p class="text-sm text-gray-600">
                    Saya menyatakan data yang diisi benar
                </p>
            </div>

            <button type="submit"
                class="w-full bg-[#42A5F5] text-white font-bold py-3 rounded hover:brightness-110 transition">
                Kirim
            </button>

        </form>
    </div>
</section>


<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    let kodeAsli = '';

    function sendKodeWA() {
        const wa = document.getElementById('waNumber').value;

        if (!wa) {
            Swal.fire({
                icon: 'warning',
                title: 'Nomor WA kosong',
                text: 'Silakan isi nomor WhatsApp terlebih dahulu'
            });
            return;
        }

        kodeAsli = Math.floor(100000 + Math.random() * 900000).toString();

        Swal.fire({
            icon: 'success',
            title: 'Kode verifikasi berhasil dikirim ke WhatsApp',
            html: `
        Kode verifikasi telah dikirim ke WhatsApp Anda.<br>
        <small class="text-gray-500">(Dummy kode: <b>${kodeAsli}</b>)</small>
      `,
            confirmButtonColor: '#685036'
        });
    }
</script>