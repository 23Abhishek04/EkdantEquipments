
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Ekdant Equipments | EEPL</title>

    <!-- Existing website CSS -->
    <link href="/assets/css/themify-icons.css" rel="stylesheet">
    <link href="/assets/css/flaticon.css" rel="stylesheet">
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/animate.css" rel="stylesheet">
    <link href="/assets/css/owl.carousel.css" rel="stylesheet">
    <link href="/assets/css/owl.theme.css" rel="stylesheet">
    <link href="/assets/css/slick.css" rel="stylesheet">
    <link href="/assets/css/slick-theme.css" rel="stylesheet">
    <link href="/assets/css/swiper.min.css" rel="stylesheet">
    <link href="/assets/css/odometer-theme-default.css" rel="stylesheet">
    <link href="/assets/css/owl.transitions.css" rel="stylesheet">
    <link href="/assets/css/jquery.fancybox.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <link href="/assets/css/eepl-commerce.css" rel="stylesheet">

    <!-- Icons and fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="icon" href="/assets/images/favicon.png" type="image/png">

    <!-- EEPL HEADER CSS -->
    <style>
        :root {
            --eepl-navy: #082b59;
            --eepl-navy-dark: #062448;
            --eepl-orange: #ff6900;
            --eepl-white: #ffffff;
            --eepl-text: #10294b;
        }

        /* Header reset */
        .eepl-header,
        .eepl-header * {
            box-sizing: border-box;
        }

        .eepl-header {
            width: 100%;
            position: relative;
            z-index: 9999;
            background: var(--eepl-white);
            font-family: 'Quicksand', sans-serif;
        }

        .eepl-header a {
            text-decoration: none !important;
        }

        /* TOP WHITE ROW */

        .eepl-header-top {
            width: 100%;
            min-height: 88px;
            background: #fff;
            border-bottom: 1px solid #eeeeee;
        }

        .eepl-header-top-inner {
            max-width: 1500px;
            min-height: 88px;
            margin: auto;
            padding: 10px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        /* LOGO */

        .eepl-header-logo {
            display: flex;
            align-items: center;
            flex: 0 0 285px;
            min-width: 0;
            gap: 10px;
        }

        .eepl-header-logo img {
            width: 52px;
            height: 52px;
            object-fit: contain;
            display: block;
        }

        .eepl-logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }

        .eepl-logo-text strong {
            color: var(--eepl-navy);
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .eepl-logo-text small {
            color: var(--eepl-navy);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* SEARCH */

        .eepl-header-search {
            height: 48px;
            flex: 1;
            max-width: 600px;
            position: relative;
            display: flex;
            border: 1px solid #dddddd;
            border-radius: 10px;
            background: #fff;
            overflow: hidden;
        }

        .eepl-header-search input {
            width: 100%;
            height: 100%;
            padding: 0 18px;
            border: 0 !important;
            outline: none !important;
            box-shadow: none !important;
            color: #222;
            font-size: 15px;
            background: transparent;
        }

        .eepl-header-search button {
            width: 55px;
            min-width: 55px;
            border: 0;
            background: transparent;
            color: var(--eepl-navy);
            font-size: 21px;
            cursor: pointer;
        }

        /* ACCOUNT ACTIONS */

        .eepl-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 27px;
            flex-shrink: 0;
        }

        .eepl-header-actions > a {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #101820;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            position: relative;
        }

        .eepl-header-actions > a > i {
            color: #101820;
            font-size: 24px;
        }

        .eepl-header-actions a:hover {
            color: var(--eepl-orange);
        }

        .eepl-header-actions .eepl-cart-trigger {
            padding-right: 9px;
        }

        .eepl-cart-count {
            position: absolute;
            top: -12px;
            right: -8px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: var(--eepl-orange);
            font-size: 11px;
            font-weight: 800;
        }

        /* NAVIGATION ROW */

        .eepl-header-nav {
            width: 100%;
            min-height: 72px;
            background: var(--eepl-navy);
            position: relative;
        }

        .eepl-header-nav-inner {
            max-width: 1500px;
            min-height: 72px;
            margin: auto;
            padding: 0 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .eepl-main-menu {
            display: flex;
            align-items: stretch;
            gap: 0;
            list-style: none;
            margin: 0;
            padding: 0;
            flex: 1;
        }

        .eepl-main-menu > li {
            position: relative;
            margin: 0;
            padding: 0;
        }

        .eepl-main-menu > li > a {
            min-height: 72px;
            padding: 0 23px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff !important;
            font-size: 15px;
            font-weight: 700;
            text-transform: none;
            white-space: nowrap;
            border-bottom: 4px solid transparent;
            transition: .25s ease;
        }

        .eepl-main-menu > li > a:hover,
        .eepl-main-menu > li.active > a {
            color: #fff !important;
            border-bottom-color: var(--eepl-orange);
        }

        .eepl-main-menu > li > a i {
            margin-left: 7px;
            font-size: 11px;
        }

        /* DROPDOWN */

        .eepl-main-menu .eepl-submenu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 260px;
            padding: 8px 0;
            margin: 0;
            list-style: none;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,.16);
            border-radius: 0 0 8px 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: .2s ease;
            z-index: 10000;
        }

        .eepl-main-menu > li:hover > .eepl-submenu,
        .eepl-main-menu > li:focus-within > .eepl-submenu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .eepl-submenu li {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .eepl-submenu li a {
            display: block;
            padding: 12px 20px;
            color: var(--eepl-text) !important;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
        }

        .eepl-submenu li a:hover {
            color: var(--eepl-orange) !important;
            background: #fff4eb;
            padding-left: 25px;
        }

        /* CONTACT AND BROCHURE */

        .eepl-nav-contact {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-shrink: 0;
            color: #fff;
        }

        .eepl-nav-contact > i {
            color: var(--eepl-orange);
            font-size: 29px;
        }

        .eepl-nav-contact-details {
            display: flex;
            flex-direction: column;
            line-height: 1.35;
        }

        .eepl-nav-contact-details span {
            font-size: 13px;
            font-weight: 600;
        }

        .eepl-nav-contact-details a {
            color: #fff !important;
            font-size: 15px;
            font-weight: 700;
        }

        .eepl-nav-divider {
            width: 1px;
            height: 42px;
            background: rgba(255,255,255,.4);
            margin: 0 5px;
        }

        .eepl-brochure-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .eepl-brochure-button {
            min-width: 210px;
            min-height: 48px;
            padding: 0 19px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--eepl-orange);
            color: #fff !important;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            transition: .25s ease;
        }

        .eepl-brochure-button:hover {
            background: #e95c00;
            color: #fff !important;
        }

        .eepl-brochure-button i {
            font-size: 20px;
        }

        .eepl-brochure-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 280px;
            padding: 8px 0;
            margin: 0;
            list-style: none;
            background: #fff;
            border-radius: 7px;
            box-shadow: 0 8px 28px rgba(0,0,0,.18);
            z-index: 10001;
        }

        .eepl-brochure-menu.is-open {
            display: block;
        }

        .eepl-brochure-menu li {
            list-style: none;
            margin: 0;
        }

        .eepl-brochure-menu a {
            display: block;
            padding: 11px 16px;
            color: var(--eepl-text) !important;
            font-size: 13px;
            font-weight: 600;
        }

        .eepl-brochure-menu a:hover {
            background: #fff2e8;
            color: var(--eepl-orange) !important;
        }

        /* MOBILE MENU BUTTONS */

        .eepl-mobile-toggle,
        .eepl-mobile-close {
            display: none;
            border: 0;
            background: transparent;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }

        /* TABLET */

        @media (max-width: 1200px) {
            .eepl-header-top-inner,
            .eepl-header-nav-inner {
                padding-left: 20px;
                padding-right: 20px;
            }

            .eepl-header-logo {
                flex-basis: 225px;
            }

            .eepl-logo-text strong {
                font-size: 31px;
            }

            .eepl-header-actions {
                gap: 15px;
            }

            .eepl-main-menu > li > a {
                padding: 0 13px;
                font-size: 14px;
            }

            .eepl-brochure-button {
                min-width: 175px;
            }
        }

        /* MOBILE */

        @media (max-width: 991px) {
            .eepl-header-top,
            .eepl-header-top-inner {
                min-height: 75px;
            }

            .eepl-header-top-inner {
                padding: 10px 18px;
                gap: 12px;
            }

            .eepl-header-logo {
                flex-basis: auto;
            }

            .eepl-header-logo img {
                width: 43px;
                height: 43px;
            }

            .eepl-logo-text strong {
                font-size: 27px;
            }

            .eepl-logo-text small {
                font-size: 9px;
            }

            .eepl-header-search {
                display: none;
            }

            .eepl-header-actions {
                gap: 17px;
            }

            .eepl-header-actions > a span:not(.eepl-cart-count) {
                display: none;
            }

            .eepl-header-actions > a > i {
                font-size: 22px;
            }

            .eepl-header-nav,
            .eepl-header-nav-inner {
                min-height: 58px;
            }

            .eepl-header-nav-inner {
                padding: 0 18px;
                justify-content: flex-end;
                gap: 15px;
            }

            .eepl-mobile-toggle {
                display: block;
                margin-right: auto;
            }

            .eepl-mobile-close {
                display: block;
                position: absolute;
                top: 15px;
                right: 18px;
                color: var(--eepl-navy);
            }

            .eepl-main-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                width: 100%;
                padding: 55px 0 15px;
                background: #fff;
                box-shadow: 0 12px 25px rgba(0,0,0,.15);
                flex-direction: column;
                z-index: 10002;
            }

            .eepl-main-menu.is-open {
                display: flex;
            }

            .eepl-main-menu > li > a {
                min-height: 48px;
                justify-content: flex-start;
                padding: 0 25px;
                color: var(--eepl-navy) !important;
                border-bottom: 1px solid #eee;
            }

            .eepl-main-menu > li > a:hover {
                color: var(--eepl-orange) !important;
            }

            .eepl-main-menu .eepl-submenu {
                display: none;
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                padding: 0;
                background: #f7f8fa;
            }

            .eepl-main-menu li.dropdown-open > .eepl-submenu {
                display: block;
            }

            .eepl-nav-contact {
                gap: 8px;
            }

            .eepl-nav-contact > i {
                font-size: 21px;
            }

            .eepl-nav-contact-details span {
                display: none;
            }

            .eepl-nav-contact-details a {
                font-size: 12px;
            }

            .eepl-nav-divider {
                height: 32px;
            }

            .eepl-brochure-button {
                min-width: auto;
                min-height: 40px;
                padding: 0 12px;
                font-size: 11px;
            }

            .eepl-brochure-button i {
                font-size: 15px;
            }
        }

        @media (max-width: 520px) {
            .eepl-header-top-inner {
                padding: 8px 12px;
            }

            .eepl-logo-text strong {
                font-size: 23px;
            }

            .eepl-logo-text small {
                font-size: 8px;
            }

            .eepl-header-actions {
                gap: 13px;
            }

            .eepl-nav-contact {
                display: none;
            }

            .eepl-nav-divider {
                display: none;
            }

            .eepl-brochure-button {
                min-width: 155px;
            }
        }

        /* Prevent theme navbar styles from interfering */
        .eepl-header .navbar,
        .eepl-header .navbar-default,
        .eepl-header .navigation {
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            margin: 0 !important;
            background: transparent !important;
        }

        .eepl-header .navbar-header {
            float: none !important;
        }

        .eepl-header + .eepl-products-hero {
            margin-top: 0 !important;
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <!-- PRELOADER -->
    <div class="preloader">
        <div class="loader">
            <div class="gear two">
                <svg viewBox="0 0 100 100" fill="#131e4a">
                    <path d="M97.6,55.7V44.3l-13.6-2.9c-.8-3.3-2.1-6.4-3.9-9.3l7.6-11.7-8-8L67.9,20c-2.9-1.7-6-3.1-9.3-3.9L55.7,2.4H44.3l-2.9,13.6c-3.3.8-6.4,2.1-9.3,3.9l-11.7-7.6-8,8L20,32.1c-1.7,2.9-3.1,6-3.9,9.3L2.4,44.3v11.4l13.6,2.9c.8,3.3,2.1,6.4,3.9,9.3l-7.6,11.7,8,8L32.1,80c2.9,1.7,6,3.1,9.3,3.9l2.9,13.6h11.4l2.9-13.6c3.3-.8,6.4-2.1,9.3-3.9l11.7,7.6,8-8L80,67.9c1.7-2.9,3.1-6,3.9-9.3L97.6,55.7z"/>
                </svg>
            </div>
            <div class="gear three">
                <svg viewBox="0 0 100 100" fill="#fd5f17">
                    <path d="M97.6,55.7V44.3l-13.6-2.9c-.8-3.3-2.1-6.4-3.9-9.3l7.6-11.7-8-8L67.9,20c-2.9-1.7-6-3.1-9.3-3.9L55.7,2.4H44.3l-2.9,13.6c-3.3.8-6.4,2.1-9.3,3.9l-11.7-7.6-8,8L20,32.1c-1.7,2.9-3.1,6-3.9,9.3L2.4,44.3v11.4l13.6,2.9c.8,3.3,2.1,6.4,3.9,9.3l-7.6,11.7,8,8L32.1,80c2.9,1.7,6.4,3.1,9.3,3.9l2.9,13.6h11.4l2.9-13.6c3.3-.8,6.4-2.1,9.3-3.9l11.7,7.6,8-8L80,67.9c-1.7-2.9-3.1-6-3.9-9.3L97.6,55.7z"/>
                </svg>
            </div>
        </div>
        <h3 style="width:100%;text-align:center;position:absolute;top:55%;font-weight:900;">
            Ekdant Equipments Pvt. Ltd.
        </h3>
    </div>

    <!-- EEPL HEADER -->
    <header class="eepl-header">

        <!-- TOP WHITE ROW -->
        <div class="eepl-header-top">
            <div class="eepl-header-top-inner">

                <a class="eepl-header-logo" href="/index.php">
                    <img src="/assets/images/logo.png" alt="EEPL Logo">
                    <span class="eepl-logo-text">
                        <strong>EEPL<sup style="font-size:11px;">®</sup></strong>
                        <small>Environmental &amp; Industrial Solutions</small>
                    </span>
                </a>

                <form class="eepl-header-search" action="/products.php" method="get">
                    <input
                        type="search"
                        name="q"
                        placeholder="Search products, categories..."
                        aria-label="Search products"
                    >
                    <button type="submit" aria-label="Search">
                        <i class="fa fa-search"></i>
                    </button>
                </form>

                <div class="eepl-header-actions">

                    <a href="javascript:void(0)" title="Login / Sign Up">
                        <i class="far fa-user"></i>
                        <span>Login / Sign Up</span>
                    </a>

                    <a href="/wishlist.php" title="Wishlist">
                        <i class="far fa-heart"></i>
                        <span>Wishlist</span>
                    </a>

                    <a class="eepl-cart-trigger"
                       href="javascript:void(0)"
                       data-open-cart
                       title="Shopping cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="eepl-cart-count" data-cart-count>0</span>
                    </a>

                </div>
            </div>
        </div>

        <!-- NAVIGATION ROW -->
        <div class="eepl-header-nav">
            <div class="eepl-header-nav-inner">

                <button class="eepl-mobile-toggle"
                        type="button"
                        aria-label="Open navigation"
                        aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>

                <ul class="eepl-main-menu">

                    <button class="eepl-mobile-close"
                            type="button"
                            aria-label="Close navigation">
                        <i class="fas fa-times"></i>
                    </button>

                    <li>
                        <a href="/index.php">Home</a>
                    </li>

                    <li>
                        <a href="/components/About.php">About</a>
                    </li>

                    <li>
                        <a href="/products.php">
                            Products <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="eepl-submenu">
                            <li><a href="/Products/Environmental-Solutions/">Environmental Solutions</a></li>
                            <li><a href="/Products/Cleaning-Equipments/">Cleaning Equipments</a></li>
                            <li><a href="/Products/Bio-Degradable-Natural-Cleaning-Agents/">Bio-Degradable Natural Cleaning Agents</a></li>
                            <li><a href="/Products/Lawn-Garden-Equipments/">Lawn &amp; Garden Equipments</a></li>
                            <li><a href="/Products/Construction-Technology/">Construction Technology</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="/components/Gallery.php">
                            Gallery <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="eepl-submenu">
                            <li><a href="/components/Gallery.php">Images</a></li>
                            <li><a href="/video.php">Videos</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="/components/Client.php">Clients</a>
                    </li>

                    <li>
                        <a href="/components/Contact.php">Contact</a>
                    </li>

                </ul>

                <!-- CONTACT -->
                <div class="eepl-nav-contact">
                    <i class="fas fa-phone-alt"></i>

                    <div class="eepl-nav-contact-details">
                        <span>Call us anytime</span>
                        <a href="tel:+918308382600">+91 8308382600</a>
                        <a href="tel:+919960463364">+91 9960463364</a>
                    </div>
                </div>

                <div class="eepl-nav-divider"></div>

                <!-- BROCHURE -->
                <div class="eepl-brochure-wrap">

                    <a href="javascript:void(0)"
                       class="eepl-brochure-button"
                       id="eepl-download-btn"
                       aria-expanded="false">
                        <i class="fas fa-download"></i>
                        Download Brochure
                    </a>

                    <ul class="eepl-brochure-menu" id="eepl-brochure-options">
                        <li><a href="/assets/images/pdf/EEPL-Env.pdf" download>EEPL Environmental Solution</a></li>
                        <li><a href="/assets/images/pdf/Industrial-Vacuum-PPT.pdf" download>EEPL Vacuum Solution</a></li>
                        <li><a href="/assets/images/pdf/Ulmatce.pdf" download>EEPL ULMATEC NAF</a></li>
                        <li><a href="/assets/images/pdf/Panjurli-lab.pdf" download>EEPL Air Purifier</a></li>
                        <li><a href="/assets/images/pdf/stihl.pdf" download>STIHL</a></li>
                        <li><a href="/assets/images/pdf/MTD-SBD.pdf" download>Stanley Black &amp; Decker</a></li>
                        <li><a href="/assets/images/pdf/vikr.pdf" download>VIKR</a></li>
                    </ul>

                </div>

            </div>
        </div>

    </header>

    <!-- HEADER JAVASCRIPT -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const brochureBtn = document.getElementById('eepl-download-btn');
        const brochureMenu = document.getElementById('eepl-brochure-options');

        const mobileToggle = document.querySelector('.eepl-mobile-toggle');
        const mobileClose = document.querySelector('.eepl-mobile-close');
        const mainMenu = document.querySelector('.eepl-main-menu');

        // Brochure dropdown
        if (brochureBtn && brochureMenu) {
            brochureBtn.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();

                const isOpen = brochureMenu.classList.toggle('is-open');
                brochureBtn.setAttribute('aria-expanded', isOpen);
            });

            brochureMenu.addEventListener('click', function (event) {
                event.stopPropagation();
            });

            document.addEventListener('click', function () {
                brochureMenu.classList.remove('is-open');
                brochureBtn.setAttribute('aria-expanded', 'false');
            });
        }

        // Mobile menu
        function closeMobileMenu() {
            if (mainMenu) mainMenu.classList.remove('is-open');
            if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
        }

        if (mobileToggle && mainMenu) {
            mobileToggle.addEventListener('click', function () {
                const isOpen = mainMenu.classList.toggle('is-open');
                mobileToggle.setAttribute('aria-expanded', isOpen);
            });
        }

        if (mobileClose) {
            mobileClose.addEventListener('click', closeMobileMenu);
        }

        // Mobile dropdown
        document.querySelectorAll('.eepl-main-menu > li > a').forEach(function (link) {
            link.addEventListener('click', function (event) {
                const submenu = this.nextElementSibling;

                if (window.innerWidth <= 991 && submenu && submenu.classList.contains('eepl-submenu')) {
                    event.preventDefault();
                    this.parentElement.classList.toggle('dropdown-open');
                }
            });
        });

        // Close mobile menu after selecting a normal link
        document.querySelectorAll('.eepl-main-menu a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (!this.nextElementSibling || !this.nextElementSibling.classList.contains('eepl-submenu')) {
                    if (window.innerWidth <= 991) closeMobileMenu();
                }
            });
        });

        // Escape key
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMobileMenu();

                if (brochureMenu) brochureMenu.classList.remove('is-open');
            }
        });

    });
    </script>
</div>
</body>
</html>
