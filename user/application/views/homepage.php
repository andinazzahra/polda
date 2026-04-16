<style>
  .laporan-item {
    display: none;
  }

  .section-1 {
    position: relative;
    background: url('<?php echo base_url("../assets/bg2.png"); ?>') no-repeat center center scroll;
    background-size: cover;
  }

  @media (min-width: 768px) {
    .section-1 {
      background-attachment: fixed;
    }
  }

  .section-1::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(rgba(0, 0, 0, 0.6),
        rgba(0, 0, 0, 0.4));
    z-index: 1;
  }
</style>

<section class="section-1 w-full min-h-screen flex items-center justify-center px-6">

  <div class="relative z-10 max-w-4xl text-center">

    <h1 class="text-3xl md:text-5xl lg:text-[65px] font-extrabold text-white leading-tight tracking-wide drop-shadow-lg" data-aos="fade-down" data-aos-duration="1000">
      LAPOR KAMTIBMAS <span class="text-[#E6D3A3]">POLDA DIY</span>
    </h1>

    <p class="mt-5 text-[16px] text-gray-200 leading-snug max-w-xl mx-auto" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
      Sampaikan pengaduan Anda terkait keamanan dan ketertiban masyarakat
      di wilayah Daerah Istimewa Yogyakarta secara mudah, aman, dan cepat.
    </p>

    <div class="mt-8 flex gap-2 justify-center" data-aos="zoom-in" data-aos-delay="400" data-aos-duration="1000">

      <a href="<?php echo base_url('Welcome'); ?>#lacak_aduan" class="text-[16px] w-full sm:w-[180px] text-center
                border-2 border-white text-white py-3 rounded-md
                hover:bg-white hover:text-[#685036] transition font-semibold">
        Lacak Aduan
      </a>

      <a href="<?php echo base_url('User/masuk'); ?>" class="text-[16px] w-full sm:w-[180px] text-center
                bg-[#685036] text-white py-3 rounded-md
                hover:bg-[#5a3f28] transition font-semibold shadow-lg">
        Buat Aduan
      </a>

    </div>

  </div>

</section>


<main class=" mx-auto   z-90  w-full">

  <section class="bg-[#F6F2EE] py-12" id="langkah_aduan" data-aos="fade-up">
    <h1 class="relative w-max mx-auto text-center font-bold text-3xl md:text-[50px] text-[#685036]" data-aos="fade-up">
      Langkah Buat Aduan
    </h1>

    <p class="text-[20px] text-light text-center mb-20 mt-2" data-aos="fade-up" data-aos-delay="100">Alur penyampaian laporan Kamtibmas dari awal hingga selesai
      penanganan.
    </p>

    <!-- langkah buat aduan -->
    <div class="flex z-30 px-8 sm:flex-row flex-col justify-content-between gap-4 align-content-center">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-8 max-w-6xl mx-auto px-4">
        <div class="text-center flex flex-col items-center group" data-aos="fade-up" data-aos-delay="0">
          <div class="w-20 h-20 rounded-full bg-[#685036] text-white flex items-center justify-center mb-4 shadow-md transition-all duration-300
    group-hover:bg-[#E7E7E7] group-hover:text-[#685036]">

            <i class="bi bi-pencil text-4xl transition-all duration-300"></i>
          </div>

          <h3 class="text-[20px] font-semibold mb-2">Registrasi</h3>
          <p class="text-[16px] text-gray-600">
            Pengguna melakukan registrasi akun untuk memperoleh akses dalam menyampaikan laporan pengaduan.
          </p>
        </div>

        <div class="text-center flex flex-col items-center group" data-aos="fade-up" data-aos-delay="100">
          <div class="w-20 h-20 rounded-full bg-[#E7E7E7] text-[#685036] flex items-center justify-center mb-4 shadow-md transition-all duration-300
    group-hover:bg-[#685036] group-hover:text-white">

            <i class="bi bi-arrow-repeat text-4xl transition-all duration-300"></i>
          </div>

          <h3 class="text-[20px] font-semibold mb-2">Buat Laporan</h3>
          <p class="text-[16px] text-gray-600">
            Pengguna mengisi formulir aduan pada menu Buat Laporan dengan data dan kronologi kejadian secara lengkap dan
            jelas, kemudian mengirimkan laporan melalui sistem.
          </p>
        </div>

        <div class="text-center flex flex-col items-center group" data-aos="fade-up" data-aos-delay="200">
          <div class="w-20 h-20 rounded-full bg-[#685036] text-white flex items-center justify-center mb-4 shadow-md transition-all duration-300
    group-hover:bg-[#E7E7E7] group-hover:text-[#685036]">

            <i class="bi bi-hand-index text-4xl transition-all duration-300"></i>
          </div>

          <h3 class="text-[20px] font-semibold mb-2">Verifikasi</h3>
          <p class="text-[16px] text-gray-600">
            Laporan yang masuk akan diverifikasi oleh petugas untuk memastikan kelengkapan, kejelasan, dan kesesuaian
            informasi sebelum diproses lebih lanjut.
          </p>
        </div>
        <div class="text-center flex flex-col items-center group" data-aos="fade-up" data-aos-delay="300">
          <div class="w-20 h-20 rounded-full bg-[#E7E7E7] text-[#685036] flex items-center justify-center mb-4 shadow-md transition-all duration-300
    group-hover:bg-[#685036] group-hover:text-white">

            <i class="bi bi-person-workspace text-4xl transition-all duration-300"></i>
          </div>

          <h3 class="text-[20px] font-semibold mb-2">Tindak Lanjut</h3>
          <p class="text-[16px] text-gray-600">
            Laporan yang telah diverifikasi akan diteruskan kepada petugas terkait untuk dilakukan penanganan sesuai
            dengan jenis aduan.
          </p>
        </div>
        <div class="text-center flex flex-col items-center group" data-aos="fade-up" data-aos-delay="400">
          <div class="w-20 h-20 rounded-full bg-[#685036] text-white flex items-center justify-center mb-4 shadow-md transition-all duration-300
    group-hover:bg-[#E7E7E7] group-hover:text-[#685036]">

            <i class="bi bi-check-circle text-4xl transition-all duration-300"></i>
          </div>

          <h3 class="text-[20px] font-semibold mb-2">Penyelesaian</h3>
          <p class="text-[16px] text-gray-600">
            Aduan dinyatakan selesai setelah proses penanganan dilakukan dan status aduan diperbarui menjadi selesai
            pada sistem.
          </p>
        </div>


      </div>
    </div>

  </section>

  <section class="py-20" id="layanan" data-aos="fade-up">
    <h1 class="relative w-max mx-auto text-center font-bold text-3xl md:text-[50px] text-[#685036]" data-aos="fade-up">
      Layanan Kami
    </h1>

    <p class="text-[20px] text-center mb-8 mt-2 text-gray-600" data-aos="fade-up" data-aos-delay="100">
      Layanan utama untuk memudahkan pelaporan dan pemantauan aduan Kamtibmas.
    </p>

    <div class="max-w-6xl mx-auto px-4 py-12">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 justify-items-center">
        <div
          class="bg-[#F6F2EE] w-full max-w-[360px] h-auto min-h-[360px] rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition" data-aos="flip-left" data-aos-delay="0">

          <div
            class="w-20 h-20 mx-auto mb-6 rounded-full bg-[#685036] flex items-center justify-center text-white text-3xl font-bold">
            1
          </div>

          <h3 class="text-[20px] font-semibold text-gray-800 mb-3">
            Pengaduan Kamtibmas Online
          </h3>

          <p class="text-[16px] text-gray-600 leading-relaxed">
            Sampaikan laporan terkait keamanan dan ketertiban masyarakat secara online melalui formulir pengaduan yang
            telah disediakan.
          </p>

        </div>
        <div
          class="bg-[#F6F2EE] w-full max-w-[360px] h-auto min-h-[360px] rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition" data-aos="flip-left" data-aos-delay="200">

          <div
            class="w-20 h-20 mx-auto mb-6 rounded-full bg-[#685036] flex items-center justify-center text-white text-3xl font-bold">
            2
          </div>

          <h3 class="text-[20px] font-semibold text-gray-800 mb-3">
            Lacak Aduan
          </h3>

          <p class="text-[16px] text-gray-600 leading-relaxed">
            Pantau perkembangan laporan Kamtibmas menggunakan Nomor Tracking ID untuk mengetahui status penanganan
            laporan.
          </p>

        </div>
        <div
          class="bg-[#F6F2EE] w-full max-w-[360px] h-auto min-h-[360px] rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition" data-aos="flip-left" data-aos-delay="400">

          <div
            class="w-20 h-20 mx-auto mb-6 rounded-full bg-[#685036] flex items-center justify-center text-white text-3xl font-bold">
            3
          </div>

          <h3 class="text-[20px] font-semibold text-gray-800 mb-3">
            Chat dengan Petugas
          </h3>

          <p class="text-[16px] text-gray-600 leading-relaxed">
            Berkomunikasi secara langsung dengan petugas untuk memperoleh tanggapan, klarifikasi, atau informasi
            lanjutan terkait laporan yang diajukan.
          </p>

        </div>

      </div>
    </div>
  </section>


  <section class="bg-[#D9D9D9] py-12 px-4 sm:px-0" id="lacak_aduan" data-aos="fade-up">
    <h1 class="relative w-max mx-auto text-center font-bold text-3xl md:text-[50px] text-[#685036]" data-aos="fade-up">
      Cari dan Lacak Aduan
    </h1>
    <form id="formTracking" class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center mt-2 md:mt-12" data-aos="fade-up" data-aos-delay="200"
      action="<?= base_url('Simulasi/detail_aduan') ?>">
      <input type="text" name="kode" id="trackingId" placeholder="Masukkan Tracking ID Anda" class="w-full sm:w-[380px] px-5 py-3 bg-transparent border border-[#685036]
             rounded-sm outline-none text-sm sm:text-base" />

      <button type="submit" class="w-full sm:w-[150px] px-6 py-3 font-semibold text-[20px] bg-[#685036] text-white
             rounded-sm tracking-wide shadow-md transition-all duration-300
             hover:bg-white hover:text-[#685036] hover:scale-[1.05]
             active:scale-[0.97] focus:ring-2 focus:ring-white/50">
        Lacak
      </button>
    </form>
  </section>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
  </script>


</main>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
  const dummyTracking = {
    "LAP202510273555": {
      nama: "Dhonan Ghazi Rahman",
      status: "Diproses"
    },

  };

  document.getElementById("formTracking").addEventListener("submit", function (e) {
    e.preventDefault();

    const trackingId = document.getElementById("trackingId").value.trim();

    if (trackingId === "") {
      Swal.fire({
        icon: "warning",
        title: "Tracking ID Kosong",
        text: "Silakan masukkan Tracking ID Anda terlebih dahulu.",
        confirmButtonColor: "#685036",
        confirmButtonText: "Mengerti",
        customClass: {
          popup: "rounded-xl",
          confirmButton: "px-6 py-2"
        }
      });
      return;
    }

    if (!dummyTracking[trackingId]) {

      const dummyList = Object.keys(dummyTracking)
        .map(id => `<li class="py-1"><b>${id}</b></li>`)
        .join("");

      Swal.fire({
        icon: "error",
        title: "Tracking ID Tidak Ditemukan",
        html: `
      <div style="text-align:center">
        <p>Tracking ID <b>${trackingId}</b> tidak tersedia.</p>
        <p style="margin-top:10px;font-size:14px;">
          Contoh Tracking ID yang valid:
        </p>
        <ul style="margin-top:6px;padding-left:18px;">
          ${dummyList}
        </ul>
      </div>
    `,
        confirmButtonColor: "#685036",
        confirmButtonText: "Coba Lagi",
        customClass: {
          popup: "rounded-xl",
          confirmButton: "px-6 py-2"
        }
      });

      return;
    }

    window.location.href =
      "<?= base_url('Simulasi/detail_aduan') ?>?kode=" + trackingId;

  });
</script>