<?php /** @var array $villa @var string $tab */ $base = '/admin/villas/' . (int) $villa['id']; ?>
<p><a href="/admin/villas">← All villas</a></p>
<h1><?= e($villa['name']) ?></h1>
<nav class="tabs">
    <a href="<?= e($base) ?>" class="<?= $tab === 'details' ? 'current' : '' ?>">Details</a>
    <a href="<?= e($base) ?>/amenities" class="<?= $tab === 'amenities' ? 'current' : '' ?>">Amenities</a>
    <a href="<?= e($base) ?>/stays" class="<?= $tab === 'stays' ? 'current' : '' ?>">Pricing &amp; minimum stays</a>
    <a href="<?= e($base) ?>/photos" class="<?= $tab === 'photos' ? 'current' : '' ?>">Photos</a>
    <a href="/villas/<?= e(rawurlencode((string) $villa['url_slug'])) ?>" target="_blank">View on site ↗</a>
</nav>
