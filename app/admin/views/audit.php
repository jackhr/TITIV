<?php /** @var list<array<string,mixed>> $rows @var int $page @var int $pages @var int $total @var int $from @var int $to */ ?>
<section class="card">
    <h1>Audit log</h1>
    <table class="audit">
        <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Record</th><th>Details</th><th>IP</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= e($row['created_at']) ?></td>
                <td><?= e($row['admin_name'] ?? ($row['admin_id'] ? '#' . $row['admin_id'] : '—')) ?></td>
                <td><?= e($row['action']) ?></td>
                <td><?= e(trim(($row['entity_type'] ?? '') . ' ' . ($row['entity_id'] ?? ''))) ?></td>
                <td><code><?= e($row['details'] ?? '') ?></code></td>
                <td><?= e($row['ip']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($total === 0): ?>
        <p class="muted">Nothing has been recorded yet.</p>
    <?php else: ?>
        <nav class="pager" aria-label="Audit log pages">
            <span class="muted">Showing <?= e(number_format($from)) ?>–<?= e(number_format($to)) ?> of <?= e(number_format($total)) ?></span>
            <?php if ($pages > 1): ?>
                <span class="pages">
                    <?php if ($page > 1): ?><a href="/admin/audit?page=<?= e($page - 1) ?>" rel="prev">← Newer</a><?php endif; ?>
                    <?php foreach (admin_page_numbers($page, $pages) as $n): ?>
                        <?php if ($n === null): ?><span class="gap">…</span>
                        <?php elseif ($n === $page): ?><span class="current" aria-current="page"><?= e($n) ?></span>
                        <?php else: ?><a href="/admin/audit?page=<?= e($n) ?>"><?= e($n) ?></a><?php endif; ?>
                    <?php endforeach; ?>
                    <?php if ($page < $pages): ?><a href="/admin/audit?page=<?= e($page + 1) ?>" rel="next">Older →</a><?php endif; ?>
                </span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
