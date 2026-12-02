<?php
/** @var array $villa @var list<array<string,mixed>> $photos @var array<string,list<int>> $heroes @var int $maxMb */
$tab = 'photos';
$base = '/admin/villas/' . (int) $villa['id'] . '/photos';
?>
<section class="card">
    <?php include __DIR__ . '/_tabs.php'; ?>

    <h2>Upload photos</h2>
    <form method="post" action="<?= e($base) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>JPEG, PNG or WebP, up to <?= e($maxMb) ?> MB each. You can choose several at once.
            <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
        </label>
        <button type="submit">Upload</button>
    </form>
</section>

<section class="card">
    <h2>Order and descriptions (<?= e(count($photos)) ?> photos)</h2>
    <p class="muted">Photos appear on the villa page in this order. To move a photo, change its number and save
        (e.g. type 1 to make it first). The description is read aloud by screen readers.</p>
    <form id="photos-form" method="post" action="<?= e($base) ?>/order">
        <?= csrf_field() ?>
    </form>
    <div class="photos">
        <?php foreach ($photos as $i => $photo): ?>
            <div class="photo">
                <img src="<?= e(upload('villas/' . $villa['slug'] . '/1500/' . $photo['filename'])) ?>" alt="" loading="lazy">
                <?php foreach ($heroes[$photo['filename']] ?? [] as $n): ?>
                    <span class="badge">Home page image <?= e($n) ?></span>
                <?php endforeach; ?>
                <label>Position
                    <input form="photos-form" type="number" name="position[<?= e($photo['id']) ?>]" value="<?= e($i + 1) ?>" min="1" max="9999">
                </label>
                <label>Description
                    <input form="photos-form" type="text" name="alt[<?= e($photo['id']) ?>]" value="<?= e($photo['alt']) ?>" maxlength="255">
                </label>
                <div class="actions">
                    <?php if (!isset($heroes[$photo['filename']])): ?>
                        <form method="post" action="<?= e($base . '/' . (int) $photo['id'] . '/delete') ?>" class="inline" data-confirm="Delete this photo from the site? This cannot be undone.">
                            <?= csrf_field() ?>
                            <button type="submit" class="small danger">Delete</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <p><button type="submit" form="photos-form">Save order and descriptions</button></p>
</section>
