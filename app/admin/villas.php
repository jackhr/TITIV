<?php

declare(strict_types=1);

use Core\Audit;
use Core\Config;
use Core\Db;
use Core\Request;
use Core\Response;
use Core\UploadError;
use Core\Uploads;

/*
 * Admin screens for villas: details, amenities, minimum stays (pricing) and photos.
 * Handlers receive (Request $request, array $params) and return a Response.
 */

/** Columns the villa form edits, with their labels. url_slug and slug are deliberately not editable. */
const ADMIN_VILLA_TEXT_FIELDS = [
    'name' => 'Name',
    'address' => 'Address',
    'address_link' => 'Map link',
    'booking_dot_com_link' => 'Booking.com link',
    'air_bnb_link' => 'Airbnb link',
];
const ADMIN_VILLA_NUMBER_FIELDS = ['bedrooms' => 'Bedrooms', 'beds' => 'Beds', 'baths' => 'Bathrooms', 'guests' => 'Guests'];

/** Loads the villa named in the URL, or null. @param array<string, string> $params */
function admin_villa(array $params): ?array
{
    $id = (int) ($params['id'] ?? 0);
    return $id > 0 ? villa_by_id($id) : null;
}

function admin_villa_url(array $villa, string $tab = ''): string
{
    return '/admin/villas/' . (int) $villa['id'] . ($tab !== '' ? '/' . $tab : '');
}

/** Shortens long values for the audit log. */
function admin_audit_value(mixed $value): mixed
{
    return is_string($value) && mb_strlen($value) > 200 ? mb_substr($value, 0, 200) . '…' : $value;
}

// ---- Villa list and details ------------------------------------------------------------------

function admin_villas_index(Request $request): Response
{
    return admin_render('villas/index', ['villas' => villas_all()], 'Villas');
}

function admin_villa_edit(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    return admin_render('villas/edit', [
        'villa' => $villa,
        'textFields' => ADMIN_VILLA_TEXT_FIELDS,
        'numberFields' => ADMIN_VILLA_NUMBER_FIELDS,
    ], $villa['name']);
}

function admin_villa_update(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $back = admin_villa_url($villa);
    $data = [];

    foreach (ADMIN_VILLA_TEXT_FIELDS as $field => $label) {
        $value = $request->input($field);
        $max = ['name' => 100, 'address' => 500, 'address_link' => 500][$field] ?? 2000; // column sizes on the live database
        if (mb_strlen($value) > $max) {
            return admin_back($back, "$label is too long.", 'error');
        }
        if (str_ends_with($field, '_link') && $value !== '' && !preg_match('~^https?://~i', $value)) {
            return admin_back($back, "$label must start with http:// or https://", 'error');
        }
        $data[$field] = $value === '' && $field !== 'name' && $field !== 'address' ? null : $value;
    }
    if ($data['name'] === '') {
        return admin_back($back, 'Name is required.', 'error');
    }
    foreach (ADMIN_VILLA_NUMBER_FIELDS as $field => $label) {
        $value = $request->input($field);
        if (!preg_match('/^\d{1,2}$/', $value)) {
            return admin_back($back, "$label must be a whole number from 0 to 99.", 'error');
        }
        $data[$field] = (int) $value;
    }

    $data['description'] = str_replace("\r\n", "\n", $request->input('description'));
    if (mb_strlen($data['description']) > 500) {
        return admin_back($back, 'Description is too long (500 characters at most).', 'error');
    }
    // One policy per line in the form; stored joined with <br>, as the site has always read them.
    $policies = array_filter(array_map('trim', preg_split('/\R/', $request->input('policies'))), 'strlen');
    $data['policies'] = implode('<br>', $policies);

    $changes = [];
    foreach ($data as $field => $value) {
        if ((string) $villa[$field] !== (string) $value) {
            $changes[$field] = ['from' => admin_audit_value($villa[$field]), 'to' => admin_audit_value($value)];
        }
    }
    if ($changes === []) {
        return admin_back($back, 'No changes to save.');
    }

    $set = implode(', ', array_map(static fn (string $f): string => "`$f` = ?", array_keys($changes)));
    $values = array_map(static fn (string $f): mixed => $data[$f], array_keys($changes));
    Db::exec("UPDATE villas SET $set WHERE id = ?", [...$values, (int) $villa['id']]);
    Audit::log('villa_updated', 'villa', (int) $villa['id'], $changes);

    return admin_back($back, 'Saved ' . $data['name'] . '.');
}

