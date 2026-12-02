<?php /** @var array $villa @var list<array<string,mixed>> $stays */ $tab = 'stays'; $base = '/admin/villas/' . (int) $villa['id'] . '/stays'; ?>
<section class="card">
    <?php include __DIR__ . '/_tabs.php'; ?>
    <p class="muted">The "Pricing" table on the villa page, in the order shown here.</p>
    <table>
        <thead><tr><th>Order</th><th>Dates</th><th>Cost per night (US$)</th><th>Minimum stay</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($stays as $i => $stay): $formId = 'stay-' . (int) $stay['id']; ?>
            <tr>
                <td>
                    <form method="post" action="<?= e($base . '/' . (int) $stay['id'] . '/move') ?>" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" name="direction" value="up" class="small secondary" <?= $i === 0 ? 'disabled' : '' ?> title="Move up">↑</button>
                        <button type="submit" name="direction" value="down" class="small secondary" <?= $i === count($stays) - 1 ? 'disabled' : '' ?> title="Move down">↓</button>
                    </form>
                </td>
                <td><input form="<?= e($formId) ?>" type="text" name="dates" value="<?= e($stay['dates']) ?>" required maxlength="255"></td>
                <td><input form="<?= e($formId) ?>" type="text" name="cost" value="<?= e($stay['cost']) ?>" required inputmode="decimal"></td>
                <td><input form="<?= e($formId) ?>" type="text" name="minimum" value="<?= e($stay['minimum']) ?>" required maxlength="255"></td>
                <td>
                    <form id="<?= e($formId) ?>" method="post" action="<?= e($base . '/' . (int) $stay['id']) ?>" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="small">Save</button>
                    </form>
                    <form method="post" action="<?= e($base . '/' . (int) $stay['id'] . '/delete') ?>" class="inline" data-confirm="Delete the row for <?= e($stay['dates']) ?>?">
                        <?= csrf_field() ?>
                        <button type="submit" class="small danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="card narrow">
    <h2>Add a row</h2>
    <form method="post" action="<?= e($base) ?>">
        <?= csrf_field() ?>
        <label>Dates <input type="text" name="dates" required maxlength="255" placeholder="15th December - 22nd April"></label>
        <label>Cost per night (US$) <input type="text" name="cost" required inputmode="decimal" placeholder="900"></label>
        <label>Minimum stay <input type="text" name="minimum" required maxlength="255" placeholder="2 nights"></label>
        <button type="submit">Add row</button>
    </form>
</section>
