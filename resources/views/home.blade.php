@extends('layouts.app')

@section('title', 'Famous Technology Plus — ICT & Office Solutions Malawi')
@section('meta_description', 'Famous Technology Plus — Lilongwe\'s trusted supplier of ICT equipment, computers, networking, CCTV, solar systems, office furniture and stationery.')

@section('content')

<!-- ── HERO ─────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero__grid-pattern"></div>
    <div class="container">
        <div class="hero__inner">
            <div class="hero__content">
                <div class="hero__label">Lilongwe's ICT Partner Since 2017</div>
                <h1>
                    Powering Malawi's <span class="accent">Digital</span> &amp;<br>
                    <span class="accent-copper">Office</span> Future
                </h1>
                <p class="hero__sub">
                    From laptops and servers to solar backup systems and office furniture — Famous Technology Plus delivers quality ICT and office solutions at competitive prices across Malawi.
                </p>
                <div class="hero__ctas">
                    <a href="{{ route('products') }}" class="btn btn--primary btn--lg">
                        <i class="fas fa-th-large"></i> Browse Products
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn--outline btn--lg">
                        Get a Quote
                    </a>
                </div>
                <div class="hero__stats">
                    <div class="hero__stat">
                        <div class="hero__stat-num">18<span>+</span></div>
                        <div class="hero__stat-label">Clients Served</div>
                    </div>
                    <div class="hero__stat">
                        <div class="hero__stat-num">10<span>+</span></div>
                        <div class="hero__stat-label">Service Areas</div>
                    </div>
                    <div class="hero__stat">
                        <div class="hero__stat-num">8<span>+</span></div>
                        <div class="hero__stat-label">Years Experience</div>
                    </div>
                </div>
            </div>

           <div class="hero__visual">
    <div class="hero__cards">
        <div class="hero__card animate-up">
            <div class="hero__card-icon">
                <img src="{{ asset('images/hero/computers.png') }}" alt="Computers & Laptops">
            </div>
            <h4>Computers &amp; Laptops</h4>
            <p>HP, Dell, Acer, Lenovo &amp; more</p>
        </div>
        <div class="hero__card animate-up">
            <div class="hero__card-icon">
                <img src="{{ asset('images/hero/networking.png') }}" alt="Networking">
            </div>
            <h4>Networking</h4>
            <p>Installation &amp; support</p>
        </div>
        <div class="hero__card animate-up">
            <div class="hero__card-icon">
                <img src="{{ asset('images/hero/solar.png') }}" alt="Solar Systems">
            </div>
            <h4>Solar Systems</h4>
            <p>Backup power solutions</p>
        </div>
        <div class="hero__card animate-up">
            <div class="hero__card-icon">
                <img src="{{ asset('images/hero/cctv.png') }}" alt="CCTV Security">
            </div>
            <h4>CCTV Security</h4>
            <p>Install &amp; maintenance</p>
        </div>
    </div>
</div>
        </div>
    </div>
</section>