// ---- Amenities -------------------------------------------------------------------------------

function admin_villa_amenities(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $selected = array_map('intval', array_column(
        Db::all('SELECT ammenity_id FROM villas_ammenities WHERE villa_id = ?', [(int) $villa['id']]),
        'ammenity_id'
    ));
    return admin_render('villas/amenities', [
        'villa' => $villa,
        'types' => amenities_by_type(),
        'selected' => array_flip($selected),
    ], $villa['name'] . ' · Amenities');
}

function admin_villa_amenities_update(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $villaId = (int) $villa['id'];
    $valid = array_map('intval', array_column(Db::all('SELECT id FROM ammenities'), 'id'));
    $wanted = array_values(array_intersect(array_unique(array_map('intval', $request->inputList('ammenities'))), $valid));
    $current = array_map('intval', array_column(Db::all('SELECT ammenity_id FROM villas_ammenities WHERE villa_id = ?', [$villaId]), 'ammenity_id'));

    $add = array_values(array_diff($wanted, $current));
    $remove = array_values(array_diff($current, $wanted));
    if ($add === [] && $remove === []) {
        return admin_back(admin_villa_url($villa, 'amenities'), 'No changes to save.');
    }

    Db::transaction(static function () use ($villaId, $add, $remove): void {
        foreach ($remove as $id) {
            Db::exec('DELETE FROM villas_ammenities WHERE villa_id = ? AND ammenity_id = ?', [$villaId, $id]);
        }
        foreach ($add as $id) {
            Db::exec('INSERT INTO villas_ammenities (villa_id, ammenity_id) VALUES (?, ?)', [$villaId, $id]);
        }
    });
    Audit::log('villa_amenities_updated', 'villa', $villaId, ['added' => $add, 'removed' => $remove]);

    return admin_back(admin_villa_url($villa, 'amenities'), 'Amenities saved.');
}

// ---- Minimum stays (the pricing table) ---------------------------------------------------------

function admin_villa_stays(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    return admin_render('villas/stays', ['villa' => $villa, 'stays' => villa_minimum_stays((int) $villa['id'])], $villa['name'] . ' · Pricing');
}

/** Validates the stay form. Returns [values, error]. @return array{0: array<string, mixed>, 1: ?string} */
function admin_stay_input(Request $request): array
{
    $dates = $request->input('dates');
    $cost = $request->input('cost');
    $minimum = $request->input('minimum');
    if ($dates === '' || mb_strlen($dates) > 255) {
        return [[], 'Dates are required (up to 255 characters).'];
    }
    if (!preg_match('/^\d{1,7}(\.\d{1,2})?$/', $cost)) {
        return [[], 'Cost must be a number, e.g. 900 or 899.50 (no $ sign or commas).'];
    }
    if ($minimum === '' || mb_strlen($minimum) > 255) {
        return [[], 'Minimum stay is required, e.g. "2 nights" (up to 255 characters).'];
    }
    return [['dates' => $dates, 'cost' => $cost, 'minimum' => $minimum], null];
}

/** @return array<string, mixed>|null */
function admin_stay(array $villa, array $params): ?array
{
    return Db::one('SELECT * FROM minimum_stays WHERE id = ? AND villa_id = ?', [(int) ($params['stayId'] ?? 0), (int) $villa['id']]);
}

