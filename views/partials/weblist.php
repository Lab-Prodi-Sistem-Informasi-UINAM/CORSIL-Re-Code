<?php
declare(strict_types=1);
?>
<section class="py-20 lg:py-28 relative" id="weblist">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="text-center mb-14 rv">
            <p class="section-mark section-mark-center">Layanan Akademik</p>
            <h2 class="font-display text-3xl md:text-4xl lg:text-[3rem] font-bold tracking-tight mb-5">
                Web yang Kami <span class="text-primary">Kelola</span>
            </h2>
            <p class="text-[var(--muted)] text-base max-w-xl mx-auto">
                Akses seluruh layanan digital laboratorium melalui portal terpadu berikut. Setiap sistem dirancang untuk mendukung operasional akademik dan riset.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-5 stg snap-scroll">
            <?php foreach ($webList as $web): ?>
            <?php if (!empty($web['url'])): ?>
            <a href="<?= e($web['url']) ?>" target="_blank" rel="noopener noreferrer" class="wc group snap-card" aria-label="Buka <?= e($web['title']) ?>">
            <?php else: ?>
            <div class="wc group snap-card" aria-label="<?= e($web['title']) ?>">
            <?php endif; ?>
                <div class="h-44 overflow-hidden relative">
                    <img src="<?= e(asset($web['img'])) ?>" alt="<?= e($web['title']) ?>" class="wc-img w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[var(--fg)]/40 via-transparent to-transparent"></div>
                </div>
                <div class="p-5">
                    <p class="wc-meta">Unit: <?= e($web['tag']) ?></p>
                    <div class="flex items-start justify-between gap-4 mb-2">
                        <h3 class="font-display font-semibold text-base leading-snug"><?= e($web['title']) ?></h3>
                        <i class="fa-solid fa-arrow-up-right-from-square text-sm text-[var(--muted)] wc-arrow mt-1"></i>
                    </div>
                    <p class="text-[var(--muted)] text-sm leading-relaxed"><?= e($web['desc']) ?></p>
                </div>
            <?php if (!empty($web['url'])): ?>
            </a>
            <?php else: ?>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