<!-- ── AUTHORIZED BRANDS ──────────────────────────────────── -->
<div class="brands-strip">
    <div class="brands-strip__label">Authorized Reseller For</div>
    <div class="brands-strip__track-wrapper">
        <div class="brands-strip__track">
            <!-- original set -->
            <span><img src="{{ asset('images/brands/ibm.png') }}" alt="IBM"></span>
            <span><img src="{{ asset('images/brands/dell.png') }}" alt="DELL"></span>
            <span><img src="{{ asset('images/brands/hp.png') }}" alt="HP"></span>
            <span><img src="{{ asset('images/brands/acer.png') }}" alt="ACER"></span>
            <span><img src="{{ asset('images/brands/msi.png') }}" alt="MSI"></span>
            <span><img src="{{ asset('images/brands/samsung.png') }}" alt="SAMSUNG"></span>
            <span><img src="{{ asset('images/brands/lg.png') }}" alt="LG"></span>
            <span><img src="{{ asset('images/brands/intel.png') }}" alt="INTEL"></span>
            <span><img src="{{ asset('images/brands/cisco.png') }}" alt="CISCO"></span>
            <span><img src="{{ asset('images/brands/sophos.png') }}" alt="SOPHOS"></span>
            <span><img src="{{ asset('images/brands/microsoft.png') }}" alt="Microsoft"></span>
            <!-- duplicate set for seamless loop -->
            <span><img src="{{ asset('images/brands/ibm.png') }}" alt="IBM"></span>
            <span><img src="{{ asset('images/brands/dell.png') }}" alt="DELL"></span>
            <span><img src="{{ asset('images/brands/hp.png') }}" alt="HP"></span>
            <span><img src="{{ asset('images/brands/acer.png') }}" alt="ACER"></span>
            <span><img src="{{ asset('images/brands/msi.png') }}" alt="MSI"></span>
            <span><img src="{{ asset('images/brands/samsung.png') }}" alt="SAMSUNG"></span>
            <span><img src="{{ asset('images/brands/lg.png') }}" alt="LG"></span>
            <span><img src="{{ asset('images/brands/intel.png') }}" alt="INTEL"></span>
            <span><img src="{{ asset('images/brands/cisco.png') }}" alt="CISCO"></span>
            <span><img src="{{ asset('images/brands/sophos.png') }}" alt="SOPHOS"></span>
            <span><img src="{{ asset('images/brands/microsoft.png') }}" alt="Microsoft"></span>
        </div>
    </div>
</div>

<!-- ── PRODUCT CATEGORIES ─────────────────────────────────── -->
<section class="section section--light">
    <div class="container">
        <div class="section__header section__header--center">
            <div class="section-label">What We Offer</div>
            <h2>Products &amp; Solutions</h2>
            <p style="color:var(--text-muted); max-width:560px; margin:12px auto 0;">
                A comprehensive range of ICT equipment, office solutions, and infrastructure products — all under one roof.
            </p>
        </div>

        <div class="categories">
            <a href="{{ route('products') }}#laptops" class="category-card animate-up">
                <div class="category-card__icon"><i class="fas fa-laptop"></i></div>
                <h3>Laptops &amp; Computers</h3>
                <p>Branded &amp; custom-built systems</p>
            </a>
            <a href="{{ route('products') }}#printers" class="category-card animate-up">
                <div class="category-card__icon"><i class="fas fa-print"></i></div>
                <h3>Printers &amp; Scanners</h3>
                <p>All major brands available</p>
            </a>
            <a href="{{ route('products') }}#networking" class="category-card animate-up">
                <div class="category-card__icon"><i class="fas fa-network-wired"></i></div>
                <h3>Networking Products</h3>
                <p>Routers, switches &amp; accessories</p>
            </a>
            <a href="{{ route('products') }}#cctv" class="category-card animate-up">
                <div class="category-card__icon"><i class="fas fa-video"></i></div>
                <h3>CCTV &amp; Cameras</h3>
                <p>Surveillance &amp; server systems</p>
            </a>
            <a href="{{ route('products') }}#solar" class="category-card animate-up">
                <div class="category-card__icon"><i class="fas fa-solar-panel"></i></div>
                <h3>Solar Backup Systems</h3>
                <p>Inverters, panels &amp; batteries</p>
            </a>
            <a href="{{ route('products') }}#pos" class="category-card animate-up">
                <div class="category-card__icon"><i class="fas fa-cash-register"></i></div>
                <h3>POS Equipment</h3>
                <p>Point of sale hardware &amp; software</p>
            </a>
            <a href="{{ route('products') }}#furniture" class="category-card animate-up">
                <div class="category-card__icon"><i class="fas fa-chair"></i></div>
                <h3>Office Furniture</h3>
                <p>Desks, chairs &amp; filing cabinets</p>
            </a>
            <a href="{{ route('products') }}#stationery" class="category-card animate-up">
                <div class="category-card__icon"><i class="fas fa-pen-ruler"></i></div>
                <h3>Stationery</h3>
                <p>Office &amp; school supplies</p>
            </a>
        </div>
    </div>