function admin_villa_stay_add(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $back = admin_villa_url($villa, 'stays');
    [$values, $error] = admin_stay_input($request);
    if ($error !== null) {
        return admin_back($back, $error, 'error');
    }
    $order = (int) Db::value('SELECT COALESCE(MAX(date_order), 0) FROM minimum_stays WHERE villa_id = ?', [(int) $villa['id']]) + 1;
    Db::exec(
        'INSERT INTO minimum_stays (villa_id, dates, cost, minimum, date_order) VALUES (?, ?, ?, ?, ?)',
        [(int) $villa['id'], $values['dates'], $values['cost'], $values['minimum'], $order]
    );
    Audit::log('minimum_stay_added', 'minimum_stay', Db::insertId(), ['villa_id' => (int) $villa['id']] + $values);
    return admin_back($back, 'Added the row for ' . $values['dates'] . '.');
}

function admin_villa_stay_update(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    $stay = $villa ? admin_stay($villa, $params) : null;
    if ($stay === null) {
        return Response::notFound();
    }
    $back = admin_villa_url($villa, 'stays');
    [$values, $error] = admin_stay_input($request);
    if ($error !== null) {
        return admin_back($back, $error, 'error');
    }
    Db::exec('UPDATE minimum_stays SET dates = ?, cost = ?, minimum = ? WHERE id = ?', [$values['dates'], $values['cost'], $values['minimum'], (int) $stay['id']]);
    Audit::log('minimum_stay_updated', 'minimum_stay', (int) $stay['id'], [
        'from' => ['dates' => $stay['dates'], 'cost' => $stay['cost'], 'minimum' => $stay['minimum']],
        'to' => $values,
    ]);
    return admin_back($back, 'Saved the row for ' . $values['dates'] . '.');
}

function admin_villa_stay_move(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    $stay = $villa ? admin_stay($villa, $params) : null;
    if ($stay === null) {
        return Response::notFound();
    }
    $ids = array_map('intval', array_column(
        Db::all('SELECT id FROM minimum_stays WHERE villa_id = ? ORDER BY date_order, id', [(int) $villa['id']]),
        'id'
    ));
    $at = array_search((int) $stay['id'], $ids, true);
    $to = $request->input('direction') === 'up' ? $at - 1 : $at + 1;
    if ($to >= 0 && $to < count($ids)) {
        [$ids[$at], $ids[$to]] = [$ids[$to], $ids[$at]];
        Db::transaction(static function () use ($ids): void {
            foreach ($ids as $position => $id) {
                Db::exec('UPDATE minimum_stays SET date_order = ? WHERE id = ?', [$position + 1, $id]);
            }
        });
        Audit::log('minimum_stays_reordered', 'villa', (int) $villa['id'], ['order' => $ids]);
    }
    return admin_back(admin_villa_url($villa, 'stays'));
}

function admin_villa_stay_delete(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    $stay = $villa ? admin_stay($villa, $params) : null;
    if ($stay === null) {
        return Response::notFound();
    }
    Db::exec('DELETE FROM minimum_stays WHERE id = ?', [(int) $stay['id']]);
    Audit::log('minimum_stay_deleted', 'minimum_stay', (int) $stay['id'], [
        'villa_id' => (int) $villa['id'], 'dates' => $stay['dates'], 'cost' => $stay['cost'], 'minimum' => $stay['minimum'],
    ]);
    return admin_back(admin_villa_url($villa, 'stays'), 'Deleted the row for ' . $stay['dates'] . '.');
}

// ---- Photos ----------------------------------------------------------------------------------

function admin_villa_photos(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $heroes = [];
    foreach ([1, 2, 3] as $n) {
        $heroes[$villa['img_slug_' . $n] . '.jpg'][] = $n;
    }
    return admin_render('villas/photos', [
        'villa' => $villa,
        'photos' => villa_photos((int) $villa['id']),
        'heroes' => $heroes,
        'maxMb' => (int) round(min((int) Config::get('photos.max_bytes'), admin_upload_limit()) / 1048576),
    ], $villa['name'] . ' · Photos');
}

