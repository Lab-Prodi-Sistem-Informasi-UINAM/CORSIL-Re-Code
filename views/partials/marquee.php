<?php
declare(strict_types=1);

$fullTrack = array_merge($marqueeWords, $marqueeWords);
?>
<div class="py-3.5 overflow-hidden border-y border-[var(--border)]">
    <div class="mq-track">
        <?php foreach ($fullTrack as $word): ?>
        <span class="flex items-center mx-5">
            <span class="font-display text-sm font-medium tracking-[.14em] text-[var(--muted)]/70"><?= e($word) ?></span>
            <span class="ml-5 w-1 h-1 rounded-full bg-accent/30"></span>
        </span>
        <?php endforeach; ?>
    </div>
</div>
