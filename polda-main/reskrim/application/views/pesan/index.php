<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/menu'); ?>

<main class="ml-64 mt-16 p-8 min-h-[calc(100vh-4rem)] relative bg-[#eae6df] overflow-hidden">

    <!-- QR LOGIN SCREEN -->
    <div id="qrLoginScreen"
        class="absolute inset-0 z-10 flex flex-col items-center pt-[10vh] pb-10 overflow-y-auto bg-[#eae6df] transition-opacity duration-300 opacity-100">
        <div class="absolute top-0 left-0 w-full h-[222px] bg-[#685036]"></div>
        <div
            class="relative z-20 bg-white rounded flex shadow-[0_17px_50px_0_rgba(11,20,26,.19),0_12px_15px_0_rgba(11,20,26,.24)] w-[1000px] max-w-[95%] min-h-[420px] p-16 gap-12 mt-4">
            <div class="flex-1 pr-8">
                <h2 class="text-[28px] text-[#41525d] font-light mb-10">Gunakan Pesan pada komputer Anda</h2>
                <ol class="list-decimal ml-5 text-[#3b4a54] space-y-5 text-[18px] leading-7 mb-10">
                    <li>Buka aplikasi pesan di telepon Anda</li>
                    <li>Ketuk <strong>Menu</strong> <i class="bi bi-three-dots-vertical"></i> atau
                        <strong>Pengaturan</strong> <i class="bi bi-gear"></i> dan pilih <strong>Tautkan
                            Perangkat</strong>
                    </li>
                    <li>Ketuk <strong>Tautkan Perangkat</strong></li>
                    <li>Arahkan telepon Anda ke layar ini untuk memindai kode QR</li>
                </ol>
            </div>
            <div class="flex flex-col items-center justify-center relative pl-8">
                <div class="cursor-pointer group relative p-1" onclick="simulateLogin()">
                    <div class="p-2 border border-gray-100 rounded-lg">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=264x264&data=SimulasiLoginPesan_Polda_Baru"
                            alt="QR Code"
                            class="w-[264px] h-[264px] group-hover:opacity-30 transition-opacity duration-300">
                    </div>
                    <div
                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-300">
                        <span
                            class="bg-[#685036] shadow-xl text-white px-5 py-2.5 rounded-full text-sm font-semibold tracking-wide flex items-center">
                            Simulasi Login <i class="bi bi-box-arrow-in-right ml-2 text-lg"></i>
                        </span>
                    </div>
                </div>
                <div class="mt-8 flex flex-col items-center gap-4">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="keepLoggedIn" class="w-4 h-4 accent-[#008069] rounded cursor-pointer"
                            checked>
                        <label for="keepLoggedIn" class="text-[#3b4a54] font-medium cursor-pointer text-[15px]">Tetap
                            masuk</label>
                    </div>
                    <button onclick="toggleLoginMethod('phone')"
                        class="text-[#008069] hover:bg-gray-50 border border-gray-200 px-6 py-2.5 rounded-full font-medium text-[15px] transition-colors shadow-sm">
                        Tautkan dengan nomor telepon
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- PHONE LOGIN SCREEN -->
    <div id="phoneLoginScreen"
        class="absolute inset-0 z-10 hidden flex-col items-center pt-[10vh] pb-10 overflow-y-auto bg-[#eae6df] transition-opacity duration-300 opacity-100">
        <div class="absolute top-0 left-0 w-full h-[222px] bg-[#685036]"></div>
        <div
            class="relative z-20 bg-white rounded flex flex-col items-center justify-center ml-16 shadow-[0_17px_50px_0_rgba(11,20,26,.19),0_12px_15px_0_rgba(11,20,26,.24)] w-[900px] max-w-[95%] min-h-[420px] p-16 mt-4">
            <h2 class="text-[28px] text-[#41525d] font-light mb-6 text-center">Masukkan nomor telepon Anda</h2>
            <p class="text-[#3b4a54] mb-12 text-center text-[18px] w-3/4 mx-auto leading-relaxed">Pilih negara dan
                masukkan nomor telepon Anda untuk menautkan perangkat. <span
                    class="text-sm border ml-1 px-1 py-0.5 rounded border-gray-300 text-gray-500">Simulasi</span></p>

            <div class="w-full max-w-[400px] mx-auto mb-10">
                <div
                    class="border border-gray-300 rounded-t-lg p-4 flex justify-between items-center cursor-pointer hover:bg-gray-50 transition-colors">
                    <span class="text-[#3b4a54] font-medium text-[16px]">Indonesia</span>
                    <i class="bi bi-chevron-down text-gray-500"></i>
                </div>
                <div
                    class="border border-t-0 border-gray-300 rounded-b-lg p-4 flex items-center gap-4 focus-within:ring-2 focus-within:ring-[#008069] focus-within:border-transparent transition-all">
                    <span class="text-[#3b4a54] border-r border-gray-300 pr-4 font-medium pl-1 text-[16px]">+62</span>
                    <input type="text" placeholder="Nomor telepon"
                        class="w-full focus:outline-none bg-transparent text-[18px] font-medium tracking-wide text-[#3b4a54]">
                </div>

                <button onclick="showCodeScreen()"
                    class="w-full mt-10 bg-[#008069] text-white py-3.5 rounded-full font-bold tracking-wide hover:bg-[#015e4d] transition-colors shadow text-[16px]">
                    Lanjut
                </button>
            </div>

            <div class="text-center">
                <button onclick="toggleLoginMethod('qr')"
                    class="text-[#008069] hover:underline font-medium text-[15px] tracking-wide">
                    Kembali untuk menautkan dengan kode QR
                </button>
            </div>
        </div>
    </div>

    <!-- PHONE CODE VERIFICATION SCREEN -->
    <div id="phoneCodeScreen"
        class="absolute inset-0 z-10 hidden flex-col items-center pt-[10vh] pb-10 overflow-y-auto bg-[#eae6df] transition-opacity duration-300 opacity-100">
        <div class="absolute top-0 left-0 w-full h-[222px] bg-[#685036]"></div>
        <div
            class="relative z-20 bg-white rounded flex flex-col items-center justify-center ml-16 shadow-[0_17px_50px_0_rgba(11,20,26,.19),0_12px_15px_0_rgba(11,20,26,.24)] w-[900px] max-w-[95%] min-h-[420px] p-16 mt-4">
            <h2 class="text-[28px] text-[#41525d] font-light mb-6 text-center">Masukkan kode ini ke telepon Anda</h2>
            <p class="text-[#3b4a54] mb-12 text-center text-[18px] mx-auto leading-relaxed">Masukkan kode di bawah ini
                pada telepon Anda untuk menautkan perangkat.</p>

            <div class="flex justify-center mb-10 w-full">
                <div class="flex gap-4 cursor-pointer p-8 rounded-2xl border-2 border-dashed border-[#008069] hover:bg-[#f0f2f5] transition-all group relative items-center justify-center w-3/4 max-w-sm"
                    onclick="simulateLogin()">
                    <div class="text-4xl sm:text-5xl font-semibold tracking-[0.2em] text-[#111b21]">A8C</div>
                    <div class="text-4xl sm:text-5xl font-semibold text-gray-300 px-1">-</div>
                    <div class="text-4xl sm:text-5xl font-semibold tracking-[0.2em] text-[#111b21]">B4V</div>

                    <div
                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 pointer-events-none bg-white/90 rounded-2xl transition-opacity duration-300">
                        <span
                            class="bg-[#008069] shadow-md text-white px-6 py-3 rounded-full text-base font-bold tracking-wide">
                            Klik Konfirmasi <i class="bi bi-check-circle-fill ml-2 text-lg"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="text-center mt-6">
                <button onclick="toggleLoginMethod('qr')"
                    class="text-[#008069] hover:underline font-medium text-[15px] tracking-wide">
                    Kembali untuk menautkan dengan kode QR
                </button>
            </div>
        </div>
    </div>

    <!-- MAIN APP WRAPPER -->
    <div id="mainAppWrapper" class="hidden opacity-0 transition-opacity duration-500 flex-col h-full relative z-0 mt-4">
        <h1 class="text-3xl font-semibold text-gray-800 mb-6 drop-shadow-sm ml-2">Pesan</h1>
        <div
            class="bg-white rounded-2xl shadow-[0_5px_40px_-10px_rgba(0,0,0,0.1)] overflow-hidden flex h-[calc(100vh-200px)] border border-gray-200">
            <div class="w-1/3 border-r border-gray-200 bg-[#FFFFFF] p-5 flex flex-col">
                <div class="relative mb-4">
                    <input type="text" placeholder="Cari..."
                        class="w-full bg-gray-100 rounded-full px-4 py-2 pr-10 text-sm focus:outline-none">
                    <i class="bi bi-search absolute right-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                </div>
                <div class="flex-1 min-h-0 space-y-4 overflow-y-auto pr-2">

                    <?php for ($i = 0; $i < 15; $i++): ?>
                        <div class="flex items-center justify-between cursor-pointer hover:bg-gray-100 p-2 rounded-lg">

                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-[#685036] flex items-center justify-center text-white">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div>
                                    <p class="font-semibold text-[#685036]">
                                        <?= $i == 0 ? 'Aji Rahman' : 'Fulan'; ?>
                                    </p>
                                    <p class="text-sm text-gray-500">Hallo Pak..</p>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="text-xs text-gray-500">08:00</p>
                                <span class="bg-green-500 text-white text-xs px-2 py-0.5 rounded-full">1</span>
                            </div>

                        </div>
                    <?php endfor; ?>

                </div>
            </div>
            <div class="w-2/3 flex flex-col">
                <div class="bg-[#685036] text-white px-6 py-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white text-[#685036] flex items-center justify-center">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>
                        <p class="font-semibold">Aji Rahman</p>
                        <p class="text-xs opacity-80">LAP202510273555</p>
                    </div>
                </div>
                <div class="flex-1 min-h-0 p-6 space-y-4 overflow-y-auto bg-[#FFFFFF]" id="chatContainer">
                    <div class="max-w-xs bg-[#F6F2EE] rounded-2xl p-4 text-sm ml-auto shadow">
                        <p>
                            Selamat pagi, Bapak/Ibu.<br><br>
                            Kami dari Direktorat Reserse Kriminal Khusus. Setelah kami membaca dan mempelajari detail
                            aduan
                            yang telah disampaikan, kami ingin melakukan konfirmasi lebih lanjut.<br><br>
                            Apakah peristiwa yang dilaporkan tersebut sudah pernah dilaporkan sebelumnya kepada pihak
                            berwajib?
                        </p>
                        <p class="text-right text-xs text-gray-500 mt-2">08:00</p>
                    </div>
                    <!-- Other messages... -->
                    <div class="max-w-md bg-[#F1F1F1] rounded-2xl p-4 text-sm">
                        <p>Belum Pak, peristiwa ini belum pernah saya laporkan sebelumnya.
                        </p>
                        <p class="text-right text-xs text-gray-500 mt-2">08:05</p>
                    </div>
                </div>
                <div class="p-4 bg-white border-t">
                    <div class="relative">
                        <input type="text" id="chatInput" placeholder="Tulis Pesan Anda Disini"
                            class="w-full bg-gray-100 rounded-full px-5 py-3 pr-14 text-sm focus:outline-none">

                        <div class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-3 text-[#685036]">
                            <i class="bi bi-paperclip cursor-pointer"></i>
                            <i class="bi bi-send-fill cursor-pointer" onclick="sendMessage()"></i>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div> <!-- END MAIN APP WRAPPER -->
</main>

<script>
    // Login Simulation Logic
    const qrLoginScreen = document.getElementById('qrLoginScreen');
    const phoneLoginScreen = document.getElementById('phoneLoginScreen');
    const phoneCodeScreen = document.getElementById('phoneCodeScreen');
    const mainAppWrapper = document.getElementById('mainAppWrapper');

    function toggleLoginMethod(method) {
        if (method === 'phone') {
            qrLoginScreen.classList.add('hidden');
            phoneLoginScreen.classList.remove('hidden');
        } else if (method === 'qr') {
            phoneLoginScreen.classList.add('hidden');
            phoneCodeScreen.classList.add('hidden');
            qrLoginScreen.classList.remove('hidden');
        }
    }

    function showCodeScreen() {
        phoneLoginScreen.classList.add('hidden');
        phoneCodeScreen.classList.remove('hidden');
    }

    function simulateLogin() {
        // Fade out effects
        qrLoginScreen.classList.replace('opacity-100', 'opacity-0');
        phoneLoginScreen.classList.replace('opacity-100', 'opacity-0');
        phoneCodeScreen.classList.replace('opacity-100', 'opacity-0');

        setTimeout(() => {
            qrLoginScreen.classList.add('hidden');
            phoneLoginScreen.classList.add('hidden');
            phoneCodeScreen.classList.add('hidden');

            // Remove overflow hidden from main to allow normal scrolling if needed
            const mainEl = document.querySelector('main');
            mainEl.classList.remove('overflow-hidden', 'bg-[#eae6df]');
            mainEl.classList.add('bg-[#f0f2f5]');

            // Show main app
            mainAppWrapper.classList.remove('hidden');
            // Little delay to apply display:flex before opacity transition
            setTimeout(() => {
                mainAppWrapper.classList.remove('opacity-0');
                if (typeof scrollToBottom === 'function') {
                    scrollToBottom();
                }
            }, 50);
        }, 300);
    }

    // Chat Logic
    const chatContainer = document.getElementById('chatContainer');
    const chatInput = document.getElementById('chatInput');

    function scrollToBottom() {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function sendMessage() {
        const message = chatInput.value.trim();
        if (message === "") return;

        const time = new Date().toLocaleTimeString('en-US', {
            hour12: false,
            hour: '2-digit',
            minute: '2-digit'
        });

        const messageDiv = document.createElement('div');
        messageDiv.className = "max-w-xs bg-[#F6F2EE] rounded-2xl p-4 text-sm ml-auto shadow animate-fade-in";
        messageDiv.innerHTML = `
            <p>${message}</p>
            <p class="text-right text-xs text-gray-500 mt-2">${time}</p>
        `;

        chatContainer.appendChild(messageDiv);
        chatInput.value = "";
        scrollToBottom();
    }

    chatInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // Initial scroll
    window.onload = scrollToBottom;
</script>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.3s ease-out forwards;
    }
</style>