/** The smaller of PHP's upload_max_filesize and post_max_size, in bytes. */
function admin_upload_limit(): int
{
    $bytes = static function (string $value): int {
        $value = trim($value);
        $unit = strtolower(substr($value, -1));
        $number = (int) $value;
        return match ($unit) {
            'g' => $number * 1073741824,
            'm' => $number * 1048576,
            'k' => $number * 1024,
            default => $number,
        };
    };
    return min($bytes((string) ini_get('upload_max_filesize')), $bytes((string) ini_get('post_max_size')));
}

function admin_villa_photos_upload(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $back = admin_villa_url($villa, 'photos');
    $files = Uploads::files($request->files, 'photos');
    if ($files === []) {
        return admin_back($back, 'Choose one or more photos to upload.', 'error');
    }

    $dir = villa_photo_dir($villa);
    $widths = array_map('intval', (array) Config::get('photos.widths'));
    $maxBytes = (int) Config::get('photos.max_bytes');
    $order = (int) Db::value('SELECT COALESCE(MAX(sort_order), 0) FROM villa_photos WHERE villa_id = ?', [(int) $villa['id']]);
    $added = 0;
    $errors = [];

    foreach ($files as $file) {
        try {
            $name = Uploads::saveImage($file, $dir, $widths, $maxBytes);
        } catch (UploadError $e) {
            $errors[] = $file['name'] . ': ' . $e->getMessage();
            continue;
        }
        $order += 10;
        Db::exec(
            'INSERT INTO villa_photos (villa_id, filename, sort_order, alt, created_at) VALUES (?, ?, ?, ?, ?)',
            [(int) $villa['id'], $name, $order, '', date('Y-m-d H:i:s')]
        );
        Audit::log('villa_photo_added', 'villa_photo', Db::insertId(), ['villa_id' => (int) $villa['id'], 'file' => $name, 'uploaded_as' => mb_substr($file['name'], 0, 191)]);
        $added++;
    }

    if ($added > 0) {
        \Core\Session::flash('ok', "Uploaded $added photo(s). They have been added at the end; reorder them below.");
    }
    foreach ($errors as $error) {
        \Core\Session::flash('error', $error);
    }
    return Response::redirect($back, 303);
}

function admin_villa_photos_save(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $photos = villa_photos((int) $villa['id']);
    $positions = $request->post['position'] ?? [];
    $alts = $request->post['alt'] ?? [];
    if (!is_array($positions) || !is_array($alts)) {
        return admin_back(admin_villa_url($villa, 'photos'), 'Nothing to save.', 'error');
    }

    // "Put this photo at position N": photos whose number changed are taken out, then inserted at
    // their new positions (lowest first); every other photo keeps its order.
    $stay = [];
    $moved = [];
    foreach ($photos as $index => $photo) {
        $typed = $positions[$photo['id']] ?? '';
        $target = is_string($typed) && preg_match('/^\d{1,4}$/', $typed) ? max(1, (int) $typed) : $index + 1;
        if ($target === $index + 1) {
            $stay[] = ['photo' => $photo];
        } else {
            $moved[] = ['photo' => $photo, 'target' => $target, 'index' => $index];
        }
    }
    usort($moved, static fn (array $a, array $b): int => [$a['target'], $a['index']] <=> [$b['target'], $b['index']]);
    $ranked = $stay;
    foreach ($moved as $item) {
        array_splice($ranked, min($item['target'] - 1, count($ranked)), 0, [['photo' => $item['photo']]]);
    }

    $changes = [];
    Db::transaction(static function () use ($ranked, $alts, &$changes): void {
        foreach ($ranked as $i => $item) {
            $photo = $item['photo'];
            $order = ($i + 1) * 10;
            $alt = $alts[$photo['id']] ?? $photo['alt'];
            $alt = is_string($alt) ? mb_substr(trim($alt), 0, 255) : (string) $photo['alt'];
            if ((int) $photo['sort_order'] !== $order || (string) $photo['alt'] !== $alt) {
                Db::exec('UPDATE villa_photos SET sort_order = ?, alt = ? WHERE id = ?', [$order, $alt, (int) $photo['id']]);
                $changes[(int) $photo['id']] = ['position' => $i + 1, 'alt' => $alt];
            }
        }
    });
    if ($changes !== []) {
        Audit::log('villa_photos_updated', 'villa', (int) $villa['id'], ['photos' => $changes]);
    }
    return admin_back(admin_villa_url($villa, 'photos'), $changes === [] ? 'No changes to save.' : 'Photo order and descriptions saved.');
}

