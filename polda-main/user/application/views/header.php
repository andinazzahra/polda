<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Lapor Polda DIY</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" type="image/png" href="<?php echo base_url('../assets/logo.png'); ?>">
  <link rel="apple-touch-icon" href="<?php echo base_url('../assets/logo.png'); ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">


  <!-- Geocoder plugin -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
  <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<?php
  // Deteksi jika halaman ini adalah homepage (berdasarkan URI segment)
  // Sesuaikan logika ini dengan routing CodeIgniter Anda
  $segment1 = $this->uri->segment(1);
  $is_home = ($segment1 == '' || strtolower($segment1) == 'welcome');
  ?>

  <style>
    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>

<body class="bg-white text-black">

  <header id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 <?= $is_home ? 'bg-transparent text-white' : 'bg-white text-black shadow-md' ?>">

    <div class="max-w-7xl mx-auto flex items-center justify-between px-4 py-4">

      <a href="<?php echo base_url('Welcome'); ?>" class="flex items-center gap-3 ml-0 md:ml-10">
        <img src="<?php echo base_url('../assets/logo.png') ?>" class="w-auto h-10 md:h-12" />
        <div class="leading-tight">
          <p class="text-base md:text-lg font-semibold">Kepolisian</p>
          <p class="text-xs md:text-sm font-semibold">Daerah Istimewa Yogyakarta</p>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
        <a href="<?php echo base_url('Welcome'); ?>" class="text-[15px] transition hover:text-[#685036]">
          Beranda
        </a>

        <a href="<?php echo base_url('Welcome'); ?>#langkah_aduan" class="text-[15px] transition hover:text-[#685036]">
          Langkah Aduan
        </a>

        <a href="<?php echo base_url('Welcome'); ?>#layanan" class="text-[15px] transition hover:text-[#685036]">
          Layanan
        </a>


        <a id="lacakAduan" href="<?php echo base_url('Welcome'); ?>#lacak_aduan"
          class="text-[15px] border <?= $is_home ? 'border-white' : 'border-[#685036]' ?> px-4 py-2 rounded hover:bg-[#685036] hover:text-white transition">
          Lacak Aduan
        </a>

        <a href="<?php echo base_url('User/masuk'); ?>"
          class="text-[15px] bg-[#685036] text-white px-4 py-2 rounded hover:opacity-90 transition mr-10">
          Buat Aduan
        </a>
      </nav>

      <!-- BUTTON MOBILE -->
      <button id="menuBtn" class="md:hidden">
        <svg id="openIcon" class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>

        <svg id="closeIcon" class="w-8 h-8 hidden" fill="none" stroke="currentColor" stroke-width="2"
          viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
  </header>

  <div id="overlay" class="fixed inset-0 bg-black/50 hidden z-40"></div>

  <div id="mobileNav"
    class="fixed top-24 right-0 w-64 bg-white shadow-xl transform translate-x-full transition duration-300 z-50 rounded-bl-2xl rounded-tl-2xl">

    <div class="flex flex-col p-6 gap-4 text-black">
      <a href="<?php echo base_url('Welcome'); ?>" class="hover:text-[#685036] transition duration-200">Beranda</a>
      <a href="<?php echo base_url('Welcome'); ?>#langkah_aduan" class="hover:text-[#685036] transition duration-200">Langkah Aduan</a>
      <a href="<?php echo base_url('Welcome'); ?>#layanan" class="hover:text-[#685036] transition duration-200">Layanan</a>

      <a href="<?php echo base_url('Welcome'); ?>#lacak_aduan" class="border border-[#685036] px-4 py-2 rounded text-center hover:bg-[#685036] hover:text-white transition duration-200">
        Lacak Aduan
      </a>

      <a href="<?php echo base_url('User/masuk'); ?>" class="bg-[#685036] text-white px-4 py-2 rounded text-center hover:opacity-90 transition duration-200">
        Buat Aduan
      </a>
    </div>
  </div>

  <script>
    const navbar = document.getElementById("navbar");
    const menuBtn = document.getElementById("menuBtn");
    const mobileNav = document.getElementById("mobileNav");
    const overlay = document.getElementById("overlay");
    const openIcon = document.getElementById("openIcon");
    const closeIcon = document.getElementById("closeIcon");
    const lacakAduan = document.getElementById("lacakAduan");

    const isHome = <?= $is_home ? 'true' : 'false' ?>;

    window.addEventListener("scroll", () => {
      // Hanya jalankan efek transparan/solid jika di halaman Home
      if (!isHome) return;

      if (window.scrollY > 80) {
        navbar.classList.add("bg-white", "shadow-md", "text-black");
        navbar.classList.remove("bg-transparent", "text-white");
        lacakAduan.classList.remove("border-white");
        lacakAduan.classList.add("border-[#685036]");
      } else {

        navbar.classList.remove("bg-white", "shadow-md", "text-black");
        navbar.classList.add("bg-transparent", "text-white");
        lacakAduan.classList.remove("border-[#685036]");
        lacakAduan.classList.add("border-white");
      }
    });

    menuBtn.addEventListener("click", () => {
      mobileNav.classList.toggle("translate-x-full");
      overlay.classList.toggle("hidden");
      openIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
    });

    overlay.addEventListener("click", () => {
      mobileNav.classList.add("translate-x-full");
      overlay.classList.add("hidden");
      openIcon.classList.remove("hidden");
      closeIcon.classList.add("hidden");
    });
  </script>