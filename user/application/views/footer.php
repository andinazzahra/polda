<footer class="bg-[#E7E7E7] text-[#4B4B4B]">
  <div class="max-w-7xl mx-auto px-6 md:px-10 py-14 
              grid grid-cols-1 md:grid-cols-5 gap-8 md:gap-12 items-start">
    <div class="md:col-span-1 flex flex-col items-center text-center md:pl-6">
      <img src="<?php echo base_url('../assets/logo.png') ?>" alt="Polda DIY" class="w-[150px] md:w-[190px] mb-10">

      <p class="font-extrabold text-[25px] text-[#685036]">
        <span class="whitespace-nowrap">LAPOR KAMTIBMAS</span><br>
        POLDA DIY
      </p>

    </div>
    <div class="md:col-span-1 md:ml-8">
      <h4 class="text-[20px] font-extrabold mb-4 text-black">
        Tautan Cepat
      </h4>
      <ul class="space-y-3 text-[16px] mb-8">
        <li>
          <a href="<?php echo base_url('Welcome') ?>" class="hover:text-[#685036] font-semibold transition">
            Beranda
          </a>
        </li>
        <li>
          <a href="#langkah_aduan" class="hover:text-[#685036] font-semibold transition">
            Langkah Aduan
          </a>
        </li>
        <li>
          <a href="#layanan" class="hover:text-[#685036] font-semibold transition">
            Layanan
          </a>
        </li>
      </ul>
      <h4 class="text-[20px] font-extrabold mb-4 text-black">
        Layanan
      </h4>
      <ul class="space-y-3 text-[16px]">
        <li>
          <a href="#" class="hover:text-[#685036] font-semibold transition">
            Buat Aduan
          </a>
        </li>
        <li>
          <a href="#lacak_aduan" class="hover:text-[#685036] font-semibold transition">
            Cari dan Lacak Aduan
          </a>
        </li>
      </ul>
    </div>
    <div class="md:col-span-2">
      <h4 class="text-[20px] font-extrabold mb-4 text-black">
        Kontak Kami
      </h4>

      <ul class="space-y-4 text-[16px]">

        <li class="leading-relaxed font-semibold">
          Jalan Padjadjaran (Ringroad Utara) Condongcatur Depok Sleman
          Yogyakarta City, Indonesia Special Region of Yogyakarta
        </li>

        <li class="flex items-center text-[#000000] font-extrabold text-[16px] gap-3">
          <i class="bi bi-telephone-fill text-[#000000]"></i>
          (0274) 864144
        </li>

        <li class="flex items-center text-[#000000] font-extrabold text-[16px] gap-3">
          <i class="bi bi-envelope text-[#000000]"></i>
          bidhumascdiy@polri.go.id
        </li> 

      </ul>
    </div>
    <div class="md:col-span-1 md:-ml-6">
      <h4 class="text-[20px] font-extrabold text-black mb-4">
        Ikuti Kami
      </h4>

      <div class="flex gap-6 text-[22px]">
        <a href="#" class="hover:text-[#685036] transition">
          <i class="bi bi-facebook text-[#000000]"></i>
        </a>
        <a href="#" class="hover:text-[#685036] transition">
          <i class="bi bi-instagram text-[#000000]"></i>
        </a>
        <a href="#" class="hover:text-[#685036] transition">
          <i class="bi bi-twitter text-[#000000]"></i>
        </a>
        <a href="#" class="hover:text-[#685036] transition">
          <i class="bi bi-youtube text-[#000000]"></i>
        </a>
        <a href="#" class="hover:text-[#685036] transition">
          <i class="bi bi-tiktok text-[#000000]"></i>
        </a>
      </div>
    </div>


  </div>
</footer>





