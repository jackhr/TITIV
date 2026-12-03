<?php
/*
 * Page header: <head>, logo and the main menu. Each page sets $page, $title and $description
 * (and $path, its own URL) before including this file.
 */
$description = $description ?? "Explore the charm of Antigua's southern hideaways with Titi Vacation Homes. Immerse yourself in a personal Caribbean experience through our collection of five cozy villas nestled in the laid-back ambiance of Falmouth, Picadilly, and English Harbour. Your gateway to relaxation and tranquility awaits.";
$path = $path ?? null; // null = no canonical tag (e.g. the 404 page)
$menuVillas = villa_nav();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <meta name="keywords" content="villa rentals, luxury villas, vacation homes, holiday rentals, travel, caribbean rentals, antigua, antigua and barbuda, antigua rentals, titi-rent-a-car, titi">
	<meta name="description" content="<?= e($description) ?>">
    <meta property="og:title" content="Titi Vacation Homes">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:image" content="<?= e(url(upload('villas/Villa_Ordnance/1500/AIR02-TITI-VillaOrdnance-Air1-2609JMR63954.jpg'))) ?>">
    <meta property="og:url" content="<?= e(url($path ?? '/')) ?>">
	<title><?= e($title) ?></title>
<?php if ($path !== null) { ?>
    <link rel="canonical" href="<?= e(url($path)) ?>">
<?php } ?>
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
	<link type="text/css" rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
</head>
<body id="<?= e($page) ?>-page">

	<header>
		<div class="section-inner-wrap">
			<a href="/" class="logo-link">
                <?php if ($page == 'tito') { ?>
                <img class="tito-nav-logo" src="<?= e(asset('img/tito/tito-2-logo-white.png')) ?>" alt="TITO 2 Boat Charters">
                <?php } else { ?>
                <img src="<?= e(asset('img/logos/TITIV-NewLogo.png')) ?>" alt="Logo">
                <?php } ?>
            </a>
            <?php for ($i = 0; $i < 2; $i++) { ?>
                <nav <?php if ($i == 1) { ?>id="mobile-nav"<?php } ?>>
                    <?php if ($i == 1) { ?>
                        <div id="nav-close">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x">
                                <path d="M18 6 6 18"/>
                                <path d="m6 6 12 12"/>
                            </svg>
                        </div>
                    <?php } ?>
                    <a class="<?php if ($page == 'index') echo 'current' ?>" href="/"><span>Home</span></a>
                    <span class="nav-pipe">|</span>
                    <div class="custom-dropdown">
                        <span class="villa-toggle <?php if ($page == 'show') echo 'current' ?>">Villas</span>
                        <div class="dropdown-content hidden">
                            <?php foreach ($menuVillas as $v) { ?>
                                <a class='dropdown-item' href='/villas/<?= e(rawurlencode($v['url_slug'])) ?>'><span><?= e($v['name']) ?></span></a>
                            <?php } ?>
                        </div>
                    </div>
                    <span class="nav-pipe">|</span>
                    <a class="<?php if ($page == 'tito') echo 'current' ?>" href="/tito"><span>TITO 2 Charters</span></a>
                    <span class="nav-pipe">|</span>
                    <a target="_blank" href="http://www.titirentacarantigua.com/"><span>Car Rentals</span></a>
                    <span class="nav-pipe">|</span>
                    <a class="<?php if ($page == 'information') echo 'current' ?>" href="/faq"><span>Info & FAQ</span></a>
                    <span class="nav-pipe">|</span>
                    <a class="<?php if ($page == 'contact') echo 'current' ?>" href="/contact"><span>Contact</span></a>
                </nav>
            <?php } ?>
			<a id="mobile-menu"><img src="<?= e(asset('img/icons/menu.png')) ?>" width="40" height="28" /></a>
		</div>
	</header>
