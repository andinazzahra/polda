<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>
    Lapor Polda DIY
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&amp;display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>

<body class="bg-white text-black">

   <!-- Hero Section -->
  <section class="relative w-full">
    <img class="w-full h-[300px] sm:h-[400px] md:h-[500px] object-cover brightness-75"
      src="<?php echo base_url('../assets/polda.png') ?>" alt="POLDA DIY" />
    <div class="absolute inset-0 flex flex-col justify-center items-center text-white text-center px-4"
      style="text-shadow: 0 0 5px rgba(0,0,0,0.7)">
      <h1 class="text-6xl font-bold text-white">
        LAPOR KAMTIBMAS POLDA DIY
      </h1>
      <p class="mt-2 text-base sm:text-lg md:text-xl font-normal max-w-3xl">
        E-lapor Keamanan Ketertiban Masyarakat
      </p>
    </div>
  </section>
  <!-- Main Content -->
  <main class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Left Column: Riwayat Aduan -->
    <section class="md:col-span-1 border border-black rounded-sm p-4">
      <h2 class="font-semibold border-b border-black pb-1 mb-4 text-center">
        Riwayat Aduan
      </h2>
      <!-- Timeline -->
      <?php
      $status = strtolower($detail['status_aduan'] ?? '');
      $timeline = [];

      if ($status === 'terkirim' || $status === 'dibaca' || $status === 'diresponse' || $status === 'selesai') {
        $timeline[] = [
          'label' => 'Dikirim',
          'badge_color' => 'bg-red-800',
          'dot_color' => 'bg-red-800',
          'time' => date('d F Y \p\u\k\u\l H:i', strtotime($detail['tanggal'] ?? now())),
        ];
      }
      if ($status === 'dibaca' || $status === 'diresponse' || $status === 'selesai') {
        $timeline[] = [
          'label' => 'Dibaca',
          'badge_color' => 'bg-gray-700',
          'dot_color' => 'bg-gray-700',
          'time' => !empty($detail['dibaca_at']) ? date('d F Y \p\u\k\u\l H:i', strtotime($detail['dibaca_at'])) : '-',
        ];
      }
      if ($status === 'diresponse' || $status === 'selesai') {
        $timeline[] = [
          'label' => 'Diresponse',
          'badge_color' => 'bg-blue-600',
          'dot_color' => 'bg-blue-600',
          'time' => !empty($detail['ditanggapi_at']) ? date('d F Y \p\u\k\u\l H:i', strtotime($detail['ditanggapi_at'])) : '-',
        ];
      }
      if ($status === 'selesai') {
        $timeline[] = [
          'label' => 'Selesai',
          'badge_color' => 'bg-green-600',
          'dot_color' => 'bg-green-600',
          'time' => !empty($detail['selesai_at']) ? date('d F Y \p\u\k\u\l H:i', strtotime($detail['selesai_at'])) : '-',
        ];
      }
      ?>
      <div class="space-y-6">
        <?php foreach ($timeline as $index => $item): ?>
          <div class="flex items-center space-x-4">
            <div class="flex flex-col items-center">
              <div class="w-5 h-5 rounded-full <?= $item['dot_color'] ?> border-2 border-black"></div>
              <?php if ($index < count($timeline) - 1): ?>
                <div class="w-[2px] h-16 bg-black"></div>
              <?php endif; ?>
            </div>
            <div class="flex-1">
              <div class="<?= $item['badge_color'] ?> text-white px-4 py-3 rounded-sm font-semibold text-sm">
                <?= $item['label'] ?>
              </div>
              <p class="text-xs text-gray-600 mt-1"><?= $item['time'] ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Komentar Section -->
      <div class="mt-6 bg-red-800 p-4 rounded-sm text-white">
        <!-- Button Tabs -->
        <div class="flex space-x-3 mb-3 text-xs font-normal">
          <button onclick="showTab('komentar')"
            class="tab-button flex items-center space-x-1 border border-white rounded px-2 py-1 active" type="button">
            <i class="far fa-comment-alt"></i><span>Komentar</span>
          </button>
          <button onclick="showTab('lampiran')"
            class="tab-button flex items-center space-x-1 border border-white rounded px-2 py-1" type="button">
            <i class="far fa-file"></i><span>Lampiran</span>
          </button>
          <button onclick="showTab('lokasi')"
            class="tab-button flex items-center space-x-1 border border-white rounded px-2 py-1" type="button">
            <i class="fas fa-map-marker-alt"></i><span>Lokasi</span>
          </button>
        </div>

        <!-- Konten Komentar -->
        <div id="komentar" class="tab-content block">
          <p class="mb-2 font-semibold text-lg">Komentar</p>
          <?php if (!empty($komentar)): ?>
            <div class="space-y-3 mb-3">
              <?php foreach ($komentar as $komen): ?>
                <div class="bg-red-900 px-3 py-2 rounded-sm text-sm text-white">
                  <p><?= nl2br(htmlspecialchars($komen->isi_pesan)) ?></p>
                  <p class="text-[10px] text-gray-300 mt-1">
                    <?= date('d-m-Y, H:i', strtotime($komen->waktu_kirim)) ?> WIB
                  </p>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="text-sm text-gray-500 mb-3">Belum ada komentar.</p>
          <?php endif; ?>

          <form action="<?= base_url('buat_aduan/kirim_komentar/' . $detail['id']) ?>" method="post">
            <textarea name="isi_pesan"
              class="w-full bg-red-900 border border-red-700 rounded-sm px-3 py-2 text-white text-sm resize-none"
              placeholder="Tulis Komentar" rows="5" required></textarea>

            <button class="mt-3 bg-red-700 text-white text-xs font-semibold px-4 py-1 rounded-sm hover:bg-red-600"
              type="submit">Kirim</button>
          </form>
        </div>

        <!-- Konten Lampiran -->
        <div id="lampiran" class="tab-content hidden">
          <p class="mb-2 font-semibold text-lg">Lampiran</p>

          <?php if (!empty($lampiran_list)): ?>
            <div id="carouselLampiran" class="carousel slide w-full max-w-md" data-bs-ride="carousel">
              <div class="carousel-inner rounded border border-gray-300 shadow">
                <?php foreach ($lampiran_list as $index => $file): ?>
                  <div class="carousel-item <?= $index === 0 ? 'active' : ''; ?>">
                    <img src="<?= base_url('../assets/lampiran/' . $file); ?>"
                      class="d-block mx-auto object-contain h-64 w-64 border border-gray-300 rounded shadow-sm bg-white"
                      alt="Lampiran <?= $index + 1 ?>">
                  </div>
                <?php endforeach; ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carouselLampiran" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                <span class="visually-hidden">Sebelumnya</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carouselLampiran" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                <span class="visually-hidden">Selanjutnya</span>
              </button>
            </div>
          <?php else: ?>
            <p class="text-sm italic">--- Tidak ada lampiran ---</p>
          <?php endif; ?>
        </div>


        <!-- Konten Lokasi -->
        <div id="lokasi" class="tab-content hidden">
          <p class="mb-2 font-semibold text-lg">Lokasi</p>
          <?php if (!empty($detail['latitude']) && !empty($detail['longitude'])): ?>
            <div id="map" style="height: 300px;" class="rounded-sm overflow-hidden"></div>
          <?php else: ?>
            <p class="text-sm italic">--- Lokasi tidak tersedia ---</p>
          <?php endif; ?>
        </div>
      </div>

    </section>
    <!-- Right Column: Detail & Tanggapan -->
    <section class="md:col-span-2 space-y-6">
      <!-- Detail Aduan -->
      <article class="border border-black rounded-sm p-4">
        <?php
        $status = strtolower($detail['status'] ?? '');
        if ($status === 'anonim') {
          $nama = 'Warga-' . rand(1000, 9999);
        } elseif ($status === 'rahasia') {
          $nama = 'Rahasia';
        } else {
          $nama = $detail['nama'] ?? 'Tidak Diketahui';
        }

        $statusAduan = strtolower($detail['status_aduan'] ?? '');
        $warnaStatusAduan = match ($statusAduan) {
          'terkirim' => 'bg-gray-400',
          'dibaca' => 'bg-blue-500',
          'diresponse' => 'bg-orange-500',
          'selesai' => 'bg-green-500',
          default => 'bg-gray-300',
        };

        $kategori = $detail['kategori_nama'] ?? 'Kategori Tidak Diketahui';
        $judul = $detail['judul'] ?? 'Judul Tidak Diketahui';
        $tanggal = isset($detail['tanggal']) ? date('d-m-Y, H:i', strtotime($detail['tanggal'])) . ' WIB' : 'Waktu tidak tersedia';
        ?>

        <div class="flex items-center space-x-3 mb-3">
          <div class="w-10 h-10 rounded-full bg-gray-900 flex justify-center items-center text-white text-lg">
            <i class="fas fa-user"></i>
          </div>
          <div>
            <p class="font-semibold text-sm"><?= htmlspecialchars($nama) ?></p>
            <p class="text-xs text-gray-600"><?= $tanggal ?></p>
          </div>
        </div>

        <div class="flex-grow">
          <h4 class="font-bold text-base mb-1"><?= htmlspecialchars($judul) ?></h4>
          <p class="text-sm text-justify"><?= htmlspecialchars($detail['deskripsi'] ?? '') ?></p>
        </div>

        <div class="flex space-x-2 mt-3">
          <span class="text-white px-2 py-1 rounded text-xs bg-red-700"><?= htmlspecialchars($kategori) ?></span>
          <span
            class="text-white px-2 py-1 rounded text-xs <?= $warnaStatusAduan ?>"><?= htmlspecialchars($detail['status_aduan']) ?></span>
        </div>
      </article>

      <article class="bg-gray-300 p-6 rounded-sm">
        <div class="mb-3">
          <span class="inline-block bg-red-700 text-white text-xs font-semibold px-3 py-1 rounded-sm">
            <?= htmlspecialchars($detail['kategori_nama'] ?? 'Tidak Diketahui') ?>
          </span>
        </div>

        <h3 class="font-semibold text-lg mb-3">
          Tanggapan Polda DIY
        </h3>

        <?php if (!empty($detail['balasan_akhir'])): ?>
          <p class="text-xs leading-relaxed mb-2">
            <?= nl2br(htmlspecialchars($detail['balasan_akhir'])) ?>
          </p>

          <?php if (!empty($detail['isi_pesan'])): ?>
            <p class="text-xs leading-relaxed mt-3 border-t pt-3 text-gray-700 italic">
              <strong><?= htmlspecialchars($detail['pengirim']) ?>:</strong>
              <?= nl2br(htmlspecialchars($detail['isi_pesan'])) ?>
              <br>
              <span class="text-[10px] text-gray-500">
                <?= date('d-m-Y, H:i', strtotime($detail['waktu_kirim'])) ?> WIB
              </span>
            </p>
          <?php endif; ?>

          <p class="text-[11px] text-right text-gray-600 mt-3">
            Diselesaikan pada: <?= date('d-m-Y, H:i', strtotime($detail['tanggal_akhir'])) ?> WIB
          </p>
        <?php else: ?>
          <p class="text-xs text-gray-700 italic">
            Belum ada tanggapan dari pihak Polda DIY.
          </p>
        <?php endif; ?>
      </article>


    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      function showTab(id) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.getElementById(id).classList.remove('hidden');

        document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('bg-white', 'text-red-800'));
        event.target.closest('button').classList.add('bg-white', 'text-red-800');

        if (id === 'lokasi' && typeof initMap === 'function') {
          initMap();
        }
      }
    </script>
    <?php if (!empty($detail['latitude']) && !empty($detail['longitude'])): ?>
      <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
      <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
      <script>
        let mapInitialized = false;
        function initMap() {
          if (mapInitialized) return;
          mapInitialized = true;
          const map = L.map('map').setView([<?= $detail['latitude'] ?>, <?= $detail['longitude'] ?>], 16);
          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
          L.marker([<?= $detail['latitude'] ?>, <?= $detail['longitude'] ?>]).addTo(map)
            .bindPopup("Lokasi Kejadian").openPopup();
        }
      </script>
    <?php endif; ?>


  </main>
</body>

</html>