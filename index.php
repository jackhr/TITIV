<?php
$title = "Titi Vacation Homes";
$page = "index";
$description = "Explore the charm of Antigua's southern hideaways with Titi Vacation Homes. Immerse yourself in a personal Caribbean experience through our collection of five cozy villas nestled in the laid-back ambiance of Falmouth, Picadilly, and English Harbour. Your gateway to relaxation and tranquility awaits.";
include_once 'includes/header.php';

if ($prod) {
    $villas_query = "SELECT * FROM villas;";
    $result = mysqli_query($con, $villas_query);
    $villas = [];
    
    while($villa = mysqli_fetch_assoc($result)) $villas[$villa['slug']] = $villa;
} else {
    include_once 'includes/fake_villas.php';
}
?>
    <div id="video-container">
        <video autoplay loop playsinline muted>
            <source src="/assets/videos/intro-video.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    <div id="villas">
        <h1>Titi Vacation Homes</h1>
        <p>Discover the charm of Antigua's southern hideaways with "Titi Vacation Homes," your gateway to an authentic Caribbean experience. Our collection features five cozy villas, nestled in the laid-back ambiance of Falmouth, Picadilly, and English Harbour.</p>
        <div class="levy-notice">
            <h2>Important &ndash; Antigua &amp; Barbuda Tourism Guest Levy</h2>
            <p>Please be advised that a mandatory Tourism Guest Levy of US$5 per person, per night applies to all guests aged 6 years and older, in accordance with Antigua and Barbuda's Tourism Guest Levy requirements.</p>
            <p>Children aged 5 years and under are exempt.</p>
            <p>The levy is charged separately from the accommodation rate and is payable in addition to your booking total.</p>
        </div>
        <div id="villas-container">
            <?php
            foreach($villas as $slug => $villa) {
                $guests = $villa['guests'];
                $beds = $villa['beds'];
                $baths = $villa['baths'];
                $booking_dot_com_link = $villa['booking_dot_com_link'];
                $air_bnb_link = $villa['air_bnb_link'];
                $slug = $prod ? $slug : $villa['slug'];

                $g_s = $guests == 1 ? '' : 's';
                $be_s = $beds == 1 ? '' : 's';
                $ba_s = $baths == 1 ? '' : 's';
            ?>

                <div class="villa">
                    <h2 class="villa-title"><?php echo $villa['name']?></h2>
                    <div class="villa-img">
                        <div  class="villa-img-arrow prev disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </div>
                        <div class="villa-img-inner">
                            <?php
                            echo "
                            <img data-idx='0' src='assets/villas/$slug/compressed/1500px/{$villa['img_slug_1']}.jpg' class='active' />
                            <img data-idx='1' src='assets/villas/$slug/compressed/1500px/{$villa['img_slug_2']}.jpg' />
                            <img data-idx='2' src='assets/villas/$slug/compressed/1500px/{$villa['img_slug_3']}.jpg' />
                            ";
                            ?>
                        </div>
                        <div class="villa-img-arrow next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </div>
                    </div>
                    <div class="villa-body">
                        <div class="villa-icon-pair">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <span><?php echo "$guests Guest$g_s"; ?></span>
                        </div>
                        <div class="villa-icon-pair">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bed-double"><path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M12 4v6"/><path d="M2 18h20"/></svg>
                            <span><?php echo "$beds Bed$be_s"; ?></span>
                        </div>
                        <div class="villa-icon-pair">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shower-head"><path d="m4 4 2.5 2.5"/><path d="M13.5 6.5a4.95 4.95 0 0 0-7 7"/><path d="M15 5 5 15"/><path d="M14 17v.01"/><path d="M10 16v.01"/><path d="M13 13v.01"/><path d="M16 10v.01"/><path d="M11 20v.01"/><path d="M17 14v.01"/><path d="M20 11v.01"/></svg>
                            <span><?php echo "$baths Bath$ba_s"; ?></span>
                        </div>
                    </div>
                    <div class="villa-footer">
                        <!-- <div class="booking-btns">
                            <?php // if (!is_null($booking_dot_com_link)) { ?>
                                <a href="<?php // echo $booking_dot_com_link; ?>" class="booking-btn booking-dot-com">
                                    <img src="https://iconape.com/wp-content/png_logo_vector/booking-com.png" alt="Booking.com logo">
                                    <span>Booking.com</span>
                                </a>
                            <?php // } ?>
                            <?php // if (!is_null($air_bnb_link)) { ?>
                            <a href="<?php // echo $air_bnb_link; ?>" class="booking-btn airbnb">
                                <img src="https://i.pinimg.com/originals/5e/10/d7/5e10d70b73f61c76194ef63da8f5c22a.png" alt="Airbnb logo">
                                <span>Airbnb</span>
                            </a>
                            <?php // } ?>
                        </div> -->
                        <div class="book-now-container">
                            <a href="https://direct-book.com/properties/TitiVacationHomesdirect" target="_blank" class="main-btn">Book Now</a>
                        </div>
                        <a href="show.php?villa=<?php echo $villa['name']; ?>" class="main-btn details">Details</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <script>

        const STATE = {
            currentSlide: 0,
            panelWidth: 420
        }

        let currentSlide = 0;
        const slides = $('.slide');

        setInterval(() => {
            STATE.currentSlide = (STATE.currentSlide + 1) % slides.length;
            slides.removeClass('active');
            $(slides[STATE.currentSlide]).addClass('active');
        }, 5000);

        // This function hides all $('.booking-btns') unless the click was on a $('.book-now-container') or within a $('.booking-btns')
        $(document).on('click', function(e) {
            if ($(e.target).closest('.book-now-container').length) {
                $('.booking-btns').removeClass('show');
                $(e.target).closest('.villa-footer').find('.booking-btns').toggleClass('show');
            } else if (!$(e.target).closest('.book-now-container').length) {
                $('.booking-btns').removeClass('show');
            }
        });

        $(".villa-img-arrow").off('click').on('click', function() {
            if ($(this).hasClass('disabled')) return;
            const carousel = $(this).siblings('.villa-img-inner');
            const activeImg = carousel.find('img.active');
            
            if ($(this).hasClass('next')) {
                const factor = activeImg.data('idx') * STATE.panelWidth;
                if (activeImg.next().length) {
                    activeImg.next().addClass('active');
                    activeImg.removeClass('active');
                }
                if (!activeImg.next().next().length) {
                    $(this).addClass('disabled');
                }
                carousel.css('transform', `translateX(${(factor + STATE.panelWidth) * -1}px)`);
                $(this).siblings('.prev').removeClass('disabled');
            } else {
                const factor = (activeImg.data('idx') - 1) * STATE.panelWidth;
                if (activeImg.prev().length) {
                    activeImg.prev().addClass('active');
                    activeImg.removeClass('active');
                }
                if (!activeImg.prev().prev().length) {
                    $(this).addClass('disabled');
                }
                carousel.css('transform', `translateX(${factor * -1}px)`);
                $(this).siblings('.next').removeClass('disabled');
            }
        });
    </script>
<?php include_once 'includes/footer.php' ?>