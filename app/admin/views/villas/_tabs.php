<?php /** @var array $villa @var string $tab */ /* $tabsBase, not $base: the including screen uses $base for its own forms. */ $tabsBase = '/admin/villas/' . (int) $villa['id']; ?>
<p><a href="/admin/villas">← All villas</a></p>
<h1><?= e($villa['name']) ?></h1>
<nav class="tabs">
    <a href="<?= e($tabsBase) ?>" class="<?= $tab === 'details' ? 'current' : '' ?>">Details</a>
    <a href="<?= e($tabsBase) ?>/amenities" class="<?= $tab === 'amenities' ? 'current' : '' ?>">Amenities</a>
    <a href="<?= e($tabsBase) ?>/stays" class="<?= $tab === 'stays' ? 'current' : '' ?>">Pricing &amp; minimum stays</a>
    <a href="<?= e($tabsBase) ?>/photos" class="<?= $tab === 'photos' ? 'current' : '' ?>">Photos</a>
    <a href="/villas/<?= e(rawurlencode((string) $villa['url_slug'])) ?>" target="_blank">View on site ↗</a>
</nav>
