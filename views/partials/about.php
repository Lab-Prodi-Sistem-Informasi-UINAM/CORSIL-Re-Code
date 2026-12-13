<?php
declare(strict_types=1);
?>
<section class="py-20 lg:py-28 relative" id="about">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-14 lg:gap-20 items-center">
            <div class="rv-l">
                <p class="section-mark">Profil Laboratorium</p>
                <h2 class="font-display text-3xl md:text-4xl lg:text-[3rem] font-bold leading-[1.15] tracking-tight mb-6">
                    Laboratorium yang<br>
                    <span class="text-primary">Menggerakkan</span><br>
                    Inovasi SI
                </h2>
                <p class="text-[var(--muted)] text-base leading-relaxed mb-8">
                    CORSIL merupakan laboratorium unggulan di bawah naungan Program Studi Sistem Informasi yang berperan sebagai ekosistem digital terintegrasi. Kami mengelola berbagai sistem informasi kritis, mendukung kegiatan riset dan pengembangan, serta menjadi wadah pembelajaran praktis bagi mahasiswa.
                </p>
                <?php if (!empty($metrics)): ?>
                <div class="grid grid-cols-2 gap-4">
                    <?php foreach ($metrics as $metric): ?>
                    <div class="gc p-5">
                        <div class="font-display text-2xl font-bold <?= e($metric['class']) ?> mb-1"><?= e($metric['value']) ?></div>
                        <div class="text-sm text-[var(--muted)]"><?= e($metric['label']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="rv-r relative">
                <div class="relative rounded overflow-hidden aspect-[4/5]">
                    <img src="https://picsum.photos/seed/corsil-about/800/1000.jpg" alt="Suasana Laboratorium CORSIL" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[var(--fg)]/60 via-[var(--fg)]/15 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-7">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-9 h-9 rounded bg-accent/20 flex items-center justify-center">
                                <i class="fa-solid fa-flask text-accent text-sm"></i>
                            </div>
                            <span class="font-display font-semibold text-lg text-white">Sejak 2011</span>
                        </div>
                        <p class="text-white/80 text-sm leading-relaxed">Berkomitmen menjadi laboratorium terdepan dalam pengembangan sistem informasi yang berdampak nyata.</p>
                    </div>
                </div>
                <div class="absolute -top-5 -right-5 w-20 h-20 border border-accent/15 rounded -z-10"></div>
                <div class="absolute -bottom-5 -left-5 w-28 h-28 border border-primary/15 rounded -z-10"></div>
            </div>
        </div>
    </div>
</section>
