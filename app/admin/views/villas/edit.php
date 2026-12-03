<?php
/** @var array $villa @var array<string,string> $textFields @var array<string,string> $numberFields */
$tab = 'details';
?>
<section class="card">
    <?php include __DIR__ . '/_tabs.php'; ?>
    <form method="post" action="/admin/villas/<?= e($villa['id']) ?>">
        <?= csrf_field() ?>
        <label>Name
            <input type="text" name="name" value="<?= e($villa['name']) ?>" required maxlength="100">
        </label>
        <p class="muted">The page address stays <code>/villas/<?= e($villa['url_slug']) ?></code> even if you rename the villa.</p>

        <div class="grid">
            <?php foreach ($numberFields as $field => $label): ?>
                <label><?= e($label) ?>
                    <input type="number" name="<?= e($field) ?>" value="<?= e($villa[$field]) ?>" min="0" max="99" step="1" required>
                </label>
            <?php endforeach; ?>
        </div>

        <label>Description <span class="muted">(used for search engines and link previews)</span>
            <textarea name="description" rows="4" maxlength="500"><?= e(html_entity_decode((string) $villa['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?></textarea>
        </label>
        <label>Useful information <span class="muted">(one item per line; each line becomes a bullet point)</span>
            <textarea name="policies" rows="8"><?= e(html_entity_decode(str_replace('<br>', "\n", (string) $villa['policies']), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?></textarea>
        </label>

        <?php foreach ($textFields as $field => $label): if ($field === 'name') continue; ?>
            <label><?= e($label) ?>
                <input type="<?= str_ends_with($field, '_link') ? 'url' : 'text' ?>" name="<?= e($field) ?>" value="<?= e($villa[$field]) ?>">
            </label>
        <?php endforeach; ?>

        <button type="submit">Save details</button>
    </form>
</section>
