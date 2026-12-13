<?php
declare(strict_types=1);
?>
<nav class="nav-glass fixed top-0 left-0 right-0 z-[1000]" id="mainNav">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 h-16 lg:h-16 flex items-center justify-between">
        <a href="#" class="flex items-center gap-3 group" aria-label="CORSIL Home">
            <img src="<?= e(asset('images/logo.jpeg')) ?>" alt="<?= e($siteConfig['brand']) ?> logo" class="w-10 h-10 rounded object-contain transition-transform duration-200 group-hover:scale-105">
            <span class="font-display font-semibold text-lg tracking-tight hidden sm:block text-[var(--fg)]"><?= e($siteConfig['brand']) ?></span>
        </a>

        <div class="hidden lg:flex items-center gap-7">
            <?php foreach ($navLinks as $link): ?>
            <a href="<?= e($link['href']) ?>" class="text-sm font-medium text-[var(--muted)] hover:text-[var(--fg)] transition-colors duration-200 relative group">
                <?= e($link['label']) ?>
                <span class="absolute -bottom-1 left-0 w-0 h-[1.5px] bg-primary group-hover:w-full transition-all duration-200"></span>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="flex items-center gap-4">
            <a href="#weblist" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded bg-accent text-white font-display font-medium text-sm hover:bg-accent-dark transition-colors duration-200">
                Jelajahi <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
            <button id="menuBtn" class="lg:hidden w-10 h-10 flex flex-col items-center justify-center gap-1.5" aria-label="Menu">
                <span class="block w-5 h-[2px] bg-[var(--fg)] transition-all duration-300" id="m1"></span>
                <span class="block w-5 h-[2px] bg-[var(--fg)] transition-all duration-300" id="m2"></span>
                <span class="block w-3 h-[2px] bg-[var(--fg)] transition-all duration-300 ml-auto" id="m3"></span>
            </button>
        </div>
    </div>
</nav>

<div class="mm fixed inset-0 z-[999] bg-warm-50/95 backdrop-blur-sm flex flex-col justify-center items-center gap-6" id="mobileMenu">
    <?php foreach ($navLinks as $link): ?>
    <a href="<?= e($link['href']) ?>" class="mm-link text-2xl font-display font-semibold text-[var(--fg)] hover:text-primary transition-colors"><?= e($link['label']) ?></a>
    <?php endforeach; ?>
    <a href="#weblist" class="mt-4 px-7 py-3 rounded bg-accent text-white font-display font-medium">Jelajahi</a>
</div>
