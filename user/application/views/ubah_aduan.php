<style>
  input[type="date"]::-webkit-datetime-edit-day-field:focus,
  input[type="date"]::-webkit-datetime-edit-month-field:focus,
  input[type="date"]::-webkit-datetime-edit-year-field:focus {
    background-color: #685036;
    color: white;
  }

  input[type="date"]::-webkit-date-and-time-value {
    color: #685036;
  }

  ::-webkit-calendar-picker-indicator:hover {
    filter: sepia(1) saturate(5) hue-rotate(20deg);
  }
</style>

<section class="p-4 md:p-8 flex justify-center mx-auto bg-[#D9D9D9]">
  <div class="min-h-screen flex items-center justify-center mt-24 md:mt-16 w-full bg-[#D9D9D9]">
    <form id="formAduan" action="<?= base_url('Welcome'); ?>" method="post"
      class="w-full max-w-5xl mx-auto bg-white shadow-lg rounded-lg space-y-4">

      <h2 class="text-xl text-center rounded-t-lg w-full font-bold text-white bg-[#685036] py-3 px-4 ">
        Ubah Laporan Aduan
      </h2>

      <div class="p-6">
        <h3 class="font-bold text-lg mb-3 border-b border-[#685036] border-b-2 pb-2  ">Data Pelapor</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-medium">
              NIK <span class="text-red-500">*</span>
            </label>

            <input required type="text" value="1234567890765432" name="nik" value="<?= isset($nik) ? $nik : '' ?>"
              inputmode="numeric" maxlength="16" minlength="16" pattern="[0-9]{16}"
              title="NIK harus tepat 16 digit angka" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
              class="outline-none mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
          </div>


          <div>
            <label class="text-sm font-medium">Nama Lengkap <span class="text-red-500">*</span></label>
            <input required type="text" value="Dhonan Ghazi Rahman" value="<?= isset($nama) ? $nama : '' ?>"
              class="outline-none  mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
          </div>

          <div>
            <label class="text-sm font-medium">Tempat Lahir <span class="text-red-500">*</span></label>
            <input required type="text" value="Tasikmalaya"
              class="outline-none   mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
          </div>

          <div>
            <label class="text-sm font-medium">Tanggal Lahir <span class="text-red-500">*</span></label>
            <div class="relative mt-1">
              <input id="tanggal" type="text" value="02/22/2005" placeholder="mm/dd/yyyy" class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 bg-white appearance-none
             focus:ring-2 focus:ring-[#685036] focus:border-[#685036]
             transition outline-none" />

              <span onclick="document.querySelector('#tanggal')._flatpickr.open()"
                class="absolute inset-y-0 right-3 flex items-center text-[#685036] cursor-pointer">
                <i class="bi bi-calendar text-lg"></i>
              </span>
            </div>
          </div>



          <div class="flex gap-2">
            <div>
              <label class="text-sm font-medium">Provinsi <span class="text-red-500">*</span></label>
              <select required class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
                <option value="DIY">DI Yogyakarta</option>
                <option value="">Pilih Provinsi</option>
              </select>
            </div>

            <div>
              <label class="text-sm font-medium">Kabupaten/Kota <span class="text-red-500">*</span></label>
              <select required class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
                <option>Sleman</option>
                <option>Bantul</option>
                <option>Kulon Progo</option>
                <option>Gunungkidul</option>
                <option>Kota Yogyakarta</option>
              </select>
            </div>

          </div>

          <div>
            <label class="text-sm font-medium">Jenis Kelamin <span class="text-red-500">*</span></label>
            <select required class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>

          <div class="">
            <label class="text-sm font-medium">Alamat Domisili <span class="text-red-500">*</span></label>
            <textarea required
              class="mt-1 w-full border border-gray-300 rounded-lg p-3 h-28 focus:ring-2 focus:ring-[#685036] outline-none ">Jl. Kaliurang KM 12, Sleman, Yogyakarta</textarea>
          </div>

          <div>
            <div>
              <label class="text-sm font-medium">Nomor WhatsApp Aktif <span class="text-red-500">*</span></label>
              <input required type="text" value="08123456789" inputmode="numeric"
                oninput="this.value=this.value.replace(/[^0-9]/g,'')" value="<?= isset($wa) ? $wa : '' ?>"
                class="outline-none  mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
            </div>

            <div>
              <label class="text-sm font-medium">Pekerjaan <span class="text-red-500">*</span></label>
              <input required type="text" value="Mahasiswa"
                class="outline-none  mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
            </div>
          </div>
        </div>

      </div>

      <div class="p-6">
        <h3 class="font-bold text-lg mb-3 border-b pb-2  border-[#685036] border-b-2">Data Aduan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">

          <div>
            <label class="text-sm font-medium">Judul Aduan <span class="text-red-500">*</span></label>
            <input required type="text" value="Penganiayaan"
              class="outline-none  mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="text-sm font-medium">
                Waktu Kejadian <span class="text-red-500">*</span>
              </label>

              <div class="relative mt-1">
                <input id="waktu" required type="text" value="02/22/2005 12.00" placeholder="mm/dd/yyyy hh.ii" class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 bg-white appearance-none
             outline-none
             focus:ring-2 focus:ring-[#685036] focus:border-[#685036]
             transition">

                <span onclick="document.querySelector('#waktu')._flatpickr.open()"
                  class="absolute inset-y-0 right-3 flex items-center text-[#685036] cursor-pointer">
                  <i class="bi bi-calendar text-lg"></i>
                </span>
              </div>
            </div>


            <div>
              <label class="text-sm font-medium">Wilayah Kejadian <span class="text-red-500">*</span></label>
              <select required
                class="outline-none  mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
                <option>Sleman</option>
                <option>Bantul</option>
                <option>Kulon Progo</option>
                <option>Gunungkidul</option>
                <option>Kota Yogyakarta</option>
              </select>
            </div>
          </div>

        </div>
        <div class="mt-4">
          <label class="text-sm font-medium">Tempat Kejadian<span class="text-red-500">*</span></label>
          <input type="text" value="Jl. Kaliurang KM 12, Sleman, Yogyakarta"
            class=" outline-none  mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036]">
        </div>
        <span class="text-xs text-gray-500">Gunakan GPS untuk lokasi kejadian jika tidak ada alamat yang sesuai</span>
        <div class="mt-6 space-y-2">
          <label class="text-sm font-medium text-gray-700">Titik GPS Anda</label>
          <textarea id="searchBox" name="lokasi"
            class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-700 h-24 focus:ring-2 focus:ring-[#685036] outline-none  transition">Jl. Kaliurang KM 12, Sleman, Yogyakarta</textarea>

          <p class="text-xs text-gray-500">
            Jika lokasi kurang tepat, geser ikon marker atau cari lokasi secara manual.
          </p>

          <div class="flex flex-col sm:flex-row gap-3">
            <input id="searchInput" type="text" placeholder="Cari lokasi/alamat..."
              class="w-full sm:flex-grow border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#685036] outline-none">
            <button id="searchButton"
              class="bg-[#42A5F5] hover:bg-[#4285F4] text-white px-4 py-2 rounded-lg transition w-full sm:w-auto">
              Cari
            </button>
          </div>

          <!-- Map -->
          <div id="map" class="rounded-lg shadow-md border border-gray-200"
            style="height: 350px; z-index: 0; position: relative;"></div>

          <input type="hidden" name="latitude" id="latitude">
          <input type="hidden" name="longitude" id="longitude">
        </div>

        <div class="mt-4">
          <label class="text-sm font-medium">Kronologi Kejadian <span class="text-red-500">*</span></label>
          <textarea required placeholder="Jelaskan kronologi kejadian secara lengkap..."
            class="mt-1 w-full border border-gray-300 rounded-lg p-3 h-28 focus:ring-2 focus:ring-[#685036] outline-none ">Penganiayaan yang terjadi pada tanggal 22 Februari 2005 di Jalan Kaliurang KM 12, Sleman, Yogyakarta</textarea>
        </div>
      </div>

      <div class="p-6">
        <h3 class="font-bold text-lg mb-3 border-b pb-2  border-[#685036] border-b-2">Bukti Pendukung</h3>
        <div id="fileUploadList" class="space-y-3">

          <div class="bg-[#D9D9D9] rounded-lg p-2">
            <label class="font-semibold relative left-3" for="">Bukti Pendukung 1 (foto KTP) <span
                class="text-red-500">*</span></label>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-3">
              <input type="file" class="w-full sm:flex-1 bg-white rounded-lg px-3 py-2">
            </div>
            <p class="text-xs text-[#685036] ml-3 mb-2 font-medium italic">File saat ini: ktp.jpg</p>
          </div>

          <div class="bg-[#D9D9D9] rounded-lg p-2">
            <label class="font-semibold relative left-3" for="">Bukti Pendukung 2<span
                class="text-red-500">*</span></label>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-3">
              <input type="file" class="w-full sm:flex-1 bg-white rounded-lg px-3 py-2">
            </div>
            <p class="text-xs text-[#685036] ml-3 mb-2 font-medium italic">File saat ini: bukti_kejadian.png</p>
          </div>
        </div>

        <div class="mt-2">
          <span class="text-sm text-[#666666]">Bukti pendukung dapat berupa foto, video, rekaman suara dan dokumen
            pdf</span>

        </div>
        <button type="button" onclick="addInput()" class="mt-3 bg-[#42A5F5] text-white px-4 py-2  rounded-lg">
          Tambah Bukti
        </button>
        <div class="g-recaptcha mb-4 mt-4" data-sitekey="6LeVh2orAAAAAKSYbs3xuG0-n3m7t3xppxzJbiMp"></div>
      </div>

      <div class="flex justify-end gap-3 px-6 pb-6">
        <a href="javascript:history.back()" class="px-5 py-2 border bg-[#E75F5F] text-white rounded-lg ">Batal</a>
        <button type="submit" class="px-5 py-2 bg-[#42A5F5] text-white rounded-lg ">
          Perbarui
        </button>
      </div>
    </form>
  </div>
</section>

<script>
  document.getElementById('formAduan').addEventListener('submit', function (e) {
    e.preventDefault();

    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: 'Aduan berhasil diperbarui.',
      confirmButtonColor: '#685036',
      confirmButtonText: 'OK'
    }).then((result) => {
      if (result.isConfirmed) {
        // window.location.href = "<?php echo base_url('Welcome'); ?>";
      }
    });
  });
</script>

<!-- Leaflet Maps -->
<script>
  let map, marker;
  const initialLat = -7.7956;
  const initialLng = 110.3695;

  function initMap() {
    // Initialize map
    map = L.map('map').setView([initialLat, initialLng], 15);

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Create draggable marker
    marker = L.marker([initialLat, initialLng], {
      draggable: true
    }).addTo(map);

    // Try to get user's current location
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition((position) => {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;
        const pos = [lat, lng];
        map.setView(pos, 15);
        marker.setLatLng(pos);
        updateAddress(lat, lng);
      });
    }

    // Handle marker drag
    marker.on('dragend', function (e) {
      const pos = marker.getLatLng();
      updateAddress(pos.lat, pos.lng);
    });

    // Handle map click
    map.on('click', function (e) {
      const pos = e.latlng;
      marker.setLatLng(pos);
      updateAddress(pos.lat, pos.lng);
    });
  }

  function updateAddress(lat, lng) {
    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lng;

    // Use Nominatim for reverse geocoding
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
      .then(response => response.json())
      .then(data => {
        if (data.display_name) {
          document.getElementById("searchBox").value = data.display_name;
        }
      })
      .catch(error => console.error('Error reverse geocoding:', error));
  }

  document.getElementById("searchButton").addEventListener("click", function (e) {
    e.preventDefault();
    const query = document.getElementById("searchInput").value;
    if (!query) return;

    // Use Nominatim for forward geocoding
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${query}`)
      .then(response => response.json())
      .then(data => {
        if (data.length > 0) {
          const result = data[0];
          const pos = [result.lat, result.lon];
          map.setView(pos, 15);
          marker.setLatLng(pos);
          updateAddress(result.lat, result.lon);
        } else {
          alert("Lokasi tidak ditemukan.");
        }
      })
      .catch(error => console.error('Error geocoding:', error));
  });

  // Run initMap on load
  window.onload = initMap;
</script>


<!-- file bukti upload -->
<script>
  let fileCount = 2;

  function addInput() {
    fileCount++;

    const div = document.createElement("div");
    div.className = "file-item bg-[#D9D9D9] rounded-lg p-2";

    div.innerHTML = `
      <label class="font-semibold relative left-3">
        Bukti Pendukung ${fileCount}
      </label>

      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-3">
        <input 
          type="file"
          class="w-full sm:flex-1 bg-white border border-gray-300 rounded-lg px-3 py-2"
        >

        <button
          type="button"
          onclick="removeInput(this)"
          class="bg-[#E75F5F] text-white px-3 py-2 rounded-lg transition w-full sm:w-auto"
        >
          ✕
        </button>
      </div>
    `;

    document.getElementById("fileUploadList").appendChild(div);
  }

  function removeInput(btn) {
    btn.closest(".file-item").remove();
  }
</script>
<script>
  function removeInput(btn) {
    btn.parentElement.parentElement.remove();
  }
</script>
<script>
  flatpickr("#tanggal", {
    disableMobile: "true",
    dateFormat: "m/d/Y",
    altInput: true,
    altFormat: "m/d/Y",
  });
</script>
<script>
  flatpickr("#waktu", {
    disableMobile: "true",
    enableTime: true,
    dateFormat: "m/d/Y H:i",
    altInput: true,
    altFormat: "m/d/Y H:i",
    time_24hr: true
  });
</script>
<style>
  .flatpickr-day:hover {
    background: #685036;
    color: white;
  }

  .flatpickr-day.selected,
  .flatpickr-day.startRange,
  .flatpickr-day.endRange {
    background: #685036;
    border-color: #685036;
    color: white;
  }

  .flatpickr-day.today {
    border-color: #685036;
  }

  .flatpickr-monthDropdown-month.selected {
    background: #685036 !important;
    color: #fff !important;
  }
</style>
<style>
  /* Hover tanggal */
  .flatpickr-day:hover {
    background: #685036;
    color: #fff;
  }

  /* Selected tanggal */
  .flatpickr-day.selected,
  .flatpickr-day.startRange,
  .flatpickr-day.endRange {
    background: #685036 !important;
    border-color: #685036 !important;
    color: #fff;
  }

  /* Hari ini */
  .flatpickr-day.today {
    border-color: #685036;
  }

  /* Hover bulan & tahun */
  .flatpickr-monthDropdown-month:hover,
  .flatpickr-current-month input.cur-year:hover {
    background: #685036 !important;
    color: #fff !important;
  }

  /* Dropdown bulan */
  .flatpickr-monthDropdown-month.selected {
    background: #685036 !important;
    color: #fff !important;
  }

  /* Hover waktu (jam & menit) */
  .flatpickr-time input:hover {
    background: #685036;
    color: #fff;
  }

  /* Arrow navigation */
  .flatpickr-prev-month:hover,
  .flatpickr-next-month:hover {
    color: #685036;
  }

  /* Hilangkan biru focus default */
  .flatpickr-calendar *:focus {
    outline: none;
    box-shadow: none;
  }
</style>




<!-- reCAPTCHA -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>