<?php
declare(strict_types=1);

$head = $teamStructure['head'] ?? [];
$secretary = $teamStructure['secretary'] ?? [];
$coordinators = $teamStructure['coordinators'] ?? [];

$assistantGroup = $teamStructure['assistants'] ?? [];
$assistant = $assistantGroup['highlight'] ?? [];
$assistantOthersCount = (int) ($assistantGroup['othersCount'] ?? 0);
$assistantOthersLabel = (string) ($assistantGroup['othersLabel'] ?? 'asisten lab lainnya');

$topManagement = array_values(
    array_filter([$head, $secretary], static fn(array $person): bool => $person !== [])
);
?>
<section class="py-20 lg:py-28 relative" id="team">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="text-center mb-14 rv">
            <p class="section-mark section-mark-center">Struktur Akademik</p>
            <h2 class="font-display text-3xl md:text-4xl lg:text-[3rem] font-bold tracking-tight mb-5">
                Pengelola <span class="text-primary">Laboratorium</span>
            </h2>
            <p class="text-[var(--muted)] text-base max-w-xl mx-auto">
                Tim profesional yang menjalankan operasional, riset, dan pengembangan laboratorium secara kolaboratif.
            </p>
        </div>

        <?php if ($topManagement !== []): ?>
        <div class="mb-10 stg">
            <?php foreach ($topManagement as $i => $person): ?>
            <div class="tc max-w-sm mx-auto<?= $i === 0 ? ' mb-8' : '' ?>">
                <?php if ($i === 0): ?>
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-14 h-[3px] bg-primary rounded-b"></div>
                <?php endif; ?>
                <?php if (($person['img'] ?? '') !== ''): ?>
                <div class="w-20 h-20 mx-auto rounded overflow-hidden mb-4 ring-1 ring-[var(--border)]">
                    <img src="<?= e(asset($person['img'])) ?>" alt="<?= e($person['name'] ?? '') ?>" class="w-full h-full object-cover">
                </div>
                <?php endif; ?>
                <h3 class="font-display font-semibold text-base mb-1"><?= e($person['name'] ?? '') ?></h3>
                <span class="inline-block text-xs font-semibold tracking-wider uppercase text-accent mb-3"><?= e($person['role'] ?? '') ?></span>
                <p class="text-[var(--muted)] text-sm leading-relaxed"><?= e($person['desc'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($coordinators !== []): ?>
        <div class="flex justify-center mb-10 rv">
            <div class="w-[2px] h-6 bg-primary/30 rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-5 mb-10 stg snap-scroll">
            <?php foreach ($coordinators as $person): ?>
            <div class="tc snap-card">
                <?php if (($person['img'] ?? '') !== ''): ?>
                <div class="w-16 h-16 mx-auto rounded overflow-hidden mb-4 ring-1 ring-[var(--border)]">
                    <img src="<?= e(asset($person['img'])) ?>" alt="<?= e($person['name'] ?? '') ?>" class="w-full h-full object-cover">
                </div>
                <?php endif; ?>
                <h3 class="font-display font-semibold text-sm mb-1"><?= e($person['name'] ?? '') ?></h3>
                <span class="inline-block text-xs font-semibold tracking-wider uppercase text-primary-light mb-3"><?= e($person['role'] ?? '') ?></span>
                <p class="text-[var(--muted)] text-sm leading-relaxed"><?= e($person['desc'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($assistant !== []): ?>
        <div class="flex justify-center rv">
            <div class="tc max-w-xs">
                <?php if (($assistant['img'] ?? '') !== ''): ?>
                <div class="w-16 h-16 mx-auto rounded overflow-hidden mb-4 ring-1 ring-[var(--border)]">
                    <img src="<?= e(asset($assistant['img'])) ?>" alt="<?= e($assistant['name'] ?? '') ?>" class="w-full h-full object-cover">
                </div>
                <?php endif; ?>
                <h3 class="font-display font-semibold text-sm mb-1"><?= e($assistant['name'] ?? '') ?></h3>
                <span class="inline-block text-xs font-semibold tracking-wider uppercase text-[var(--muted)] mb-3"><?= e($assistant['role'] ?? '') ?></span>
                <p class="text-[var(--muted)] text-sm leading-relaxed"><?= e($assistant['desc'] ?? '') ?></p>
                <?php if ($assistantOthersCount > 0): ?>
                <div class="mt-3 pt-3 border-t border-[var(--border)]">
                    <span class="text-xs text-[var(--muted)]">+<?= e((string) $assistantOthersCount) ?> <?= e($assistantOthersLabel) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
