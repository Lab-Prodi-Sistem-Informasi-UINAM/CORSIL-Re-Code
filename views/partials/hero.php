<?php
declare(strict_types=1);
?>
<header class="relative min-h-screen flex items-center overflow-hidden hero-grid" id="hero">
    <div class="relative z-10 w-full px-6 lg:px-8">
        <div class="max-w-7xl mx-auto pt-32 pb-24">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-end">
                <div class="lg:col-span-8">
                    <p class="hsub hero-eyebrow mb-6"><?= e($siteConfig['brandFull']) ?></p>

                    <h1 class="hero-display hsub mb-8">
                        <span class="hero-line hero-line-brand"><?= e($siteConfig['brand']) ?></span>
                        <span class="hero-line hero-line-muted">Academic Systems</span>
                        <span class="hero-line hero-line-accent">Laboratory</span>
                    </h1>

                    <p class="hsub text-base md:text-lg text-[var(--muted)] max-w-xl leading-relaxed mb-10">
                        <?= e($siteConfig['tagline']) ?>
                    </p>

                    <div class="hcta flex flex-col sm:flex-row items-start gap-4">
                        <a href="#weblist" class="group inline-flex items-center gap-3 px-7 py-3.5 rounded bg-primary text-white font-display font-medium text-base hover:bg-primary-dark transition-colors duration-200">
                            Ekosistem Web
                            <i class="fa-solid fa-arrow-right text-sm transition-transform duration-200 group-hover:translate-x-1"></i>
                        </a>
                        <a href="#about" class="inline-flex items-center gap-3 px-7 py-3.5 rounded border border-[var(--border)] text-[var(--fg)] font-display font-medium text-base hover:border-primary/30 hover:text-primary transition-colors duration-200 bg-white/50">
                            Tentang Kami
                        </a>
                        <a href="https://corsil.labsi.web.id/seleksi" class="inline-flex items-center gap-3 px-7 py-3.5 rounded bg-accent text-white font-display font-medium text-base hover:bg-accent-dark transition-colors duration-200">
                            Seleksi Asisten
                            <i class="fa-solid fa-arrow-right text-sm"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 hsub">
                    <div class="hero-panel">
                        <p class="hero-panel-title"><?= e($siteConfig['prodi']) ?></p>
                        <p class="hero-panel-text">
                            Portal terintegrasi untuk mendukung pembelajaran praktikum, pengelolaan riset, dan publikasi ilmiah laboratorium.
                        </p>
                       <?php if (!empty($metrics)): ?>
                        <div class="hero-panel-metrics">
                            <?php foreach ($metrics as $metric): ?>
                            <div class="hero-panel-metric">
                                <span class="hero-panel-value"><?= e($metric['value']) ?></span>
                                <span class="hero-panel-label"><?= e($metric['label']) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
