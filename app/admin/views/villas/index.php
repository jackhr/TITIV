<?php /** @var list<array<string,mixed>> $villas */ ?>
<section class="card">
    <h1>Villas</h1>
    <table>
        <thead><tr><th>Villa</th><th>Address</th><th>Guests</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($villas as $villa): $base = '/admin/villas/' . (int) $villa['id']; ?>
            <tr>
                <td><a href="<?= e($base) ?>"><?= e($villa['name']) ?></a></td>
                <td><?= e($villa['address']) ?></td>
                <td><?= e($villa['guests']) ?></td>
                <td>
                    <a href="<?= e($base) ?>/amenities">Amenities</a> ·
                    <a href="<?= e($base) ?>/stays">Pricing</a> ·
                    <a href="<?= e($base) ?>/photos">Photos</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
