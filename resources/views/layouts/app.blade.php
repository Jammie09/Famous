<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Famous Tech Plus') | ICT & Office Solutions in Malawi</title>
    <meta name="description" content="@yield('meta_description', 'Famous Technology Plus - Lilongwe\'s trusted supplier of ICT equipment, networking, solar systems, office furniture and stationery.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<!-- Top announcement bar -->
<div class="top-bar">
    <div class="container top-bar__inner">
        <span><i class="fas fa-map-marker-alt"></i> Behind Road Traffic, Julekha Complex, Lilongwe</span>
        <div class="top-bar__right">
            <a href="tel:+265999199399"><i class="fas fa-phone"></i> +265 999 19 93 99</a>
            <a href="mailto:famoustechplus@gmail.com"><i class="fas fa-envelope"></i> famoustechplus@gmail.com</a>
        </div>
    </div>
</div>

<!-- Primary Navigation -->
<header class="header" id="header">
    <div class="container header__inner">
        <a href="{{ route('home') }}" class="logo">
    <img src="{{ asset('images/logo.png') }}" alt="Famous Tech Plus" style="height: 100px; width: auto;">
</a>

        <nav class="nav" id="nav">
            <ul class="nav__list">
                <li class="nav__item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <a href="{{ route('home') }}" class="nav__link">Home</a>
                </li>
                <li class="nav__item has-dropdown {{ request()->routeIs('products*') ? 'active' : '' }}">
                    <a href="{{ route('products') }}" class="nav__link">Products <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown">
                        <li><a href="{{ route('products') }}#laptops">Laptops & Computers</a></li>
                        <li><a href="{{ route('products') }}#printers">Printers</a></li>
                        <li><a href="{{ route('products') }}#networking">Networking</a></li>
                        <li><a href="{{ route('products') }}#cctv">CCTV & Cameras</a></li>
                        <li><a href="{{ route('products') }}#solar">Solar Systems</a></li>
                        <li><a href="{{ route('products') }}#pos">POS Equipment</a></li>
                        <li><a href="{{ route('products') }}#furniture">Office Furniture</a></li>
                        <li><a href="{{ route('products') }}#stationery">Stationery</a></li>
                    </ul>
                </li>
                <li class="nav__item has-dropdown {{ request()->routeIs('services*') ? 'active' : '' }}">
                    <a href="{{ route('services') }}" class="nav__link">Services <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown">
                        <li><a href="{{ route('services') }}#hardware">Hardware & Software Support</a></li>
                        <li><a href="{{ route('services') }}#networking">Network Installation</a></li>
                        <li><a href="{{ route('services') }}#internet">Internet Services</a></li>
                        <li><a href="{{ route('services') }}#cctv">CCTV Installation</a></li>
                        <li><a href="{{ route('services') }}#maintenance">Hardware Maintenance</a></li>
                        <li><a href="{{ route('services') }}#pbx">PBX Systems</a></li>
                        <li><a href="{{ route('services') }}#solar">Solar Backup</a></li>
                        <li><a href="{{ route('services') }}#servers">Server Management</a></li>
                    </ul>
                </li>
                <li class="nav__item {{ request()->routeIs('clients') ? 'active' : '' }}">
                    <a href="{{ route('clients') }}" class="nav__link">Clients</a>
                </li>
                <li class="nav__item {{ request()->routeIs('about') ? 'active' : '' }}">
                    <a href="{{ route('about') }}" class="nav__link">About Us</a>
                </li>
                <li class="nav__item {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <a href="{{ route('contact') }}" class="nav__link">Contact</a>
                </li>
            </ul>
        </nav>

        <div class="header__actions">
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Get a Quote</a>
            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer__top">
        <div class="container footer__grid">
            <div class="footer__brand">
                <a href="{{ route('home') }}" class="logo logo--light">
    <img src="{{ asset('images/logo.png') }}" alt="Famous Tech Plus" style="height: 140px; width: auto;">
</a>
                <p class="footer__tagline">Adding value and contributing to our clients' long-term success and competitive strength since 2017.</p>
                <div class="footer__socials">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="mailto:famoustechplus@gmail.com" aria-label="Email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>

            <div class="footer__col">
                <h4 class="footer__heading">Products</h4>
                <ul class="footer__links">
                    <li><a href="{{ route('products') }}#laptops">Laptops & Desktops</a></li>
                    <li><a href="{{ route('products') }}#printers">Printers & Scanners</a></li>
                    <li><a href="{{ route('products') }}#networking">Networking Products</a></li>
                    <li><a href="{{ route('products') }}#cctv">CCTV Cameras</a></li>
                    <li><a href="{{ route('products') }}#solar">Solar Systems</a></li>
                    <li><a href="{{ route('products') }}#pos">POS Equipment</a></li>
                    <li><a href="{{ route('products') }}#furniture">Office Furniture</a></li>
                    <li><a href="{{ route('products') }}#stationery">Stationery</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__heading">Services</h4>
                <ul class="footer__links">
                    <li><a href="{{ route('services') }}#hardware">Hardware & Software</a></li>
                    <li><a href="{{ route('services') }}#networking">Network Installation</a></li>
                    <li><a href="{{ route('services') }}#cctv">CCTV Installation</a></li>
                    <li><a href="{{ route('services') }}#maintenance">Hardware Maintenance</a></li>
                    <li><a href="{{ route('services') }}#pbx">PBX Systems</a></li>
                    <li><a href="{{ route('services') }}#solar">Solar Backup Systems</a></li>
                    <li><a href="{{ route('services') }}#servers">Server Management</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__heading">Contact Us</h4>
                <ul class="footer__contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Behind Road Traffic,<br>Julekha Complex,<br>P.O. Box 30241, Lilongwe</span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:+265999199399">+265 999 19 93 99</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:famoustechplus@gmail.com">famoustechplus@gmail.com</a>
                    </li>
                </ul>
                <div class="footer__brands">
                    <p class="footer__brands-label">Authorized Reseller:</p>
                    <div class="footer__brands-list">
                        <span>IBM</span><span>DELL</span><span>HP</span><span>ACER</span><span>CISCO</span><span>Microsoft</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p>&copy; {{ date('Y') }} Famous Technology Plus. All rights reserved. | Lilongwe, Malawi</p>
            <p>Incorporated 2017 | RC No. registered with The Registrar of Companies</p>
        </div>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
