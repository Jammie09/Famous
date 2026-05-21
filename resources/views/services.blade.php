@extends('layouts.app')

@section('title', 'Services — Famous Technology Plus')
@section('meta_description', 'ICT services including hardware support, network installation, CCTV, solar systems, server management and more — Famous Technology Plus, Lilongwe Malawi.')

@section('content')

<!-- ── PAGE HERO ─────────────────────────────────────────── -->
<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Services</span>
            </div>
            <div class="section-label" style="color:var(--copper);">What We Do</div>
            <h1>Our Services</h1>
            <p>End-to-end ICT and office solutions — from installation and networking to solar backup and server management — tailored to your organization's needs.</p>
        </div>
    </div>
</section>

<!-- ── SERVICES ───────────────────────────────────────────── -->
<section class="section">
    <div class="container">

        <!-- 1. Hardware & Software -->
        <div class="service-detail" id="hardware">
            <div class="service-detail__body">
                <div class="section-label">Service 01</div>
                <h2>Hardware, Software &amp; Computer Accessories</h2>
                <p>Purchasing computer hardware and software is an important investment. Famous Technology Plus will help you get the most value from your investment by performing upgrades, repairs, and installations.</p>
                <p>We are also a full-service reseller of computer hardware and software at much lower prices than normal. We are authorized resellers for IBM, DELL, HP, ACER, MSI, SAMSUNG, LG, INTEL, CISCO, SOPHOS and Microsoft Products.</p>
                <div class="service-detail__points">
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Laptops, desktops &amp; custom-built computers</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> UPS, processors, RAM, graphics cards &amp; more</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Antivirus &amp; Microsoft software licensing</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Printers, scanners, monitors &amp; peripherals</div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--primary">Request a Quote</a>
            </div>
            <div class="service-detail__visual">
                <i class="fas fa-laptop-code"></i>
                <h3 style="margin-top:16px; color:var(--dark);">Hardware &amp; Software</h3>
                <p style="color:var(--text-muted); font-size:0.85rem; margin-top:6px;">Authorized resellers for leading global brands</p>
            </div>
        </div>

        <!-- 2. Network -->
        <div class="service-detail" id="networking">
            <div class="service-detail__body">
                <div class="section-label">Service 02</div>
                <h2>Network Installation &amp; Support</h2>
                <p>With years of experience installing and supporting Novell and Windows NT environments, Famous Technology Plus will tailor a networking solution to your company's specific needs.</p>
                <p>Our service does not end after the network is installed. We provide a complete suite of network support options to ensure your investment is constantly protected, optimized, and improved.</p>
                <div class="service-detail__points">
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> LAN/WAN network design and installation</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Routers, switches and access point configuration</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Ongoing network monitoring and support</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Network security and firewall setup</div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--primary">Request a Quote</a>
            </div>
            <div class="service-detail__visual">
                <i class="fas fa-network-wired"></i>
                <h3 style="margin-top:16px; color:var(--dark);">Network Solutions</h3>
                <p style="color:var(--text-muted); font-size:0.85rem; margin-top:6px;">Tailored to your organization's infrastructure</p>
            </div>
        </div>

        <!-- 3. Internet -->
        <div class="service-detail" id="internet">
            <div class="service-detail__body">
                <div class="section-label">Service 03</div>
                <h2>Internet Services</h2>
                <p>The internet is one of the best and most challenging marketing and communication mediums. Famous Technology Plus meets those challenges with a thorough understanding of this evolving technology.</p>
                <p>We can quickly and easily set up and maintain your website, allowing you to provide information and services to your customers in an engaging and speedy manner.</p>
                <div class="service-detail__points">
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Website design and development</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Website setup and maintenance</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Internet connectivity solutions</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Email and domain services</div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--primary">Request a Quote</a>
            </div>
            <div class="service-detail__visual">
                <i class="fas fa-globe"></i>
                <h3 style="margin-top:16px; color:var(--dark);">Internet Services</h3>
                <p style="color:var(--text-muted); font-size:0.85rem; margin-top:6px;">Get your business online — fast</p>
            </div>
        </div>

        <!-- 4. CCTV -->
        <div class="service-detail" id="cctv">
            <div class="service-detail__body">
                <div class="section-label">Service 04</div>
                <h2>CCTV Camera Installation &amp; Maintenance</h2>
                <p>Surveillance CCTV cameras are the security solution used by companies worldwide. Famous Technology Plus installs and maintains these security systems for businesses, institutions and organizations of all sizes.</p>
                <div class="service-detail__points">
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Indoor and outdoor camera installation</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> DVR/NVR recording system setup</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Remote monitoring configuration</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Ongoing maintenance and support</div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--primary">Request a Quote</a>
            </div>
            <div class="service-detail__visual">
                <i class="fas fa-video"></i>
                <h3 style="margin-top:16px; color:var(--dark);">Surveillance &amp; Security</h3>
                <p style="color:var(--text-muted); font-size:0.85rem; margin-top:6px;">Protecting your assets 24/7</p>
            </div>
        </div>

        <!-- 5. Maintenance -->
        <div class="service-detail" id="maintenance">
            <div class="service-detail__body">
                <div class="section-label">Service 05</div>
                <h2>Computer Hardware Maintenance</h2>
                <p>We provide comprehensive hardware maintenance services to keep your equipment running at peak performance. Our qualified staff is available on call for emergency situations.</p>
                <div class="service-detail__points">
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Ongoing maintenance programs — all calls returned within 24 hours</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Carry-in repair services at our workshop</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> On-site (out-call) repair for hardware and software</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Diagnostics to detect and resolve equipment issues</div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--primary">Book a Service</a>
            </div>
            <div class="service-detail__visual">
                <i class="fas fa-screwdriver-wrench"></i>
                <h3 style="margin-top:16px; color:var(--dark);">Hardware Maintenance</h3>
                <p style="color:var(--text-muted); font-size:0.85rem; margin-top:6px;">Minimizing downtime — 24hr response</p>
            </div>
        </div>

        <!-- 6. PBX -->
        <div class="service-detail" id="pbx">
            <div class="service-detail__body">
                <div class="section-label">Service 06</div>
                <h2>PBX System Installation</h2>
                <p>We provide professional Private Branch Exchange (PBX) system installation for businesses that need reliable internal and external phone communication infrastructure.</p>
                <div class="service-detail__points">
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> PBX console installation and configuration</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Telephone line integration</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Extension setup and management</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Ongoing PBX support and maintenance</div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--primary">Request a Quote</a>
            </div>
            <div class="service-detail__visual">
                <i class="fas fa-phone-volume"></i>
                <h3 style="margin-top:16px; color:var(--dark);">PBX Phone Systems</h3>
                <p style="color:var(--text-muted); font-size:0.85rem; margin-top:6px;">Professional business communication</p>
            </div>
        </div>

        <!-- 7. Solar -->
        <div class="service-detail" id="solar">
            <div class="service-detail__body">
                <div class="section-label">Service 07</div>
                <h2>Solar Backup Systems</h2>
                <p>Famous Technology Plus aims at providing the best solar systems at very reasonable investment for anyone in need of solar power. Our team of industry experts delivers solutions that exceed customer expectations.</p>
                <div class="service-detail__points">
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Solar panel supply and installation (SAKO, SUNARK brands)</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Inverter installation and configuration</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Lithium-ion battery banks (48v 100ah and more)</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> System monitoring and maintenance</div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--primary">Get Solar Quote</a>
            </div>
            <div class="service-detail__visual">
                <i class="fas fa-solar-panel"></i>
                <h3 style="margin-top:16px; color:var(--dark);">Solar Power Solutions</h3>
                <p style="color:var(--text-muted); font-size:0.85rem; margin-top:6px;">Reliable backup power for your home or office</p>
            </div>
        </div>

        <!-- 8. Servers -->
        <div class="service-detail" id="servers">
            <div class="service-detail__body">
                <div class="section-label">Service 08</div>
                <h2>Server Management</h2>
                <p>We provide comprehensive server supply, installation, configuration and ongoing management services. Our clients include major banks, NGOs, and government institutions across Malawi.</p>
                <div class="service-detail__points">
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Server procurement and supply (DELL, HP, IBM)</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Server installation and configuration</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Server accessories and components</div>
                    <div class="service-detail__point"><i class="fas fa-check-circle"></i> Ongoing server monitoring and maintenance</div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--primary">Request a Quote</a>
            </div>
            <div class="service-detail__visual">
                <i class="fas fa-server"></i>
                <h3 style="margin-top:16px; color:var(--dark);">Server Solutions</h3>
                <p style="color:var(--text-muted); font-size:0.85rem; margin-top:6px;">Trusted by leading Malawian institutions</p>
            </div>
        </div>

    </div>
</section>

<!-- ── CTA ───────────────────────────────────────────────── -->
<section class="cta-banner">
    <div class="cta-banner__inner">
        <h2>Not Sure What You Need?</h2>
        <p>Talk to our team — we'll assess your requirements and recommend the best solution at the best price.</p>
        <div class="cta-banner__btns">
            <a href="{{ route('contact') }}" class="btn btn--outline btn--lg">Contact Us</a>
            <a href="tel:+265999199399" class="btn btn--lg" style="background:var(--copper); color:var(--white);">
                <i class="fas fa-phone"></i> +265 999 19 93 99
            </a>
        </div>
    </div>
</section>

@endsection
