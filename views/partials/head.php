<?php
declare(strict_types=1);
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($siteConfig['brand']) ?> - <?= e($siteConfig['brandFull']) ?></title>
<meta name="description" content="<?= e($siteConfig['tagline'] . ' - ' . $siteConfig['prodi']) ?>">
<link rel="icon" type="image/png" href="<?= e(asset('images/logo.jpeg')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('images/logo.jpeg')) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">

<script>
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: { DEFAULT:'#2d4a7a', light:'#3d6299', dark:'#1e3460' },
                accent: { DEFAULT:'#b08d57', light:'#c9a96e', dark:'#8f7344' },
                warm: { 50:'#f9f8f5', 100:'#f2f0eb', 200:'#e8e5de' },
            },
            fontFamily: {
                display: ['"Lora"', 'serif'],
                body: ['"Inter"', 'sans-serif'],
            },
        }
    }
};
</script>
