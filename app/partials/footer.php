<footer>
    <div class="section-inner-wrap">
        <a href="/" class="logo-link">
            <img src="<?= e(asset('img/logos/TITIV-NewLogo.png')) ?>" alt="Logo">
        </a>
        <p>Falmouth Harbour<br>St Paul's, Antigua</p>
        <p>Mon-Sat: 08:00 - 17:00 &nbsp; &bull; &nbsp; Sunday: 08:00 - 13:00</p>
        <p class="tel"><a href="tel:+1 (268) 764-6860">+1 (268) 764-6860</a> &nbsp; &bull; &nbsp; VHF #68 &nbsp; &bull; &nbsp; <a href="mailto:titirentals268@gmail.com">titirentals268@gmail.com</a></p>
        <nav>
            <a class="<?php if ($page == 'index') echo 'current' ?>" href="/"><span>Home</span></a>
            <span class="nav-pipe">|</span>
            <div class="custom-dropdown">
                <span class="villa-toggle <?php if ($page == 'show') echo 'current' ?>">Villas</span>
                <div class="dropdown-content hidden">
                    <?php foreach (villa_nav() as $v) { ?>
                        <a class='dropdown-item' href='/villas/<?= e(rawurlencode($v['url_slug'])) ?>'><?= e($v['name']) ?></a>
                    <?php } ?>
                </div>
            </div>
            <span class="nav-pipe">|</span>
            <a class="<?php if ($page == 'tito') echo 'current' ?>" href="/tito"><span>TITO 2 Charters</span></a>
            <span class="nav-pipe">|</span>
            <a target="_blank" href="http://www.titirentacarantigua.com"><span>Car Rentals</span></a>
            <span class="nav-pipe">|</span>
            <a class="<?php if ($page == 'information') echo 'current' ?>" href="/faq"><span>Info & FAQ</span></a>
            <span class="nav-pipe">|</span>
            <a class="<?php if ($page == 'contact') echo 'current' ?>" href="/contact"><span>Contact</span></a>
        </nav>
        <p class="smallprint copyright">&copy; <?= e(date('Y')) ?> Titi Rent-a-Car</p>
    </div>
</footer>

</body>
</html>
