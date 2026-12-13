<?php
declare(strict_types=1);
?>
<footer class="pt-16 pb-8 relative">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12 rv">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <img src="<?= e(asset('images/logo.jpeg')) ?>" alt="<?= e($siteConfig['brand']) ?> logo" class="w-14 h-14 rounded object-contain">
                    <div>
                        <div class="font-display font-bold text-lg"><?= e($siteConfig['brand']) ?></div>
                        <div class="text-xs text-[var(--muted)]"><?= e($siteConfig['brandFull']) ?></div>
                    </div>
                </div>
                <p class="text-[var(--muted)] text-sm leading-relaxed max-w-md mb-5">
                    Pusat pengembangan, riset, dan inovasi sistem informasi di bawah Program Studi Sistem Informasi. Mengelola ekosistem digital terintegrasi untuk mendukung tri dharma perguruan tinggi.
                </p>
                <div class="flex items-center gap-2">
                    <a href="#" class="w-8 h-8 rounded bg-white border border-[var(--border)] flex items-center justify-center text-[var(--muted)] hover:text-accent hover:border-accent/30 transition-colors duration-200" aria-label="Instagram">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded bg-white border border-[var(--border)] flex items-center justify-center text-[var(--muted)] hover:text-primary hover:border-primary/30 transition-colors duration-200" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in text-sm"></i>
                    </a>
                    <a href="https://github.com/Lab-Prodi-Sistem-Informasi-UINAM" class="w-8 h-8 rounded bg-white border border-[var(--border)] flex items-center justify-center text-[var(--muted)] hover:text-[var(--fg)] hover:border-[var(--fg)]/30 transition-colors duration-200" aria-label="GitHub">
                        <i class="fa-brands fa-github text-sm"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded bg-white border border-[var(--border)] flex items-center justify-center text-[var(--muted)] hover:text-accent hover:border-accent/30 transition-colors duration-200" aria-label="Email">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="font-display font-semibold text-sm tracking-wider uppercase text-[var(--fg)] mb-4">Navigasi</h4>
                <ul class="space-y-2.5">
                    <?php foreach ($navLinks as $link): ?>
                    <li><a href="<?= e($link['href']) ?>" class="text-sm text-[var(--muted)] hover:text-primary transition-colors duration-200"><?= e($link['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h4 class="font-display font-semibold text-sm tracking-wider uppercase text-[var(--fg)] mb-4">Kontak</h4>
                <ul class="space-y-2.5 text-sm text-[var(--muted)]">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot text-accent mt-0.5 text-xs"></i>
                        <span>Gedung Fakultas Sains Dan Teknologi Lantai 4</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-accent text-xs"></i>
                        <span>corsil@university.ac.id</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-accent text-xs"></i>
                        <span>(021) 1234-5678</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-clock text-accent text-xs"></i>
                        <span>Sen - Jum, 08:00 - 17:00</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-6 border-t border-[var(--border)] flex flex-col md:flex-row items-center justify-between gap-3">
            <p class="text-xs text-[var(--muted)]">&copy; <?= e((string) $siteConfig['year']) ?> <?= e($siteConfig['brand']) ?> - <?= e($siteConfig['prodi']) ?>. All rights reserved.</p>
            <p class="text-xs text-[var(--muted)]/60">CORSIL Dev Team</p>
        </div>
    </div>
</footer>
