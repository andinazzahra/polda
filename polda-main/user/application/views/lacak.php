<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>


<style>
  body {
    background-color: #f8f9fa;
  }

  .logo {
    width: 120px;
    margin: 1rem auto;
    display: block;
  }

  .left-panel {
    background-color: #b91c1c;
    color: white;
    padding: 1rem;
    border-radius: 0.75rem;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  }

  .tracking-id {
    background-color: #fff;
    color: #b91c1c;
    padding: 0.5rem 1rem;
    font-weight: bold;
    border-radius: 0.25rem;
    display: inline-block;
    margin-bottom: 1rem;
  }

  #map {
    height: 250px;
    width: 100%;
    border-radius: 8px;
    margin-bottom: 1rem;
  }

  .btn-selesai {
    background-color: white;
    color: #b91c1c;
    font-weight: bold;
    border: none;
    padding: 0.5rem 1.25rem;
    border-radius: 0.5rem;
  }

  .chat-box {
    background: white;
    border-radius: 0.75rem;
    padding: 1rem;
    height: 65vh;
    overflow-y: auto;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  }

  .message {
    max-width: 75%;
    padding: 0.75rem 1rem;
    border-radius: 1rem;
    margin-bottom: 1rem;
  }

  .message.user {
    background-color: #f1f3f5;
    align-self: flex-start;
    border-top-left-radius: 0;
  }

  .message.admin {
    background-color: #dbeafe;
    align-self: flex-end;
    border-top-right-radius: 0;
  }

  .status-label {
    background-color: #0d6efd;
    color: #fff;
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
  }

  .input-area {
    background: white;
    padding: 1rem;
    border-top: 1px solid #dee2e6;
    border-radius: 0 0 0.75rem 0.75rem;
    box-shadow: 0 -1px 3px rgba(0, 0, 0, 0.05);
  }

  .avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
  }

  @media (max-width: 768px) {
    .chat-box {
      height: auto;
    }

    .row {
      flex-direction: column;
    }
  }
</style>

