// Titi Vacation Homes — all site behaviour, plain JavaScript (no libraries).
// Loaded with "defer" on every page, so the page's HTML is ready when this runs.
(function () {
    'use strict';

    var html = document.documentElement;
    var page = document.body.id; // index-page, show-page, information-page, tito-page, contact-page

    function all(selector, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(selector));
    }

    function on(selector, type, handler) {
        all(selector).forEach(function (el) {
            el.addEventListener(type, handler);
        });
    }

    // ---- Header: villa menu dropdowns and the mobile menu (every page) -------------------------

    document.addEventListener('click', function (e) {
        var target = e.target;
        if (target.classList && target.classList.contains('villa-toggle')) {
            all('.dropdown-content').forEach(function (d) { d.classList.add('hidden'); });
            var dropdown = target.parentElement.querySelector(':scope > .dropdown-content');
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
            return;
        }
        if (!(target.closest && target.closest('.dropdown-content'))) {
            all('.dropdown-content').forEach(function (d) { d.classList.add('hidden'); });
        }
    });

    on('#mobile-menu', 'click', function () {
        all('header nav').forEach(function (n) { n.classList.add('showing'); });
        html.classList.add('viewing-mobile-nav');
    });

    on('#nav-close', 'click', function () {
        all('header nav').forEach(function (n) { n.classList.remove('showing'); });
        html.classList.remove('viewing-mobile-nav');
    });

    // ---- Home page -----------------------------------------------------------------------------

    if (page === 'index-page') {
        var STATE = { currentSlide: 0, panelWidth: 420 };

        var slides = all('.slide');
        if (slides.length) {
            setInterval(function () {
                STATE.currentSlide = (STATE.currentSlide + 1) % slides.length;
                slides.forEach(function (s) { s.classList.remove('active'); });
                slides[STATE.currentSlide].classList.add('active');
            }, 5000);
        }

        // Booking buttons: open the clicked villa's list, close all others; close on any outside click.
        document.addEventListener('click', function (e) {
            var container = e.target.closest && e.target.closest('.book-now-container');
            all('.booking-btns').forEach(function (b) { b.classList.remove('show'); });
            if (container) {
                var footer = container.closest('.villa-footer');
                var buttons = footer && footer.querySelector('.booking-btns');
                if (buttons) {
                    buttons.classList.toggle('show');
                }
            }
        });

        // Villa card image slider.
        on('#villas .villa-img-arrow', 'click', function () {
            var arrow = this;
            if (arrow.classList.contains('disabled')) return;
            var carousel = arrow.parentElement.querySelector(':scope > .villa-img-inner');
            var activeImg = carousel.querySelector('img.active');
            var idx = Number(activeImg.getAttribute('data-idx'));
            var factor;

            if (arrow.classList.contains('next')) {
                factor = idx * STATE.panelWidth;
                var next = activeImg.nextElementSibling;
                if (next) {
                    next.classList.add('active');
                    activeImg.classList.remove('active');
                }
                if (!(next && next.nextElementSibling)) {
                    arrow.classList.add('disabled');
                }
                carousel.style.transform = 'translateX(' + ((factor + STATE.panelWidth) * -1) + 'px)';
                var prevArrow = arrow.parentElement.querySelector(':scope > .prev');
                if (prevArrow) prevArrow.classList.remove('disabled');
            } else {
                factor = (idx - 1) * STATE.panelWidth;
                var prev = activeImg.previousElementSibling;
                if (prev) {
                    prev.classList.add('active');
                    activeImg.classList.remove('active');
                }
                if (!(prev && prev.previousElementSibling)) {
                    arrow.classList.add('disabled');
                }
                carousel.style.transform = 'translateX(' + (factor * -1) + 'px)';
                var nextArrow = arrow.parentElement.querySelector(':scope > .next');
                if (nextArrow) nextArrow.classList.remove('disabled');
            }
        });
    }

    // ---- FAQ page --------------------------------------------------------------------------------

    on('.question', 'click', function () {
        this.classList.toggle('showing');
    });

    // ---- Villa page ------------------------------------------------------------------------------

    if (page === 'show-page') {
        var gallery = document.getElementById('image-gallery');
        var carouselBox = document.getElementById('show-carousel-container');

        on('.villa-icon-pair.share', 'click', function () {
            all('.share.modal').forEach(function (m) { m.classList.add('show'); });
        });

        on('.all-ammenities', 'click', function () {
            all('.ammenities.modal').forEach(function (m) { m.classList.add('show'); });
            html.classList.add('viewing-ammenities');
        });

        on('.pricing h2', 'click', function () {
            var test = document.getElementById('test');
            if (test) test.style.display = test.style.display === 'none' ? '' : 'none';
        });

        on('#image-gallery .close', 'click', function () {
            html.classList.remove('viewing');
        });

        on('.modal-close', 'click', function () {
            this.closest('.modal').classList.remove('show');
            html.classList.remove('viewing-ammenities');
        });

        on('.modal', 'click', function (e) {
            if (e.target.classList.contains('modal')) {
                this.classList.remove('show');
                html.classList.remove('viewing-ammenities');
            }
        });

        on('.share-btn.copy', 'click', function () {
            var button = this;
            var link = button.getAttribute('data-link');
            var label = button.querySelector('span');
            var done = function () {
                label.textContent = 'Copied!';
                setTimeout(function () { label.textContent = 'Copy Link'; }, 1000);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(link).then(done, done);
            } else {
                var temp = document.createElement('input');
                document.body.appendChild(temp);
                temp.value = link;
                temp.select();
                document.execCommand('copy');
                temp.remove();
                done();
            }
        });

        var galleryItems = function () { return all('#image-gallery .gallery-img-container'); };

        var updateCurrentImgNum = function () {
            var active = gallery.querySelector('.gallery-img-container.active');
            var counter = document.querySelector('#current-img-num span');
            if (active && counter) counter.textContent = Number(active.getAttribute('data-idx')) + 1;
        };

        var showInGallery = function (idx) {
            var items = galleryItems();
            items.forEach(function (i) { i.classList.remove('active'); });
            if (items[idx]) items[idx].classList.add('active');
            html.classList.add('viewing');
            updateCurrentImgNum();
        };

        on('#carousel-img-count', 'click', function () {
            var middle = carouselBox.querySelector('.show-carousel-img.middle img');
            showInGallery(middle ? Number(middle.getAttribute('data-idx')) : 0);
        });

        on('.show-carousel-img', 'click', function () {
            showInGallery(Number(this.querySelector('img').getAttribute('data-idx')));
        });

        on('#image-gallery .villa-img-arrow', 'click', function () {
            if (gallery.classList.contains('sliding')) return;
            gallery.classList.add('sliding');
            var items = galleryItems();
            var active = gallery.querySelector('.gallery-img-container.active');
            var goingNext = this.classList.contains('next');
            var sibling = goingNext ? active.nextElementSibling : active.previousElementSibling;
            if (!(sibling && sibling.classList.contains('gallery-img-container'))) {
                sibling = goingNext ? items[0] : items[items.length - 1];
            }
            active.classList.remove('active');
            sibling.classList.add('active');
            updateCurrentImgNum();
            setTimeout(function () { gallery.classList.remove('sliding'); }, 510);
        });

        // The seven-position photo carousel at the top of the page.
        on('#show-carousel-container .villa-img-arrow', 'click', function () {
            if (carouselBox.classList.contains('sliding')) return;
            carouselBox.classList.add('sliding');
            var goingRight = this.classList.contains('next');
            var positions = ['left_5', 'left_4', 'left_3', 'left_2', 'left', 'middle', 'right', 'right_2', 'right_3', 'right_4', 'right_5'];
            var at = {};
            positions.forEach(function (p) { at[p] = all('#show-carousel-container .' + p); });
            positions.forEach(function (p) { at[p].forEach(function (el) { el.classList.remove(p); }); });

            var add = function (els, classes) {
                els.forEach(function (el) { classes.forEach(function (c) { el.classList.add(c); }); });
            };
            var neighbours = function (els, forward) {
                return els.map(function (el) { return forward ? el.nextElementSibling : el.previousElementSibling; })
                    .filter(function (el) { return el && el.classList.contains('show-carousel-img'); });
            };
            var firstImg = function () { return all('.show-carousel-img').slice(0, 1); };

            if (goingRight) {
                at.left_3.forEach(function (el) { el.classList.remove('active'); });
                add(at.left_2, ['left_3']);
                add(at.left, ['left_2']);
                add(at.middle, ['left']);
                add(at.right, ['middle']);
                add(at.right_2, ['right']);
                add(at.right_3, ['right_2']);
                var after = neighbours(at.right_3, true);
                add(after.length ? after : firstImg(), ['right_3', 'active']);
            } else {
                at.right_3.forEach(function (el) { el.classList.remove('active'); });
                add(at.right_2, ['right_3']);
                add(at.right, ['right_2']);
                add(at.middle, ['right']);
                add(at.left, ['middle']);
                add(at.left_2, ['left']);
                add(at.left_3, ['left_2']);
                var before = neighbours(at.left_3, false);
                // Kept as the original: wraps to the FIRST photo (the last would be more natural).
                add(before.length ? before : firstImg(), ['left_3', 'active']);
            }
            setTimeout(function () { carouselBox.classList.remove('sliding'); }, 760);
        });
    }
})();
