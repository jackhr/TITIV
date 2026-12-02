<?php

/*
 * Old URL => new URL. Each is a permanent (301) redirect; any query string is kept.
 * /show.php?villa=<Name> needs a database lookup, so it lives in app/routes.php instead.
 */

return [
    '/index.php' => '/',
    '/tito.php' => '/tito',
    '/faq.php' => '/faq',
    '/contact.php' => '/contact',
];
