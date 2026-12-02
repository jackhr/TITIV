<?php /** @var array $villa @var list<array{id:int,name:string,ammenities:list<array<string,mixed>>}> $types @var array<int,int> $selected */ $tab = 'amenities'; ?>
<section class="card">
    <?php include __DIR__ . '/_tabs.php'; ?>
    <p class="muted">Tick what this villa has. Items under "Not Included" are listed on the site as not included.</p>
    <form method="post" action="/admin/villas/<?= e($villa['id']) ?>/amenities">
        <?= csrf_field() ?>
        <?php foreach ($types as $type): ?>
            <h3><?= e($type['name']) ?></h3>
            <div class="grid">
                <?php foreach ($type['ammenities'] as $amenity): ?>
                    <label class="check">
                        <input type="checkbox" name="ammenities[]" value="<?= e($amenity['id']) ?>" <?= isset($selected[(int) $amenity['id']]) ? 'checked' : '' ?>>
                        <?= e($amenity['name']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <p><button type="submit">Save amenities</button></p>
    </form>
</section>