<!-- Chatbot -->
<div id="chatbot-root" class="z-50 fixed bottom-4 right-4 flex flex-col items-end z-90">

  <div id="chat-panel" aria-hidden="true" class="fixed bottom-4 right-4 sm:right-4 
           w-[92vw] sm:w-96 max-w-md
           h-[80vh] sm:h-[470px]
           bg-white rounded-3xl shadow-2xl
           flex flex-col overflow-hidden
           transition-all duration-300
           scale-95 opacity-0 pointer-events-none hidden
           z-50">

    <div class="flex items-center rounded-3xl gap-2 px-4 py-3 bg-[#685036] text-white">
      <div class="w-10 h-10  flex items-center justify-center">
        <i class="bi bi-person-circle text-3xl"></i>
      </div>

      <div class="flex-1 leading-tight">
        <div class="font-semibold">Cetar AI</div>
        <div class="text-xs opacity-90">
          Chatbot Elektronik Tanggap Aduan Resmi
        </div>
      </div>

      <button id="chat-close-btn" class="p-1 hover:bg-white/20 rounded-full">
        ✕
      </button>
    </div>
    <div id="chat-messages" class="flex-1 px-4 py-4 space-y-4 overflow-y-auto bg-[#F7F7F7]">
      <div class="max-w-[85%] bg-[#EDEDED] rounded-tl-2xl rounded-tr-2xl rounded-br-2xl px-4 py-3 text-sm">
        <p class="mb-2">Halo 👋</p>
        <p>
          Saya CETAR, asisten layanan<br>
          Lapor Kamtibmas Polda DIY.
        </p>
        <p class="mt-2">
          Saya siap membantu Anda secara cepat dan responsif.
        </p>
      </div>
      <div class="flex justify-end">
        <div class="max-w-[85%] bg-[#F6F2EE] rounded-tl-2xl rounded-tr-2xl rounded-bl-2xl px-4 py-3 text-sm">
          Saya ingin melacak aduan bagaimana caranya?
        </div>
      </div>

    </div>

    <div class="p-3 bg-[#F7F7F7]">
      <form id="chat-form" class="flex items-center gap-2
         bg-[##F6F2EE]
         rounded-full
         px-3 py-2
         shadow-sm
         ring-1 ring-black/5">

        <input id="chat-input" type="text" placeholder="Tulis Pesan Anda Disini"
          class="flex-1 bg-transparent outline-none text-sm px-2 placeholder:text-gray-400" />

        <button type="submit" class="w-9 h-9 flex items-center justify-center
           text-[#685036]
           hover:opacity-80 transition">
          <i class="bi bi-send-fill text-xl"></i>
        </button>
      </form>

    </div>
  </div>

  <button id="chat-toggle"
    class="mt-2 w-12 h-12 rounded-full shadow-xl bg-white flex items-center justify-center hover:scale-105 transition">
    <i class="bi bi-chat-dots-fill text-2xl text-[#685036] -scale-x-100"></i>
  </button>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  (function () {
    const panel = document.getElementById('chat-panel');
    const toggle = document.getElementById('chat-toggle');
    const closeBtn = document.getElementById('chat-close-btn');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const messages = document.getElementById('chat-messages');

    function openChat() {
      panel.classList.remove(
        'hidden',
        'scale-95',
        'opacity-0',
        'pointer-events-none'
      );
      panel.classList.add('scale-100', 'opacity-100');
      panel.setAttribute('aria-hidden', 'false');
      setTimeout(() => input.focus(), 150);
    }

    function closeChat() {
      panel.classList.add('scale-95', 'opacity-0', 'pointer-events-none');
      panel.classList.remove('scale-100', 'opacity-100');
      panel.setAttribute('aria-hidden', 'true');
      setTimeout(() => panel.classList.add('hidden'), 300);
    }

    toggle.addEventListener('click', openChat);
    closeBtn.addEventListener('click', closeChat);

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const text = input.value.trim();
      if (!text) return;

      appendUserMessage(text);
      input.value = '';

      setTimeout(() => {
        appendBotMessage('Baik, saya bantu cekkan ya…');
      }, 700);
    });

    function appendUserMessage(text) {
      const el = document.createElement('div');
      el.className = 'flex justify-end';
      el.innerHTML = `
      <div class="max-w-[75%] bg-[#F6F2EE] text-black rounded-2xl px-4 py-2 text-sm">
        ${escapeHtml(text)}
      </div>`;
      messages.appendChild(el);
      scrollBottom();
    }

    function appendBotMessage(text) {
      const el = document.createElement('div');
      el.className = 'max-w-[85%] bg-[#EDEDED] rounded-2xl px-4 py-2 text-sm';
      el.textContent = text;
      messages.appendChild(el);
      scrollBottom();
    }

    function scrollBottom() {
      messages.scrollTop = messages.scrollHeight;
    }

    function escapeHtml(str) {
      return str.replace(/[&<>"']/g, m =>
        ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m])
      );
    }
  })();
</script>

</body>

</html>