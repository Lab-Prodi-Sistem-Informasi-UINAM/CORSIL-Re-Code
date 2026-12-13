<?php
declare(strict_types=1);
?>
<section class="py-20 lg:py-28 relative" id="facilities">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="text-center mb-14 rv">
            <p class="section-mark section-mark-center">Fasilitas Pembelajaran</p>
            <h2 class="font-display text-3xl md:text-4xl lg:text-[3rem] font-bold tracking-tight mb-5">
                Ruangan & <span class="text-primary">Fasilitas</span>
            </h2>
            <p class="text-[var(--muted)] text-base max-w-xl mx-auto">
                Fasilitas yang dirancang untuk mendukung pembelajaran, riset, dan kolaborasi produktif.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-5 stg snap-scroll">
            <?php foreach ($facilities as $facility): ?>
            <div class="fc group snap-card">
                <div class="h-48 overflow-hidden relative">
                    <img src="<?= e($facility['img']) ?>" alt="<?= e($facility['name']) ?>" class="fc-img w-full h-full object-cover">
                </div>
                <div class="p-5">
                    <h3 class="font-display font-bold text-lg mb-3"><?= e($facility['name']) ?></h3>
                    <ul class="space-y-2">
                        <?php foreach ($facility['items'] as $item): ?>
                        <li class="flex items-center gap-3 text-sm text-[var(--muted)]">
                            <i class="fa-solid fa-check text-[10px] text-accent"></i>
                            <span><?= e($item) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
