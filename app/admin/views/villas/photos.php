<?php
/** @var array $villa @var list<array<string,mixed>> $photos @var array<string,list<int>> $heroes @var int $maxMb */
$tab = 'photos';
$base = '/admin/villas/' . (int) $villa['id'] . '/photos';
?>
<section class="card">
    <?php include __DIR__ . '/_tabs.php'; ?>

    <h2>Upload photos</h2>
    <form method="post" action="<?= e($base) ?>" enctype="multipart/form-data" class="uploader" data-max-bytes="<?= e($maxMb * 1048576) ?>">
        <?= csrf_field() ?>
        <label class="dropzone">
            <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required class="file-input">
            <span class="dropzone-icon" aria-hidden="true">＋</span>
            <span class="dropzone-title">Drop photos here, or <u>choose from your computer</u></span>
            <span class="dropzone-hint">JPEG, PNG or WebP · up to <?= e($maxMb) ?> MB each · several at once</span>
        </label>
        <ul class="upload-list" hidden></ul>
        <div class="upload-progress" hidden><span></span></div>
        <p class="upload-error flash flash-error" hidden></p>
        <div class="upload-actions">
            <button type="submit">Upload</button>
            <button type="button" class="secondary upload-clear" hidden>Clear</button>
            <span class="upload-summary muted"></span>
        </div>
    </form>
</section>

<section class="card">
    <h2>Order and descriptions (<?= e(count($photos)) ?> photos)</h2>
    <p class="muted">Photos appear on the villa page in this order. To move a photo, change its number and save
        (e.g. type 1 to make it first). The description is read aloud by screen readers.
        <strong>Home page 1 · 2 · 3</strong> picks the three photos on this villa's card on the home page.</p>
    <form id="photos-form" method="post" action="<?= e($base) ?>/order">
        <?= csrf_field() ?>
    </form>
    <div class="photos">
        <?php foreach ($photos as $i => $photo): ?>
            <?php $slots = $heroes[$photo['filename']] ?? []; ?>
            <div class="photo<?= $slots !== [] ? ' is-home' : '' ?>">
                <div class="photo-image">
                    <img src="<?= e(upload('villas/' . $villa['slug'] . '/1500/' . $photo['filename'])) ?>" alt="" loading="lazy">
                    <?php foreach ($slots as $n): ?>
                        <span class="badge">Home page <?= e($n) ?></span>
                    <?php endforeach; ?>
                </div>
                <form method="post" action="<?= e($base . '/' . (int) $photo['id'] . '/home') ?>" class="home-slots">
                    <?= csrf_field() ?>
                    <span>Home page</span>
                    <?php foreach ([1, 2, 3] as $n): $on = in_array($n, $slots, true); ?>
                        <button type="submit" name="slot" value="<?= e($n) ?>" class="slot<?= $on ? ' on' : '' ?>" aria-pressed="<?= $on ? 'true' : 'false' ?>"
                                title="<?= $on ? 'This photo is home page image ' . $n : 'Make this home page image ' . $n . ' (replaces the current one)' ?>" <?= $on ? 'disabled' : '' ?>><?= e($n) ?></button>
                    <?php endforeach; ?>
                </form>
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
