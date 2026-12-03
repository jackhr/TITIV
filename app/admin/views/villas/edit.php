<?php
/** @var array $villa @var list<array<string,mixed>> $photos @var array<string,string> $textFields @var array<string,string> $numberFields */
$tab = 'details';
$photoNames = array_map(static fn (array $p): string => preg_replace('/\.jpg$/', '', (string) $p['filename']), $photos);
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

        <h3>Home page images</h3>
        <p class="muted">The three photos shown on this villa's card on the home page, in order.</p>
        <div class="grid">
            <?php foreach ([1, 2, 3] as $n): $current = (string) $villa['img_slug_' . $n]; ?>
                <label>Image <?= e($n) ?>
                    <select name="img_slug_<?= e($n) ?>" required>
                        <?php if (!in_array($current, $photoNames, true)): ?>
                            <option value="">Choose a photo…</option>
                        <?php endif; ?>
                        <?php foreach ($photoNames as $i => $name): ?>
                            <option value="<?= e($name) ?>" <?= $name === $current ? 'selected' : '' ?>>Photo <?= e($i + 1) ?> — <?= e($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (in_array($current, $photoNames, true)): ?>
                        <img src="<?= e(upload('villas/' . $villa['slug'] . '/1500/' . $current . '.jpg')) ?>" alt="" width="200" loading="lazy">
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>
        </div>

        <button type="submit">Save details</button>
    </form>
</section>