function admin_villa_photo_delete(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $back = admin_villa_url($villa, 'photos');
    $photo = Db::one('SELECT * FROM villa_photos WHERE id = ? AND villa_id = ?', [(int) ($params['photoId'] ?? 0), (int) $villa['id']]);
    if ($photo === null) {
        return admin_back($back, 'That photo no longer exists.', 'error');
    }
    foreach ([1, 2, 3] as $n) {
        if ($villa['img_slug_' . $n] . '.jpg' === $photo['filename']) {
            return admin_back($back, "This photo is home page image $n. Make a different photo home page image $n first.", 'error');
        }
    }
    Db::exec('DELETE FROM villa_photos WHERE id = ?', [(int) $photo['id']]);
    Uploads::deleteImage(villa_photo_dir($villa), (string) $photo['filename'], array_map('intval', (array) Config::get('photos.widths')));
    Audit::log('villa_photo_deleted', 'villa_photo', (int) $photo['id'], ['villa_id' => (int) $villa['id'], 'file' => $photo['filename']]);
    return admin_back($back, 'Photo deleted.');
}

/**
 * Makes a photo home page image 1, 2 or 3 (the three photos on the villa's card on the home page).
 * If the photo already holds another slot, the two slots swap, so the three always stay different photos.
 * Stored as villas.img_slug_N: the file name without ".jpg".
 */
function admin_villa_photo_home(Request $request, array $params): Response
{
    $villa = admin_villa($params);
    if ($villa === null) {
        return Response::notFound();
    }
    $back = admin_villa_url($villa, 'photos');
    $photo = Db::one('SELECT * FROM villa_photos WHERE id = ? AND villa_id = ?', [(int) ($params['photoId'] ?? 0), (int) $villa['id']]);
    $slot = (int) $request->input('slot');
    if ($photo === null || !in_array($slot, [1, 2, 3], true)) {
        return admin_back($back, 'That photo no longer exists.', 'error');
    }
    $name = preg_replace('/\.jpg$/', '', (string) $photo['filename']);
    $current = [1 => (string) $villa['img_slug_1'], 2 => (string) $villa['img_slug_2'], 3 => (string) $villa['img_slug_3']];
    if ($current[$slot] === $name) {
        return admin_back($back, "That photo is already home page image $slot.");
    }

    $new = $current;
    $from = array_search($name, $current, true);
    if ($from !== false) {
        $new[$from] = $current[$slot];   // swap
    }
    $new[$slot] = $name;

    $changes = [];
    foreach ($new as $n => $value) {
        if ($value !== $current[$n]) {
            $changes['img_slug_' . $n] = ['from' => $current[$n], 'to' => $value];
        }
    }
    $set = implode(', ', array_map(static fn (string $f): string => "`$f` = ?", array_keys($changes)));
    Db::exec("UPDATE villas SET $set WHERE id = ?", [...array_column($changes, 'to'), (int) $villa['id']]);
    Audit::log('villa_updated', 'villa', (int) $villa['id'], $changes);
    return admin_back($back, $from !== false
        ? "Home page images $from and $slot swapped."
        : "That photo is now home page image $slot.");
}
