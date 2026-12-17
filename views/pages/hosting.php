<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <?php partial('head', ['siteConfig' => $siteConfig]); ?>
    <title>LabSI for Hosting - CORSIL</title>
</head>
<body>

    <main class="min-h-screen bg-warm-50 flex flex-col items-center justify-center px-6 text-center">
        <img
            src="<?= e(asset('images/logo.jpeg')) ?>"
            alt="Logo CORSIL"
            class="w-20 h-20 rounded object-contain mb-6"
        >

        <span class="text-sm font-semibold tracking-widest text-accent uppercase">
            Ekosistem CORSIL
        </span>

        <h1 class="font-display text-3xl md:text-5xl font-semibold text-primary mt-4">
            LabSI for Hosting
        </h1>

        <p class="text-gray-600 max-w-xl mt-5 leading-relaxed">
            Halaman ini sedang dalam tahap pengembangan.
            Informasi layanan hosting dan pengelolaan website laboratorium akan tersedia di sini.
        </p>

        <a href="/" class="mt-8 px-6 py-3 rounded bg-primary text-white hover:bg-primary-dark transition-colors">
            Kembali ke Beranda
        </a>
    </main>

</body>
</html>