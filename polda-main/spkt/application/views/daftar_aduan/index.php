<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/menu'); ?>

<main class="ml-64 mt-16 p-8 min-h-screen">
    <h1 class="text-2xl font-semibold text-gray-800 mb-4">
        Daftar Aduan
    </h1>
    <div class="flex flex-col md:flex-row justify-end items-stretch md:items-center gap-3 mb-6">
        <!-- Status Filter -->
        <div class="relative w-full md:w-48">
            <button onclick="toggleDropdown('statusDropdown','statusArrow')" class="w-full md:w-48 bg-[#685036] text-white px-4 py-2 rounded-lg border border-[#685036] 
               flex items-center justify-between hover:opacity-90 transition">
                <span id="statusText" class="truncate">Status</span>
                <i id="statusArrow" class="bi bi-chevron-down text-white transition-transform duration-200"></i>
            </button>
            <ul id="statusDropdown"
                class="hidden absolute mt-1 w-full bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                <li onclick="selectOption('statusText','Dibaca SPKT','statusDropdown','statusArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Dibaca SPKT</li>
                <li onclick="selectOption('statusText','Diproses SPKT','statusDropdown','statusArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Diproses SPKT</li>
                <li onclick="selectOption('statusText','Disetujui SPKT','statusDropdown','statusArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Disetujui SPKT</li>
                <li onclick="selectOption('statusText','Dikirim ke RESKRIM','statusDropdown','statusArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Dikirim ke RESKRIM</li>
                <li onclick="selectOption('statusText','Dibaca RESKRIM','statusDropdown','statusArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Dibaca RESKRIM</li>
                <li onclick="selectOption('statusText','Diproses RESKRIM','statusDropdown','statusArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Diproses RESKRIM</li>
                <li onclick="selectOption('statusText','Selesai','statusDropdown','statusArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Selesai</li>
            </ul>
        </div>

        <!-- Kategori Filter -->
        <div class="relative w-full md:w-48">
            <button onclick="toggleDropdown('kategoriDropdown','kategoriArrow')" class="w-full md:w-48 bg-[#685036] text-white px-4 py-2 rounded-lg border border-[#685036] 
               flex items-center justify-between hover:opacity-90 transition">
                <span id="kategoriText" class="truncate">Kategori</span>
                <i id="kategoriArrow" class="bi bi-chevron-down text-white transition-transform duration-200"></i>
            </button>
            <ul id="kategoriDropdown"
                class="hidden absolute mt-1 w-full bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                <li onclick="selectOption('kategoriText','Penipuan','kategoriDropdown','kategoriArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Penipuan</li>
                <li onclick="selectOption('kategoriText','Pencurian','kategoriDropdown','kategoriArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Pencurian</li>
                <li onclick="selectOption('kategoriText','Penganiayaan','kategoriDropdown','kategoriArrow')"
                    class="px-4 py-2 cursor-pointer hover:bg-[#685036] hover:text-white">Penganiayaan</li>
            </ul>
        </div>

        <!-- Search Bar -->
        <div class="relative w-full md:w-56">
            <input type="text" id="searchInput" placeholder="Cari..."
                class="pl-4 pr-10 py-2 rounded-full bg-[#FCFCFC] border border-gray-200 outline-none w-full md:w-56 focus:ring-2 focus:ring-[#685036]">
            <i class="bi bi-search absolute right-3 top-1/2 -translate-y-1/2 text-gray-600"></i>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-gray-700">
                        <th class="py-3">No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">1</td>
                        <td>Aulia</td>
                        <td>Penipuan</td>
                        <td>Penipuan Transaksi Online</td>
                        <td class="text-blue-600 cursor-pointer hover:underline">Dibaca SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">2</td>
                        <td>Rachma</td>
                        <td>Penganiayaan</td>
                        <td>Dugaan Penganiayaan oleh Oknum</td>
                        <td class="text-orange-600 cursor-pointer hover:underline">Diproses SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">3</td>
                        <td>Azzahra</td>
                        <td>Pencurian</td>
                        <td>Kehilangan Sepeda Motor</td>
                        <td class="text-orange-600 cursor-pointer hover:underline">Diproses SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">4</td>
                        <td>Dhonan</td>
                        <td>Penipuan</td>
                        <td>Penipuan Investasi Online</td>
                        <td class="text-purple-600 cursor-pointer hover:underline">Dikirim ke RESKRIM</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">5</td>
                        <td>Ghazi</td>
                        <td>Pencurian</td>
                        <td>Pencurian Handphone di Tempat Umum</td>
                        <td class="text-purple-600 cursor-pointer hover:underline">Dikirim ke RESKRIM</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">6</td>
                        <td>Budi</td>
                        <td>Pencurian</td>
                        <td>Pencurian Helm di Parkiran</td>
                        <td class="text-blue-600 cursor-pointer hover:underline">Dibaca SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">7</td>
                        <td>Santi</td>
                        <td>Penipuan</td>
                        <td>Penipuan Undian Berhadiah</td>
                        <td class="text-orange-600 cursor-pointer hover:underline">Diproses SPKT</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">8</td>
                        <td>Iwan</td>
                        <td>Penganiayaan</td>
                        <td>Keributan di Jalan Raya</td>
                        <td class="text-green-600 cursor-pointer hover:underline">Selesai</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b item-row hover:bg-gray-50 transition">
                        <td class="py-3">9</td>
                        <td>Maya</td>
                        <td>Pencurian</td>
                        <td>Pencurian Laptop di Cafe</td>
                        <td class="text-purple-600 cursor-pointer hover:underline">Dikirim ke RESKRIM</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="item-row hover:bg-gray-50 transition">
                        <td class="py-3">10</td>
                        <td>Rudi</td>
                        <td>Penipuan</td>
                        <td>Phishing Rekening Bank</td>
                        <td class="text-green-600 cursor-pointer hover:underline">Selesai</td>
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('daftar_aduan/edit/'); ?>"
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 transition">
                                    <i class="bi bi-pencil-square text-green-600 text-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="flex flex-col md:flex-row justify-end items-center gap-3 mt-6" id="paginationControls">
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

    <script>
        function toggleDropdown(id, arrowId) {
            document.getElementById(id).classList.toggle("hidden");
            document.getElementById(arrowId).classList.toggle("rotate-180");
        }

        function selectOption(textId, value, dropdownId, arrowId) {
            document.getElementById(textId).innerText = value;
            document.getElementById(dropdownId).classList.add("hidden");
            document.getElementById(arrowId).classList.remove("rotate-180");
            filterTable();
        }

        const rowsPerPage = 5;
        let currentPage = 1;
        let filteredRows = [];

        function filterTable() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const statusLabel = document.getElementById('statusText').innerText.toLowerCase();
            const kategoriLabel = document.getElementById('kategoriText').innerText.toLowerCase();

            const allRows = document.querySelectorAll('.item-row');
            filteredRows = [];

            allRows.forEach(row => {
                const text = row.innerText.toLowerCase();
                const kategori = row.cells[2].innerText.toLowerCase();
                const status = row.cells[4].innerText.toLowerCase();

                const matchesSearch = text.includes(searchInput);
                const matchesStatus = statusLabel === "status" || status.includes(statusLabel);
                const matchesKategori = kategoriLabel === "kategori" || kategori === kategoriLabel;

                if (matchesSearch && matchesStatus && matchesKategori) {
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
            const urlParams = new URLSearchParams(window.location.search);
            const statusParam = urlParams.get('status');
            const kategoriParam = urlParams.get('kategori');

            if (statusParam) {
                document.getElementById('statusText').innerText = statusParam;
            }
            if (kategoriParam) {
                document.getElementById('kategoriText').innerText = kategoriParam;
            }

            filterTable();
        };
    </script>
</main>
</body>

</html>