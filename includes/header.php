<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bakri Al Bukhari | Portfolio</title>

    <!-- Memanggil Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Memanggil ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Memanggil jenis huruf -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Memanggil file CSS utama -->
    <link rel="stylesheet" href="style.css">

    <!-- Memanggil pustaka untuk mengirim pesan -->
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

    <!-- Mengatur kunci EmailJS -->
    <script>
        (function() {
            emailjs.init({
                publicKey: "Jfnz8QOeHvxs2HFeP",
            });
        })();
    </script>
</head>

<body class="theme-dark">

    <!-- Menampilkan kursor khusus -->
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <!-- Menampilkan latar belakang animasi -->
    <div class="bg-animated">
        <canvas id="particles"></canvas>

        <!-- Efek lingkaran pada latar belakang -->
        <span class="blob b1"></span>
        <span class="blob b2"></span>
        <span class="blob b3"></span>
    </div>