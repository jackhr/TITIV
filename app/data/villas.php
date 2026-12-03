<?php

declare(strict_types=1);

use Core\Db;

/*
 * Queries for this site's villa tables. Every value goes through a prepared statement.
 * (The amenity tables are spelt "ammenities" in the database; the code keeps that spelling.)
 */

/** @return list<array<string, mixed>> */
function villas_all(): array
{
    return Db::all('SELECT * FROM villas ORDER BY id');
}

/** Name + URL slug of every villa, for the menus. @return list<array{name: string, url_slug: string}> */
function villa_nav(): array
{
    static $nav = null;
    return $nav ??= Db::all('SELECT name, url_slug FROM villas ORDER BY id');
}

/** @return array<string, mixed>|null */
function villa_by_url_slug(string $urlSlug): ?array
{
    return Db::one('SELECT * FROM villas WHERE url_slug = ?', [$urlSlug]);
}

/** @return array<string, mixed>|null */
function villa_by_id(int $id): ?array
{
    return Db::one('SELECT * FROM villas WHERE id = ?', [$id]);
}

/** For the old /show.php?villa=<Name> links. */
function villa_url_slug_for_name(string $name): ?string
{
    if ($name === '') {
        return null;
    }
    $slug = Db::value('SELECT url_slug FROM villas WHERE name = ?', [$name]);
    return is_string($slug) && $slug !== '' ? $slug : null;
}

/** @return list<array<string, mixed>> */
function villa_minimum_stays(int $villaId): array
{
    return Db::all('SELECT * FROM minimum_stays WHERE villa_id = ? ORDER BY date_order ASC', [$villaId]);
}

/** @return list<array<string, mixed>> */
function villa_photos(int $villaId): array
{
    return Db::all('SELECT * FROM villa_photos WHERE villa_id = ? ORDER BY sort_order, id', [$villaId]);
}

/**
 * A villa's amenities grouped by type: types sorted by name, with "Not Included" always last.
 * @return array{groups: list<array{name: string, ammenities: list<array<string, mixed>>}>, count: int}
 */
function villa_amenity_groups(int $villaId): array
{
    $rows = Db::all(
        'SELECT ammenities.id, ammenities.name, ammenities.type_id
           FROM ammenities JOIN villas_ammenities ON ammenities.id = villas_ammenities.ammenity_id
          WHERE villas_ammenities.villa_id = ?',
        [$villaId]
    );
    $types = array_column(Db::all('SELECT id, name FROM ammenity_types'), 'name', 'id');

    $byId = [];
    foreach ($rows as $row) {
        $byId[$row['id']] = $row;
    }

    $groups = [];
    $notIncluded = [];
    foreach ($byId as $amenity) {
        $typeName = (string) ($types[$amenity['type_id']] ?? '');
        if ($typeName === 'Not Included') {
            $notIncluded[$amenity['type_id']]['name'] = $typeName;
            $notIncluded[$amenity['type_id']]['ammenities'][] = $amenity;
        } else {
            $groups[$amenity['type_id']]['name'] = $typeName;
            $groups[$amenity['type_id']]['ammenities'][] = $amenity;
        }
    }
    usort($groups, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

    return ['groups' => array_values(array_merge($groups, $notIncluded)), 'count' => count($byId)];
}

/** Amenities grouped by type for the admin checkboxes. @return list<array{id: int, name: string, ammenities: list<array<string, mixed>>}> */
function amenities_by_type(): array
{
    $types = Db::all('SELECT id, name FROM ammenity_types ORDER BY name');
    $amenities = Db::all('SELECT id, name, type_id FROM ammenities ORDER BY name');
    $grouped = [];
    foreach ($types as $type) {
        $grouped[(int) $type['id']] = ['id' => (int) $type['id'], 'name' => (string) $type['name'], 'ammenities' => []];
    }
    foreach ($amenities as $amenity) {
        if (isset($grouped[(int) $amenity['type_id']])) {
            $grouped[(int) $amenity['type_id']]['ammenities'][] = $amenity;
        }
    }
    return array_values($grouped);
}

/** The folder that holds a villa's photos (villas.slug, e.g. "Villa_Ordnance"). */
function villa_photo_dir(array $villa): string
{
    $slug = (string) $villa['slug'];
    if (!preg_match('/^[A-Za-z0-9_-]+$/', $slug)) {
        throw new RuntimeException('Unexpected villa photo folder name');
    }
    return BASE_PATH . '/public/uploads/villas/' . $slug;
}