</section>

<!-- ── SERVICES OVERVIEW ───────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div class="section__header">
            <div class="section-label">Our Expertise</div>
            <h2>Services We Provide</h2>
            <p style="color:var(--text-muted); max-width:500px; margin-top:10px;">
                End-to-end ICT services from installation to ongoing maintenance — so your business never skips a beat.
            </p>
        </div>

        <div class="services-grid">
            <div class="service-card animate-up">
                <div class="service-card__icon"><i class="fas fa-tools"></i></div>
                <h3>Hardware &amp; Software Support</h3>
                <p>Upgrades, repairs, installations and full-service reselling of computer hardware and software at competitive prices.</p>
            </div>
            <div class="service-card animate-up">
                <div class="service-card__icon"><i class="fas fa-network-wired"></i></div>
                <h3>Network Installation &amp; Support</h3>
                <p>Tailored networking solutions with a complete suite of support options to keep your investment protected and optimized.</p>
            </div>
            <div class="service-card animate-up">
                <div class="service-card__icon"><i class="fas fa-globe"></i></div>
                <h3>Internet Services</h3>
                <p>Web design, setup and maintenance — helping your business establish a fast, effective online presence.</p>
            </div>
            <div class="service-card animate-up">
                <div class="service-card__icon"><i class="fas fa-video"></i></div>
                <h3>CCTV Installation</h3>
                <p>Professional installation and ongoing maintenance of surveillance camera systems for businesses and institutions.</p>
            </div>
            <div class="service-card animate-up">
                <div class="service-card__icon"><i class="fas fa-solar-panel"></i></div>
                <h3>Solar Backup Systems</h3>
                <p>Complete solar power solutions — panels, inverters, and batteries — with expert installation by our team.</p>
            </div>
            <div class="service-card animate-up">
                <div class="service-card__icon"><i class="fas fa-server"></i></div>
                <h3>Server Management</h3>
                <p>Server setup, configuration and ongoing management to keep your organization's data infrastructure running smoothly.</p>
            </div>
        </div>

        <div style="text-align:center; margin-top:48px;">
            <a href="{{ route('services') }}" class="btn btn--primary btn--lg">View All Services</a>
        </div>
    </div>
</section>

<!-- ── WHY CHOOSE US ───────────────────────────────────────── -->
<section class="section section--dark">
    <div class="container">
        <div class="why-grid">
            <div>
                <div class="section-label" style="color:var(--copper);">Why Famous Tech Plus</div>
                <h2 style="color:var(--white); margin-bottom:1.5rem;">Your Trusted ICT Partner in Malawi</h2>
                <p style="color:rgba(255,255,255,0.55); margin-bottom:2rem; line-height:1.8;">
                    We bridge the gap between quality technology and affordability in Malawi — supplying government, NGOs, banks, and businesses with premium products at competitive prices.
                </p>
                <div class="why__features">
                    <div class="why__feature">
                        <div class="why__feature-icon"><i class="fas fa-shield-halved"></i></div>
                        <div class="why__feature-body">
                            <h4>Quality Guaranteed</h4>
                            <p>We are authorized resellers for IBM, DELL, HP, CISCO, Microsoft and other leading brands — ensuring genuine, warranty-backed products.</p>
                        </div>
                    </div>
                    <div class="why__feature">
                        <div class="why__feature-icon"><i class="fas fa-tags"></i></div>
                        <div class="why__feature-body">
                            <h4>Competitive Pricing</h4>
                            <p>Despite economic pressures, we constantly source alternatives to keep prices affordable — for individuals, SMEs, and large institutions alike.</p>
                        </div>
                    </div>
                    <div class="why__feature">
                        <div class="why__feature-icon"><i class="fas fa-headset"></i></div>
                        <div class="why__feature-body">
                            <h4>24-Hour Response</h4>
                            <p>All service calls are returned within 24 hours and our qualified staff is available on call to minimize your hardware downtime.</p>
                        </div>
                    </div>
                </div>
                <div style="margin-top:2.5rem;">
                    <a href="{{ route('about') }}" class="btn btn--outline">Learn More About Us</a>
                </div>
            </div>

            <div class="why__visual">
                <div class="why__stat-grid">
                    <div class="why__stat-item">
                        <div class="why__stat-num">18<em>+</em></div>
                        <div class="why__stat-desc">Major Clients</div>
                    </div>
                    <div class="why__stat-item">
                        <div class="why__stat-num">8<em>+</em></div>
                        <div class="why__stat-desc">Years in Business</div>
                    </div>
                    <div class="why__stat-item">
                        <div class="why__stat-num">10<em>+</em></div>
                        <div class="why__stat-desc">Services Offered</div>
                    </div>
                    <div class="why__stat-item">
                        <div class="why__stat-num">8<em>+</em></div>
                        <div class="why__stat-desc">Expert Staff</div>
                    </div>
                </div>
                <div class="why__brands">
                    <p>Authorized Reseller For</p>
                    <div class="why__brands-row">
                        <span>IBM</span><span>DELL</span><span>HP</span>
                        <span>ACER</span><span>CISCO</span><span>Microsoft</span>
                        <span>SAMSUNG</span><span>LG</span><span>MSI</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── FEATURED CLIENTS ────────────────────────────────────── -->
