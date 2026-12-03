<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;

/*
 * Every URL of the TITIV admin portal at /admin. Each route registered on $admin requires a logged-in admin
 * and a valid CSRF token on POST (core enforces both); only routes marked public: true skip the login check.
 * Handlers: app/admin/<topic>.php. Views: app/admin/views/. Menu: views/layout.php.
 */

require __DIR__ . '/admin.php';
require __DIR__ . '/account.php';
require __DIR__ . '/villas.php';

return static function (AdminRoutes $admin): void {
    // Account screens.
    $admin->get('/login', 'admin_login_form', public: true);
    $admin->post('/login', 'admin_login', public: true);
    $admin->post('/logout', 'admin_logout');
    $admin->get('', 'admin_dashboard');
    $admin->get('/password', 'admin_password_form');
    $admin->post('/password', 'admin_password');
    $admin->get('/users', 'admin_users');
    $admin->post('/users', 'admin_user_add');
    $admin->post('/users/{id}/delete', 'admin_user_delete');
    $admin->get('/audit', 'admin_audit');

    // Villas: details, amenities, minimum stays (pricing) and photos.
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
    $admin->post('/villas/{id}/photos/{photoId}/home', 'admin_villa_photo_home');
};