<body>
  <div class="container mt-3">
    <div class="row g-4">

      <!-- Panel Kiri -->
      <div class="col-md-4">
        <div class="left-panel">
          <div class="tracking-id">TRACKING ID <?= htmlspecialchars($aduan->tracking_id) ?></div>
          <p><strong>Kategori Aduan</strong><br><?= htmlspecialchars($aduan->kategori_nama) ?></p>
          <p><strong>Judul Aduan</strong><br><?= htmlspecialchars($aduan->judul) ?></p>
          <p><strong>Lokasi Aduan</strong><br><?= htmlspecialchars($aduan->wilayah) ?></p>
          <p><strong>Alamat</strong><br><span id="alamatAduan">Memuat alamat...</span></p>
          <input type="hidden" id="lat" value="<?= $aduan->latitude ?>">
          <input type="hidden" id="lng" value="<?= $aduan->longitude ?>">

          <?php if (!empty($aduan->latitude) && !empty($aduan->longitude)): ?>
            <div id="map"></div>
          <?php else: ?>
            <p class="text-white fst-italic">Lokasi tidak tersedia</p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Panel Kanan -->
      <div class="col-md-8 d-flex flex-column">

        <!-- Header Chat -->
        <div class="d-flex align-items-center p-3 border bg-white rounded-top">
          <i class="fas fa-user-circle me-3" style="font-size: 48px; color: #6c757d;"></i>
          <div>
            <strong>
              <?php
              if ($aduan->status === 'anonim') {
                echo 'Warga ' . rand(1000, 9999);
              } elseif ($aduan->status === 'rahasia') {
                echo 'Rahasia';
              } else {
                echo htmlspecialchars($aduan->nama);
              }
              ?>
            </strong><br>
            <small><?= date('d F Y', strtotime($aduan->tanggal)) ?></small>
          </div>
          <div class="ms-auto">
            <span class="status-label">
              <?= htmlspecialchars($aduan->status_aduan) ?>
            </span>
          </div>
        </div>
        <div class="chat-box d-flex flex-column p-3" style="flex: 1; overflow-y: auto; background-color: #f8f9fa;">
          <div class="d-flex mb-3">
            <div class="message user">
              <?= nl2br(htmlspecialchars($aduan->deskripsi)) ?>
              <?php if (!empty($aduan->lampiran)): ?>
                <br><img src="<?= base_url('../assets/lampiran/' . $aduan->lampiran) ?>" alt="Lampiran"
                  class="rounded mt-2" style="width: 150px;" />
              <?php endif; ?>
            </div>
          </div>
          <?php foreach ($balasan as $b): ?>
            <?php if (in_array($b->pengirim, ['admin', 'editor'])): ?>
              <div class="d-flex justify-content-end align-items-start mb-3">
                <div class="message admin text-end">
                  <?= nl2br(htmlspecialchars($b->isi_balasan)) ?>
                  <?php if (!empty($b->lampiran)): ?>
                    <br>
                    <img src="<?= base_url('../assets/lampiran/' . $b->lampiran) ?>" alt="Lampiran" class="rounded mt-2"
                      style="width: 150px;" />
                  <?php endif; ?>
                </div>
                <img src="<?= base_url('../assets/logo.png') ?>" alt="Admin" class="ms-2"
                  style="width: 36px; height: 36px; border-radius: 50%;" />
              </div>
            <?php else: ?>
              <div class="d-flex align-items-start mb-3">
                <div class="message user">
                  <?= nl2br(htmlspecialchars($b->isi_balasan)) ?>
                  <?php if (!empty($b->lampiran)): ?>
                    <br><img src="<?= base_url('../assets/lampiran/' . $b->lampiran) ?>" alt="Lampiran" class="rounded mt-2"
                      style="width: 150px;" />
                  <?php endif; ?>
                </div>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <div class="input-area border-top p-2 bg-white">
          <form action="<?= base_url('lacak/balas/' . $aduan->id) ?>" method="post" enctype="multipart/form-data"
            class="d-flex align-items-center gap-2 position-relative">
            <label for="lampiran" class="btn btn-light p-2 m-0 position-relative" style="border: none;">
              <i class="fas fa-paperclip text-secondary"></i>
              <span id="previewCount"
                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                style="font-size: 0.6rem; display: none;">0</span>
            </label>

            <input type="file" id="lampiran" name="lampiran" accept="image/*" multiple class="d-none"
              onchange="updateLampiranCount()" />

            <input type="text" name="isi_balasan" class="form-control" placeholder="Ketik pesan" required />
            <button type="submit" class="btn btn-primary">Kirim</button>
          </form>
        </div>

      </div>


      <!-- Leaflet JS -->
      <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
        const formBalasan = document.querySelector("form[action*='lacak/balas']");
        formBalasan.addEventListener("submit", function (e) {
          e.preventDefault();

          Swal.fire({
            title: 'Mengirim...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          setTimeout(() => {
            formBalasan.submit();
          }, 1000);
        });
      </script>
      <script>
        document.addEventListener("DOMContentLoaded", function () {
          const lat = document.getElementById("lat").value;
          const lng = document.getElementById("lng").value;

          fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(response => response.json())
            .then(data => {
              const alamat = data.display_name || 'Alamat tidak ditemukan';
              document.getElementById("alamatAduan").innerText = alamat;
            })
            .catch(err => {
              document.getElementById("alamatAduan").innerText = 'Gagal memuat alamat';
            });
        });
      </script>

      <?php if (isset($_SESSION['success'])): ?>
        <script>
          Swal.fire({
            icon: 'success',
            title: 'Sukses!',
            text: '<?= $_SESSION['success']; ?>'
          });
        </script>
        <?php unset($_SESSION['success']); endif; ?>



      <?php if (!empty($aduan->latitude) && !empty($aduan->longitude)): ?>
        <script>
          const map = L.map('map').setView([<?= $aduan->latitude ?>, <?= $aduan->longitude ?>], 14);
          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
          }).addTo(map);
          L.marker([<?= $aduan->latitude ?>, <?= $aduan->longitude ?>]).addTo(map)
            .bindPopup('Lokasi Aduan').openPopup();
        </script>
      <?php endif; ?>
      <script>
        function updateLampiranCount() {
          const input = document.getElementById('lampiran');
          const badge = document.getElementById('previewCount');
          const total = input.files.length;

          if (total > 0) {
            badge.textContent = total;
            badge.style.display = 'inline-block';
          } else {
            badge.style.display = 'none';
          }
        }
      </script>

</body>

</html>