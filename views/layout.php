<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php partial('head', ['siteConfig' => $siteConfig]); ?>
    <noscript>
        <style>img { opacity: 1 !important; }</style>
    </noscript>
</head>
<body>
    <?php partial('navigation', ['siteConfig' => $siteConfig, 'navLinks' => $navLinks]); ?>
    <?php partial('hero', ['siteConfig' => $siteConfig, 'metrics' => $metrics]); ?>

    <div class="sdiv"></div>
    <?php partial('marquee', ['marqueeWords' => $marqueeWords]); ?>
    <div class="sdiv"></div>

    <?php partial('about', ['metrics' => $metrics]); ?>
    <div class="sdiv"></div>

    <?php partial('weblist', ['webList' => $webList]); ?>
    <div class="sdiv"></div>

    <?php partial('team', ['teamStructure' => $teamStructure]); ?>
    <div class="sdiv"></div>

    <?php partial('facilities', ['facilities' => $facilities]); ?>
    <div class="sdiv"></div>

    <?php partial('faq', ['faqs' => $faqs]); ?>
    <div class="sdiv"></div>

    <?php partial('footer', ['siteConfig' => $siteConfig, 'navLinks' => $navLinks]); ?>

    <script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>
