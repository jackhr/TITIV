<?php
$page = 'tito';
$title = 'TITO 2 Yacht Charters | Antigua';
$description = 'Explore Antigua aboard TITO 2, a 45-foot Sea Ray offering private day charters, sunset cruises, Barbuda trips, and overnight escapes.';
$path = '/tito';
include __DIR__ . '/../partials/header.php';
?>

<main id="tito-page-content">
    <section class="tito-hero" aria-label="TITO 2 yacht charter in Antigua">
        <video class="tito-hero-video" autoplay muted loop playsinline preload="metadata" poster="<?= e(upload('tito/tito-anchor.jpg')) ?>">
            <source src="<?= e(upload('tito/tito2-hero.mp4')) ?>" type="video/mp4">
        </video>
        <div class="tito-hero-shade"></div>
        <div class="tito-hero-copy">
            <p class="tito-eyebrow">Antigua &amp; Barbuda &middot; Private Yacht Charters</p>
            <h1>TITO 2</h1>
            <p class="tito-hero-subtitle">Sail Beyond Ordinary. Experience Extraordinary.</p>
            <p class="tito-hero-text">Discover Antigua's turquoise waters and hidden coves aboard TITO 2, your private luxury escape.</p>
            <a class="tito-button" href="mailto:titirentals268@gmail.com?subject=TITO%202%20Charter%20Enquiry">Reserve your private charter</a>
        </div>
        <div class="tito-hero-caption">45-ft Sea Ray Sundancer &nbsp; / &nbsp; Exclusive private charters</div>
    </section>

    <section class="tito-intro">
        <div class="tito-intro-copy">
            <p class="tito-eyebrow">Meet TITO 2</p>
            <h2>Sail Beyond Ordinary. Experience Extraordinary.</h2>
            <p>Step aboard TITO 2, a 45-foot Sea Ray Sundancer designed for unforgettable days on the Caribbean Sea. Cruise along Antigua's stunning coastline, discover secluded coves, dive into crystal-clear waters, and soak up the sunshine in comfort and style.</p>
            <p>Whether you're seeking a peaceful escape or a day of adventure, let TITO 2 turn your time on the water into an experience worth remembering.</p>
        </div>
        <div class="tito-specs" aria-label="TITO 2 yacht specifications">
            <div class="tito-specs-heading">
                <span>THE VESSEL</span>
                <h3>Details at a glance</h3>
            </div>
            <div class="tito-specs-grid">
                <div class="tito-spec-item"><strong>45 <small>ft</small></strong><span>Sea Ray Sundancer</span></div>
                <div class="tito-spec-item"><strong>2005</strong><span>Classic cruiser</span></div>
                <div class="tito-spec-item"><strong>2</strong><span>Bedrooms</span></div>
                <div class="tito-spec-item"><strong>2</strong><span>Bathrooms</span></div>
            </div>
            <p class="tito-specs-engine">Twin inboard 420 Sundancer engines</p>
        </div>
    </section>

    <section class="tito-gallery tito-gallery--reverse" aria-label="Guests enjoying a TITO 2 charter">
        <img src="<?= e(upload('tito/tito-gallery-air126.jpg')) ?>" alt="Aerial view of TITO 2 cruising in Antigua" loading="lazy">
        <img src="<?= e(upload('tito/tito-interior.jpg')) ?>" alt="Interior lounge aboard TITO 2" loading="lazy">
        <img src="<?= e(upload('tito/tito-gallery-ext120.jpg')) ?>" alt="TITO 2 at anchor in Antigua" loading="lazy">
    </section>

    <section class="tito-charters">
        <div class="tito-section-heading">
            <p class="tito-eyebrow">Choose your escape</p>
            <h2>Time well spent at sea.</h2>
        </div>
        <div class="tito-charter-list">
            <article><span>01</span>
                <div>
                    <h3>Four-hour charter</h3>
                    <p>A half-day on the water with drinks, light bites, towels, and snorkeling gear.</p>
                </div>
            </article>
            <article><span>02</span>
                <div>
                    <h3>Six-hour charter</h3>
                    <p>More time to swim, snorkel, and explore, with drinks, snacks, and a freshly prepared meal.</p>
                </div>
            </article>
            <article><span>03</span>
                <div>
                    <h3>Sunset cruise</h3>
                    <p>Golden-hour views, complimentary drinks, and light bites along Antigua's coast.</p>
                </div>
            </article>
            <article><span>04</span>
                <div>
                    <h3>Barbuda lunch cruise</h3>
                    <p>A full-day escape to Barbuda, with refreshments aboard and lunch on the island.</p>
                </div>
            </article>
            <article><span>05</span>
                <div>
                    <h3>Private charters to other Caribbean islands</h3>
                    <p>Create a private island-hopping itinerary beyond Antigua, planned around you.</p>
                </div>
            </article>
            <article><span>06</span>
                <div>
                    <h3>Private overnight cruise</h3>
                    <p>Stay aboard overnight and fall asleep beneath the Caribbean stars.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="tito-gallery" aria-label="TITO 2 yacht photographs">
        <img src="<?= e(upload('tito/tito-underway.jpg')) ?>" alt="TITO 2 cruising along Antigua's coastline" loading="lazy">
        <img src="<?= e(upload('tito/tito-anchor.jpg')) ?>" alt="TITO 2 anchored in clear Caribbean water" loading="lazy">
        <img src="<?= e(upload('tito/tito-gallery-cabin.jpg')) ?>" alt="Interior cabin aboard TITO 2" loading="lazy">
    </section>

    <section class="tito-strip" aria-label="More photographs of TITO 2">
        <img src="<?= e(upload('tito/tito-guest-cabin.jpg')) ?>" alt="Guest cabin aboard TITO 2" loading="lazy">
        <img src="<?= e(upload('tito/tito-anchor-beach.jpg')) ?>" alt="TITO 2 anchored off a beach in Antigua" loading="lazy">
        <img src="<?= e(upload('tito/tito-galley.jpg')) ?>" alt="Galley kitchen aboard TITO 2" loading="lazy">
        <img src="<?= e(upload('tito/tito-anchor-bow.jpg')) ?>" alt="TITO 2 at anchor in turquoise water" loading="lazy">
    </section>

    <section class="tito-contact">
        <p class="tito-eyebrow">Your day on the water starts here</p>
        <h2>Your Private Caribbean Escape Awaits.</h2>
        <p>From secluded Caribbean coves to unforgettable days cruising Antigua's turquoise waters, your private TITO 2 experience begins with a vision. Tell us what you have in mind, and let our charter team help bring your perfect day at sea to life.</p>
        <div class="tito-contact-actions">
            <a class="tito-button" href="mailto:titirentals268@gmail.com?subject=TITO%202%20Charter%20Enquiry">Reserve your private charter</a>
        </div>
        <p>Contact our charter team at <a class="tito-phone" href="tel:+12684646419">+1 268 464 6419</a> to begin planning your escape.</p>
        <p class="tito-brochure-intro">Discover your possibilities in our charter brochure.</p>
        <a class="tito-brochure" href="<?= e(upload('tito/tito-2-charter-brochure.pdf')) ?>" target="_blank" rel="noopener">View the charter brochure (PDF)</a>
    </section>
</main>

<?php include __DIR__ . '/../partials/footer.php'; ?>