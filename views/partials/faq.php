<?php
declare(strict_types=1);
?>
<section class="py-20 lg:py-28 relative" id="faq">
    <div class="max-w-3xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-14 rv">
            <p class="section-mark section-mark-center">Informasi Akademik</p>
            <h2 class="font-display text-3xl md:text-4xl font-bold tracking-tight mb-5">
                Pertanyaan <span class="text-primary">Umum</span>
            </h2>
        </div>

        <div class="rv" id="faqContainer">
            <?php foreach ($faqs as $i => $faq): ?>
            <div class="fi" data-faq="<?= e((string) $i) ?>">
                <div class="fq" role="button" tabindex="0" aria-expanded="false" aria-controls="fa<?= e((string) $i) ?>">
                    <span class="font-display font-medium text-base md:text-lg pr-4"><?= e($faq['q']) ?></span>
                    <span class="fi-icon w-7 h-7 rounded border border-[var(--border)] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-plus text-xs text-[var(--muted)]"></i>
                    </span>
                </div>
                <div class="faq-answer" id="fa<?= e((string) $i) ?>" role="region">
                    <p class="faq-answer-text"><?= e($faq['a']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
