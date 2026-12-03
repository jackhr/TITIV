<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;
use Core\Request;
use Core\Response;
use Core\Router;
use Core\View;

/*
 * URL => page. Page templates live in app/pages/.
 */

return static function (Router $router): void {
    $router->get('/', static fn (): Response => View::page('home', ['villas' => villas_all()]));

    $router->get('/villas/{slug}', static function (Request $request, array $params): Response {
        $villa = villa_by_url_slug($params['slug']);
        if ($villa === null) {
            return Response::notFound();
        }
        $amenities = villa_amenity_groups((int) $villa['id']);
        return View::page('villa', [
            'villa' => $villa,
            'stays' => villa_minimum_stays((int) $villa['id']),
            'amenityGroups' => $amenities['groups'],
            'amenityCount' => $amenities['count'],
            'photos' => villa_photos((int) $villa['id']),
        ]);
    });

    $router->get('/tito', static fn (): Response => View::page('tito'));
    $router->get('/faq', static fn (): Response => View::page('faq'));
    $router->get('/contact', static fn (): Response => View::page('contact'));

    // Old villa URLs: /show.php?villa=Villa%20Ordnance → /villas/villa-ordnance
    $router->get('/show.php', static function (Request $request): Response {
        $slug = villa_url_slug_for_name($request->query('villa'));
        return $slug === null ? Response::notFound() : Response::redirect('/villas/' . rawurlencode($slug), 301);
    });

    // Old media URLs (shared links, image search): /assets/villas/<Slug>/compressed/1500px/x.jpg → /uploads/villas/<Slug>/1500/x.jpg
    $router->get('/assets/villas/{slug}/compressed/{size}/{file}', static function (Request $request, array $p): Response {
        if (!preg_match('/^(1500|2000|3000)px$/', $p['size'])) {
            return Response::notFound();
        }
        return Response::redirect(upload('villas/' . $p['slug'] . '/' . substr($p['size'], 0, -2) . '/' . $p['file']), 301);
    });
    $router->get('/assets/villas/{slug}/original/{file}', static fn (Request $r, array $p): Response
        => Response::redirect(upload('villas/' . $p['slug'] . '/original/' . $p['file']), 301));
    $router->get('/assets/tito/{file}', static fn (Request $r, array $p): Response => Response::redirect(
        str_starts_with($p['file'], 'tito-2-logo') ? asset('img/tito/' . $p['file']) : upload('tito/' . $p['file']),
        301
    ));
    $router->get('/assets/videos/{file}', static fn (Request $r, array $p): Response => Response::redirect(upload('media/' . $p['file']), 301));
    $router->get('/assets/logos/{file}', static fn (Request $r, array $p): Response => Response::redirect(asset('img/logos/' . $p['file']), 301));
    $router->get('/assets/icons/{file}', static fn (Request $r, array $p): Response => Response::redirect(asset('img/icons/' . $p['file']), 301));

    // The admin portal at /admin, defined in app/admin/.
    (require __DIR__ . '/admin/routes.php')(new AdminRoutes($router));
};