<section class="section section--light">
    <div class="container">
        <div class="section__header section__header--center">
            <div class="section-label">Trusted By</div>
            <h2>Our Clients</h2>
            <p style="color:var(--text-muted); max-width:520px; margin:10px auto 0;">
                Famous Technology Plus has successfully executed contracts for leading organizations across Malawi.
            </p>
        </div>
        <div class="clients-grid">
            @foreach([
                ['Centenary Bank Limited', 'Supply, Delivery & Installation of Server Accessories'],
                ['Wealth Net Finance', 'Supply and Delivery of Servers'],
                ['Compassion International Malawi', 'Supply and Delivery of ICT Goods'],
                ['NOCMA Lilongwe', 'Supply and Delivery of Computers'],
                ['NVITUS Lilongwe', 'Supply, Delivery & Installation of Windows Software'],
                ['MSILIKALI SACCO', 'Supply and Delivery of Network Accessories'],
                ['Alliance One Tobacco Malawi', 'Supply and Installation of Server Accessories'],
                ['National Registration Bureau', 'Supply and Delivery of ICT Equipment'],
                ['United Nations Development Programme', 'Supply and Delivery of 2D Scanners'],
            ] as $i => $client)
            <div class="client-card animate-up">
                <div class="client-card__num">CLIENT {{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</div>
                <h4>{{ $client[0] }}</h4>
                <p>{{ $client[1] }}</p>
            </div>
            @endforeach
        </div>
        <div style="text-align:center; margin-top:40px;">
            <a href="{{ route('clients') }}" class="btn btn--primary">View All 18+ Clients</a>
        </div>
    </div>
</section>

<!-- ── CTA BANNER ─────────────────────────────────────────── -->
<section class="cta-banner">
    <div class="cta-banner__inner">
        <div class="section-label" style="justify-content:center; color:#8ECDE5;">Ready to Get Started?</div>
        <h2>Request a Quote Today</h2>
        <p>Tell us what you need — we'll source the best quality products at the most competitive prices in Malawi.</p>
        <div class="cta-banner__btns">
            <a href="{{ route('contact') }}" class="btn btn--outline btn--lg">
                <i class="fas fa-envelope"></i> Send an Enquiry
            </a>
            <a href="tel:+265999199399" class="btn btn--lg" style="background:var(--copper); color:var(--white);">
                <i class="fas fa-phone"></i> Call Us Now
            </a>
        </div>
    </div>
</section>

@endsection
