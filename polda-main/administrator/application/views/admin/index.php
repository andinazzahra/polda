<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/menu'); ?>

<main class="ml-64 mt-16 p-8 min-h-screen">
    <h1 class="text-2xl font-semibold text-gray-800">Admin</h1>
    <div class="flex flex-col md:flex-row justify-end items-stretch md:items-center gap-3 mb-6">
        <a href="<?php echo site_url('admin/tambah'); ?>"
            class="w-full md:w-auto text-center bg-[#685036] text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
            Tambah Akun
        </a>
        <div class="relative w-full md:w-56">
            <input type="text" id="searchInput" placeholder="Cari..."
                class="pl-4 pr-10 py-2 rounded-full bg-[#FCFCFC] outline-none w-full md:w-56 focus:ring-2 focus:ring-[#685036]">
            <i class="bi bi-search absolute right-3 top-2.5 text-gray-600"></i>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6">

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="adminTable">
                <thead>
                    <tr class="border-b text-gray-700">
                        <th class="py-3">No</th>
                        <th>Nama</th>
                        <th>Surel</th>
                        <th>Foto</th>
                        <th>Level</th>
                        <th>Satker</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <tr id="row-1" class="border-b item-row border-b transition">
                        <td class="py-3">1</td>
                        <td>Aulia</td>
                        <td>aulia@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Administrator</td>
                        <td class="status-cell">SPKT</td>

                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>

                            </div>
                        </td>
                    </tr>

                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">2</td>
                        <td>Rachma</td>
                        <td>rachma@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>" alt="Foto"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Petugas</td>
                        <td>SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>

                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">3</td>
                        <td>Azzahra</td>
                        <td>azzahra@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>" alt="Foto"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Administrator</td>
                        <td>RESKRIMSUS</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>

                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">4</td>
                        <td>Dhonan</td>
                        <td>dhonan@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>" alt="Foto"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Petugas</td>
                        <td>RESKRIMUM</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>

                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">5</td>
                        <td>Ghazi</td>
                        <td>ghazi@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>" alt="Foto"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Petugas</td>
                        <td>SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>

                            </div>
                        </td>
                    </tr>
                    <!-- Data Statis Tambahan -->
                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">6</td>
                        <td>Budi Santoso</td>
                        <td>budi@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Administrator</td>
                        <td>SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">7</td>
                        <td>Santi Rahayu</td>
                        <td>santi@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Petugas</td>
                        <td>RESKRIMUM</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">8</td>
                        <td>Heru Prasetyo</td>
                        <td>heru@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Petugas</td>
                        <td>RESKRIMSUS</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">9</td>
                        <td>Maya Indah</td>
                        <td>maya@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Petugas</td>
                        <td>SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row border-b transition">
                        <td class="py-3">10</td>
                        <td>Joko Susilo</td>
                        <td>joko@gmail.com</td>
                        <td class="py-3">
                            <img src="<?= base_url('../assets/gambar/avatar.png'); ?>"
                                class="w-10 h-10 rounded-full object-cover border">
                        </td>
                        <td>Petugas</td>
                        <td>SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('admin/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                                <a href="<?= site_url('admin/hapus/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-[#978881] hover:bg-gray-300 transition">
                                    <i class="bi bi-x-lg text-white font-semibold text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="flex flex-col md:flex-row justify-end items-center gap-3 mt-6">
            <button id="prevBtn" onclick="changePage(currentPage - 1)"
                class="w-full md:w-auto bg-[#685036] text-white px-4 py-1 rounded-lg hover:bg-[#5a452e] transition disabled:opacity-50">
                Previous
            </button>

            <div id="pageNumbers" class="flex gap-2">
            </div>

            <button id="nextBtn" onclick="changePage(currentPage + 1)"
                class="w-full md:w-auto bg-[#685036] text-white px-4 py-1 rounded-lg hover:bg-[#5a452e] transition disabled:opacity-50">
                Next
            </button>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const rowsPerPage = 5;
        let currentPage = 1;
        let filteredRows = [];

        function filterTable() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const allRows = document.querySelectorAll('.item-row');
            filteredRows = [];

            allRows.forEach(row => {
                const text = row.innerText.toLowerCase();
                const matchesSearch = text.includes(searchInput);

                if (matchesSearch) {
                    row.style.display = "";
                    filteredRows.push(row);
                } else {
                    row.style.display = "none";
                }
            });

            currentPage = 1;
            updatePagination();
        }

        function updatePagination() {
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);

            filteredRows.forEach(row => row.style.display = "none");

            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            for (let i = start; i < end && i < filteredRows.length; i++) {
                filteredRows[i].style.display = "";
            }

            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages || totalPages === 0;

            const pageNumbersContainer = document.getElementById('pageNumbers');
            pageNumbersContainer.innerHTML = '';

            for (let i = 1; i <= totalPages; i++) {
                const btn = document.createElement('button');
                btn.innerText = i;
                btn.classList.add('px-3', 'py-1', 'rounded-lg', 'border', 'transition');

                if (i === currentPage) {
                    btn.classList.add('bg-[#685036]', 'text-white', 'border-[#685036]');
                } else {
                    btn.classList.add('bg-white', 'text-gray-700', 'border-gray-300', 'hover:bg-[#685036]', 'hover:text-white');
                }

                btn.onclick = () => changePage(i);
                pageNumbersContainer.appendChild(btn);
            }
        }

        function changePage(page) {
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            updatePagination();
        }

        document.getElementById('searchInput').addEventListener('input', filterTable);

        window.onload = function () {
            filterTable();
        };

        function toggleStatus(id) {
            const row = document.getElementById("row-" + id);
            const btn = row.querySelector(".toggle-btn");
            const icon = btn.querySelector("i");
            const statusCell = row.querySelector(".status-cell");

            const isDisabled = row.classList.contains("opacity-50");

            if (!isDisabled) {
                Swal.fire({
                    title: "Nonaktifkan akun?",
                    text: "Akun ini akan dinonaktifkan.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#685036",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Nonaktifkan"
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.classList.add("opacity-50", "bg-gray-100");
                        statusCell.innerText = "Nonaktif";
                        btn.classList.remove("bg-[#978881]");
                        btn.classList.add("bg-[#978881]");
                        icon.classList.remove("bi-x-lg", "text-white");
                        icon.classList.add("bi-play-circle-fill", "text-white");
                    }
                });
            } else {
                Swal.fire({
                    title: "Aktifkan kembali?",
                    text: "Akun akan diaktifkan kembali.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#685036",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Aktifkan"
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.classList.remove("opacity-50", "bg-gray-100");
                        statusCell.innerText = "SPKT";
                        btn.classList.remove("bg-green-500");
                        btn.classList.add("bg-[#685036]");
                        icon.classList.remove("bi-play-circle-fill");
                        icon.classList.add("bi-x-lg");
                    }
                });
            }
        }
    </script>
    <script>
        <?php if (isset($tambah) && $tambah): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data berhasil ditambahkan.',
                confirmButtonText: 'Lanjut',
                confirmButtonColor: '#685036',
                timer: 3000,
                timerProgressBar: true
            });
        <?php endif; ?>
    </script>

    <script>
        <?php if (isset($update) && $update): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data berhasil diubah.',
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