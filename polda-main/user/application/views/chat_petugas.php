<div class="min-h-screen bg-[#D9D9D9] flex justify-center items-center p-4 ">
  <div class="w-full max-w-3xl h-[85vh] mt-24 mb-8 bg-white rounded-2xl shadow-lg flex flex-col overflow-hidden">
    <div class="flex items-center gap-3 px-5 py-4 bg-[#685036] text-white">
      <div class="w-10 h-10 flex items-center justify-center">
        <i class="bi bi-person-circle text-3xl"></i>
      </div>

      <div class="flex-1 leading-tight">
        <p class="font-semibold text-lg">Petugas</p>
        <p class="text-xs opacity-90">Direktorat Reserse Kriminal</p>
      </div>

      <a href="<?php echo base_url('Simulasi/detail_aduan'); ?>"
        class="bg-white text-[#685036] px-4 py-1.5 rounded-lg text-sm font-semibold">
        Kembali
      </a>
    </div>

    <div id="chatContainer" class="flex-1 px-5 py-4 space-y-4 overflow-y-auto bg-white">
      <div class="max-w-[80%] bg-[#E0E0E0] rounded-2xl rounded-tl-none px-4 py-3 text-sm">
        <p>
          Selamat pagi, Bapak/Ibu.<br><br>
          Kami dari Direktorat Reserse Kriminal Khusus.
          Setelah kami membaca dan mempelajari detail aduan
          yang telah disampaikan, kami ingin melakukan konfirmasi lebih lanjut.
          <br><br>
          Apakah peristiwa tersebut pernah dilaporkan sebelumnya?
        </p>
        <span class="block text-right text-xs text-gray-500 mt-1">07:45</span>
      </div>

      <div class="flex justify-end">
        <div class="max-w-[80%] bg-[#F6F2EE] rounded-2xl rounded-tr-none px-4 py-3 text-sm">
          Belum Pak, peristiwa ini belum pernah saya laporkan sebelumnya.
          <span class="block text-right text-xs text-gray-500 mt-1">07:46</span>
        </div>
      </div>
      <div class="max-w-[80%] bg-[#E0E0E0] rounded-2xl rounded-tl-none px-4 py-3 text-sm">
        Selanjutnya, dapat kami ketahui apa hubungan Bapak/Ibu
        selaku pelapor dengan peristiwa yang terjadi?
        <span class="block text-right text-xs text-gray-500 mt-1">08:00</span>
      </div>

    </div>

    <div class="p-4 bg-white border-t">
      <form onsubmit="event.preventDefault(); sendMessage();" class="flex items-center gap-3 bg-[#F7F7F7] rounded-full px-4 py-2 shadow-sm ring-1 ring-black/5">
        <input type="text" id="chatInput" placeholder="Tulis pesan Anda di sini"
          class="flex-1 bg-transparent outline-none text-sm px-2 placeholder:text-gray-400" />
        <input type="file" id="fileInput" class="hidden" />
        <label for="fileInput"
          class="w-9 h-9 flex items-center justify-center text-[#685036] cursor-pointer hover:opacity-80 transition">
          <i class="bi bi-link-45deg text-xl"></i>
        </label>
        <button type="submit"
          class="w-9 h-9 flex items-center justify-center text-[#685036] hover:opacity-80 transition">
          <i class="bi bi-send-fill text-xl"></i>
        </button>

      </form>
    </div>


  </div>
</div>

<style>
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .message-fade-in {
    animation: fadeIn 0.3s ease-out forwards;
  }
</style>

<script>
  const chatContainer = document.getElementById('chatContainer');
  const chatInput = document.getElementById('chatInput');

  function scrollToBottom() {
    chatContainer.scrollTop = chatContainer.scrollHeight;
  }

  // Initial scroll to bottom
  window.onload = scrollToBottom;

  function sendMessage() {
    const message = chatInput.value.trim();
    if (message === "") return;

    const time = new Date().toLocaleTimeString('en-US', {
      hour12: false,
      hour: '2-digit',
      minute: '2-digit'
    });

    const messageHtml = `
      <div class="flex justify-end message-fade-in">
        <div class="max-w-[80%] bg-[#F6F2EE] rounded-2xl rounded-tr-none px-4 py-3 text-sm shadow-sm">
          ${escapeHtml(message)}
          <span class="block text-right text-xs text-gray-500 mt-1">${time}</span>
        </div>
      </div>
    `;

    chatContainer.insertAdjacentHTML('beforeend', messageHtml);
    chatInput.value = "";
    scrollToBottom();
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }
</script>