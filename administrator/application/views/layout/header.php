<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | Kepolisian DIY</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('../assets/logo/logo.png');?>">
    <link rel="apple-touch-icon" href="<?php echo base_url('../assets/logo/logo.png');?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-[#D9D9D9]">
    <header class="fixed top-0 left-64 right-0 h-20 bg-[#E7E7E7] shadow flex items-center justify-end px-8 z-40">



        <div class="flex items-center gap-4 bg-gray-200 px-6 py-2 rounded-xl">
            <div class="text-right">
                <div class="text-xl font-semibold leading-none">
                    Andin
                </div>
                <div class="text-sm">
                    andinazzahra@gmail.com
                </div>
            </div>

            <a href="<?= site_url('auth/akun'); ?>"
                class="w-12 h-12 flex items-center justify-center rounded-full bg-[#685036] text-white text-2xl hover:opacity-90 transition">
                <i class="bi bi-person-fill"></i>
            </a>
        </div>

    </header>