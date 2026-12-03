<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;

/*
 * This site's admin screens, added to the core admin at /admin. Every route registered here
 * requires a logged-in admin and a valid CSRF token on POST (core enforces both).
 */

require __DIR__ . '/villas.php';

return [
    'nav' => [
        'Villas' => '/admin/villas',
    ],
    'routes' => static function (AdminRoutes $admin): void {
        $admin->get('/villas', 'admin_villas_index');
        $admin->get('/villas/{id}', 'admin_villa_edit');
        $admin->post('/villas/{id}', 'admin_villa_update');

        $admin->get('/villas/{id}/amenities', 'admin_villa_amenities');
        $admin->post('/villas/{id}/amenities', 'admin_villa_amenities_update');

        $admin->get('/villas/{id}/stays', 'admin_villa_stays');
        $admin->post('/villas/{id}/stays', 'admin_villa_stay_add');
        $admin->post('/villas/{id}/stays/{stayId}', 'admin_villa_stay_update');
        $admin->post('/villas/{id}/stays/{stayId}/move', 'admin_villa_stay_move');
        $admin->post('/villas/{id}/stays/{stayId}/delete', 'admin_villa_stay_delete');

        $admin->get('/villas/{id}/photos', 'admin_villa_photos');
        $admin->post('/villas/{id}/photos', 'admin_villa_photos_upload');
        $admin->post('/villas/{id}/photos/order', 'admin_villa_photos_save');
        $admin->post('/villas/{id}/photos/{photoId}/delete', 'admin_villa_photo_delete');
    },
];
