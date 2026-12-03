<?php
/**
 * Villa page, /villas/<url_slug>. Data comes from app/routes.php:
 * @var array<string, mixed> $villa
 * @var list<array<string, mixed>> $stays          minimum_stays rows, in date_order
 * @var list<array<string, mixed>> $amenityGroups  [['name' => type, 'ammenities' => [...]], ...]
 * @var int $amenityCount
 * @var list<array<string, mixed>> $photos         villa_photos rows, in sort_order
 */
$title = "Titi Vacation Homes - " . $villa['name'];
$page = "show";
$path = "/villas/" . rawurlencode($villa['url_slug']);
// Some stored text contains HTML entities (e.g. "&amp;"): decode them, then escape as usual.
$description = html_entity_decode((string) $villa['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
$link = url($path);
$photoDir = 'villas/' . $villa['slug'] . '/';
$photoCount = count($photos);
include __DIR__ . '/../partials/header.php';
include __DIR__ . '/../partials/icons.php';
?>

    <div id="show-carousel-container">
        <div id="carousel-img-count">View <?= e($photoCount) ?> photos</div>
        <div  class="villa-img-arrow prev">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </div>
        <?php foreach ($photos as $idx => $photo) {
            $class = '';
            if ($idx == $photoCount - 3) $class = 'active left_3';
            if ($idx == $photoCount - 2) $class = 'active left_2';
            if ($idx == $photoCount - 1) $class = 'active left';
            if ($idx == 0) $class = 'active middle';
            if ($idx == 1) $class = 'active right';
            if ($idx == 2) $class = 'active right_2';
            if ($idx == 3) $class = 'active right_3';
        ?>
                <div class='show-carousel-img <?= e($class) ?>'>
                    <img data-idx='<?= e($idx) ?>' src='<?= e(upload($photoDir . '1500/' . $photo['filename'])) ?>' alt='<?= e($photo['alt']) ?>' />
                </div>
        <?php } ?>
        <div class="villa-img-arrow next">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </div>
    </div>

    <main id="details">
        <div class="header">
            <h1><?= e($villa['name']) ?></h1>
            <div class="sub-header-container">
                <div class="villa-icon-pair">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <a href="<?= e(safe_url($villa['address_link'])) ?>" target="_blank"><?= e($villa['address']) ?></a>
                </div>
                <span>•</span>
                <div class="villa-icon-pair share">
                    <?= $svg_lookup['share'] ?>
                    <span>Share</span>
                </div>
            </div>
        </div>
        <div class="first-four">
            <div class="villa-icon-pair">
                <?= $svg_lookup['guests'] ?>
                <span><?= e($villa['guests']) ?> Guests</span>
            </div>
            <div class="villa-icon-pair">
                <?= $svg_lookup['beds'] ?>
                <span><?= e($villa['bedrooms']) ?> Bedroom<?= $villa['bedrooms'] > 1 ? 's' : '' ?></span>
            </div>
            <div class="villa-icon-pair">
                <?= $svg_lookup['beds'] ?>
                <span><?= e($villa['beds']) ?> Beds</span>
            </div>
            <div class="villa-icon-pair">
                <?= $svg_lookup['baths'] ?>
                <span><?= e($villa['baths']) ?> Bathrooms</span>
            </div>
        </div>
        <div class="all-ammenities">Show All <?= e($amenityCount) ?> Amenities</div>
        <div class="details-separator"></div>
        <div class="policies">
            <h2>Useful Information</h2>
            <ul>
                <?php foreach (explode("<br>", (string) $villa['policies']) as $policy) { ?>
                <li><?= e(html_entity_decode($policy, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?></li>
                <?php } ?>
                <li><strong>Antigua &amp; Barbuda Tourism Guest Levy:</strong> A mandatory Tourism Guest Levy of US$5 per person, per night applies to all guests aged 6 years and older, in accordance with Antigua and Barbuda's Tourism Guest Levy requirements. Children aged 5 years and under are exempt. The levy is charged separately from the accommodation rate and is payable in addition to your booking total.</li>
            </ul>
        </div>
        <div class="details-separator"></div>
        <div class="pricing">
            <h2>Pricing</h2>
            <table>
                <thead>
                    <tr>
                        <th>Dates</th>
                        <th>Cost ($USD)</th>
                        <th>Minimum Stay</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stays as $stay) { ?>
                            <tr>
                                <td><?= e($stay['dates']) ?></td>
                                <td>$<?= e($stay['cost']) ?> p/n</td>
                                <td><?= e($stay['minimum']) ?></td>
                            </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="details-separator"></div>
        <h2 id="test">Book Now</h2>
        <div class="book-now">
            <a target="_blank" href="https://direct-book.com/properties/TitiVacationHomesdirect" class="booking-btn">
                <img src="<?= e(asset('img/icons/little-hotelier.png')) ?>" alt="Little Hotelier logo">
                <span>Little Hotelier</span>
            </a>
        </div>
        <div class="details-separator"></div>
    </main>

    <div id="image-gallery">
        <div class="close gallery-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x">
                <path d="M18 6 6 18"/>
                <path d="m6 6 12 12"/>
            </svg>
        </div>
        <div  class="gallery-btn villa-img-arrow prev">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </div>
        <?php foreach ($photos as $idx => $photo) { ?>
                <div data-idx="<?= e($idx) ?>" class="gallery-img-container <?= $idx == 0 ? 'active' : '' ?>">
                    <img src="<?= e(upload($photoDir . '3000/' . $photo['filename'])) ?>" alt="<?= e($photo['alt']) ?>" />
                </div>
        <?php } ?>
        <div class="gallery-btn villa-img-arrow next">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </div>
        <div id="current-img-num">
            <span>1</span>/<?= e($photoCount) ?>
        </div>
    </div>

    <div class="modal share">
        <div class="modal-content">
            <div class="modal-close"><?= $svg_lookup['close'] ?></div>
            <div class="modal-header">
                <img src="<?= e(upload($photoDir . '1500/' . $villa['img_slug_1'] . '.jpg')) ?>">
                <div>
                    <h1><?= e($villa['name']) ?></h1>
                    <span><?= e($villa['address']) ?></span>
                </div>
            </div>
            <div class="modal-body">
                <div class="share-btn copy" data-link="<?= e($link) ?>">
                    <?= $svg_lookup['copy'] ?>
                    <span>Copy Link</span>
                </div>
                <a class="share-btn email" href="mailto:?subject=<?= e(rawurlencode('Look at This Titi Vacation Rental Villa I Found')) ?>&body=<?= e(rawurlencode($link)) ?>">
                    <?= $svg_lookup['mail'] ?>
                    <span>Email</span>
                </a>
            </div>
        </div>
    </div>

    <div class="modal ammenities">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-close"><?= $svg_lookup['close'] ?></div>
                <h1>All Ammenities (<?= e($amenityCount) ?>)</h1>
            </div>
            <div class="modal-body">
                <?php foreach ($amenityGroups as $type) { ?>
                    <div class='ammenity-type'>
                        <h1><?= e($type['name']) ?></h1>
                        <div class='ammenities-container'>
                            <?php foreach ($type['ammenities'] as $ammenity) { ?>
                                <div class='villa-icon-pair'>
                                    <?= $ammenity_lookup[$ammenity['name']] ?? '' ?>
                                    <span data-id='<?= e($ammenity['id']) ?>'><?= e($ammenity['name']) ?></span>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

<?php include __DIR__ . '/../partials/footer.php' ?>
