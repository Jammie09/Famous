@extends('layouts.app')

@section('title', 'Products — Famous Technology Plus')
@section('meta_description', 'Browse ICT products, computers, printers, networking, CCTV, solar systems, POS equipment, office furniture and stationery — Famous Technology Plus Malawi.')

@section('content')

<!-- ── PAGE HERO ─────────────────────────────────────────── -->
<section class="hero" style="min-height: auto; padding: 70px 0;">

    {{-- background layers --}}
    <div class="hero__grid-pattern"></div>

    {{-- image bleeds to the right edge of the section --}}
    <div class="hero__image">
        <img src="{{ asset('images/hero/productshero.png') }}" alt="Products Overview">
    </div>

    <div class="container">
        <div class="hero__inner" style="padding: 0;">
            <div>
                <div class="breadcrumb" style="margin-bottom: 16px;">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Products</span>
                </div>
                <div class="section-label" style="color:var(--copper);">Our Range</div>
                <h1>Products &amp; Equipment</h1>
                <p class="hero__sub">A comprehensive range of ICT equipment, office solutions, and infrastructure products — all sourced from leading global manufacturers at competitive prices.</p>
            </div>
        </div>
    </div>

</section>

<!-- ── QUICK NAV ──────────────────────────────────────────── -->
<div style="background:var(--light); border-bottom:1px solid var(--border); position:sticky; top:68px; z-index:90;">
    <div class="container">
        <div style="display:flex; gap:4px; overflow-x:auto; padding:12px 0; scrollbar-width:none;">
            @foreach([
                ['#laptops','fas fa-laptop','Computers'],
                ['#printers','fas fa-print','Printers'],
                ['#networking','fas fa-network-wired','Networking'],
                ['#cctv','fas fa-video','CCTV'],
                ['#solar','fas fa-solar-panel','Solar'],
                ['#pos','fas fa-cash-register','POS'],
                ['#furniture','fas fa-chair','Furniture'],
                ['#stationery','fas fa-pen-ruler','Stationery'],
            ] as $item)
            <a href="{{ $item[0] }}" style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;padding:8px 16px;border-radius:var(--radius);font-size:0.82rem;font-weight:500;color:var(--text);text-decoration:none;transition:all 0.2s;">
                <i class="{{ $item[1] }}" style="color:var(--blue);"></i> {{ $item[2] }}
            </a>
            @endforeach
        </div>
    </div>
</div>

<section class="section">
    <div class="container">

<!-- ── Laptops & Computers ───────────────────────── -->
<div class="product-section" id="computers">
    <div class="product-section__header">
        <div>
            <div class="section-label">Category 01</div>
            <h2>Computers</h2>
        </div>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Request Stock</a>
    </div>
    <p style="color:var(--text-muted); margin-bottom:28px; max-width:680px;">We supply many computers and computer accessories from all major brands.</p>
    <div class="product-grid">

        {{-- Laptops tile --}}
<div class="product-card product-card--rotator">
    <div class="product-card__img">
        <img src="{{ asset('images/products/computers/laptop/laptop.png') }}"  alt="Laptop" class="rotator-img active">
        <img src="{{ asset('images/products/computers/laptop/laptop2.png') }}" alt="Laptop 2" class="rotator-img">
        <img src="{{ asset('images/products/computers/laptop/laptop3.png') }}" alt="Laptop 3" class="rotator-img">
    </div>
    <h4>Laptops &amp; Computers</h4>
    <p>HP, Dell, Lenovo, Acer, MSI &amp; more</p>
    <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
</div>

{{-- Desktop Computers --}}
<div class="product-card product-card--rotator">
    <div class="product-card__img">
        <img src="{{ asset('images/products/computers/desktop/desktop1.png') }}" alt="Desktop 1" class="rotator-img active">
        <img src="{{ asset('images/products/computers/desktop/desktop2.png') }}" alt="Desktop 2" class="rotator-img">
        <img src="{{ asset('images/products/computers/desktop/desktop3.png') }}" alt="Desktop 3" class="rotator-img">
    </div>
    <h4>Desktop Computers</h4>
    <p>Branded &amp; custom-built tower PCs</p>
    <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
</div>

{{-- Processors & RAM --}}
<div class="product-card product-card--rotator">
    <div class="product-card__img">
        <img src="{{ asset('images/products/computers/processor/processor1.png') }}" alt="Processor 1" class="rotator-img active">
        <img src="{{ asset('images/products/computers/processor/processor2.png') }}" alt="Processor 2" class="rotator-img">
        <img src="{{ asset('images/products/computers/processor/processor3.png') }}" alt="Processor 3" class="rotator-img">
    </div>
    <h4>Processors &amp; RAM</h4>
    <p>Intel CPUs, memory modules</p>
    <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
</div>

{{-- Storage Solutions --}}
<div class="product-card product-card--rotator">
    <div class="product-card__img">
        <img src="{{ asset('images/products/computers/storage/hdd1.png') }}"      alt="HDD"      class="rotator-img active">
        <img src="{{ asset('images/products/computers/storage/ssd.png') }}"      alt="SSD"      class="rotator-img">
        <img src="{{ asset('images/products/computers/storage/external.png') }}" alt="External" class="rotator-img">
    </div>
    <h4>Storage Solutions</h4>
    <p>HDDs, SSDs, external enclosures</p>
    <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
</div>

{{-- LCD Monitors --}}
<div class="product-card product-card--rotator">
    <div class="product-card__img">
        <img src="{{ asset('images/products/computers/monitor/monitor1.png') }}" alt="Monitor 1" class="rotator-img active">
        <img src="{{ asset('images/products/computers/monitor/monitor2.png') }}" alt="Monitor 2" class="rotator-img">
        <img src="{{ asset('images/products/computers/monitor/monitor3.png') }}" alt="Monitor 3" class="rotator-img">
    </div>
    <h4>LCD Monitors</h4>
    <p>Various sizes and resolutions</p>
    <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
</div>

{{-- UPS Systems --}}
<div class="product-card product-card--rotator">
    <div class="product-card__img">
        <img src="{{ asset('images/products/computers/ups/ups1.png') }}" alt="UPS 1" class="rotator-img active">
        <img src="{{ asset('images/products/computers/ups/ups2.png') }}" alt="UPS 2" class="rotator-img">
        <img src="{{ asset('images/products/computers/ups/ups3.png') }}" alt="UPS 3" class="rotator-img">
    </div>
    <h4>UPS Systems</h4>
    <p>Uninterruptible power supplies</p>
    <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
</div>

{{-- Graphics Cards --}}
<div class="product-card product-card--rotator">
    <div class="product-card__img">
        <img src="{{ asset('images/products/computers/gpu/graphic.png') }}" alt="GPU 1" class="rotator-img active">
        <img src="{{ asset('images/products/computers/gpu/graphics.png') }}" alt="GPU 2" class="rotator-img">
        <img src="{{ asset('images/products/computers/gpu/graphic2.png') }}" alt="GPU 3" class="rotator-img">
    </div>
    <h4>Graphics Cards</h4>
    <p>Gaming &amp; professional GPUs</p>
    <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
</div>

{{-- Motherboards --}}
<div class="product-card product-card--rotator">
    <div class="product-card__img">
        <img src="{{ asset('images/products/computers/motherboard/mb1.png') }}" alt="Motherboard 1" class="rotator-img active">
        <img src="{{ asset('images/products/computers/motherboard/mb2.png') }}" alt="Motherboard 2" class="rotator-img">
        <img src="{{ asset('images/products/computers/motherboard/mb3.png') }}" alt="Motherboard 3" class="rotator-img">
    </div>
    <h4>Motherboards</h4>
    <p>Compatible with all major sockets</p>
    <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
</div>


    </div>
</div>




        <!-- ── Printers ──────────────────────────────────── -->
<div class="product-section" id="printers">
    <div class="product-section__header">
        <div>
            <div class="section-label">Category 02</div>
            <h2>Printers, Fax &amp; Scanners</h2>
        </div>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Request Stock</a>
    </div>
    <p style="color:var(--text-muted); margin-bottom:28px; max-width:680px;">From desktop inkjet printers to heavy-duty laser multifunction units — we supply printers and consumables from all major brands.</p>
    <div class="product-grid">

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/printers/laser/laser1.png') }}" alt="Laser Printer 1" class="rotator-img active">
                <img src="{{ asset('images/products/printers/laser/laser2.png') }}" alt="Laser Printer 2" class="rotator-img">
                <img src="{{ asset('images/products/printers/laser/laser3.png') }}" alt="Laser Printer 3" class="rotator-img">
            </div>
            <h4>Laser Printers</h4>
            <p>HP, Canon, Kyocera &amp; more</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/printers/inkjet/inkjet1.png') }}" alt="Inkjet 1" class="rotator-img active">
                <img src="{{ asset('images/products/printers/inkjet/inkjet2.png') }}" alt="Inkjet 2" class="rotator-img">
                <img src="{{ asset('images/products/printers/inkjet/inkjet3.png') }}" alt="Inkjet 3" class="rotator-img">
            </div>
            <h4>Inkjet Printers</h4>
            <p>Epson, Canon, HP ranges</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/printers/mfp/mfp1.png') }}" alt="MFP 1" class="rotator-img active">
                <img src="{{ asset('images/products/printers/mfp/mfp2.png') }}" alt="MFP 2" class="rotator-img">
                <img src="{{ asset('images/products/printers/mfp/mfp3.png') }}" alt="MFP 3" class="rotator-img">
            </div>
            <h4>Multifunction Printers</h4>
            <p>Print, scan, copy &amp; fax</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/printers/scanner/scan1.png') }}" alt="Scanner 1" class="rotator-img active">
                <img src="{{ asset('images/products/printers/scanner/scan2.png') }}" alt="Scanner 2" class="rotator-img">
                <img src="{{ asset('images/products/printers/scanner/scan3.png') }}" alt="Scanner 3" class="rotator-img">
            </div>
            <h4>Scanners</h4>
            <p>Document &amp; photo scanners</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/printers/toner/ton1.png') }}" alt="Toner 1" class="rotator-img active">
                <img src="{{ asset('images/products/printers/toner/ton2.png') }}" alt="Toner 2" class="rotator-img">
                <img src="{{ asset('images/products/printers/toner/ton3.png') }}" alt="Toner 3" class="rotator-img">
            </div>
            <h4>Toner Cartridges</h4>
            <p>Genuine &amp; compatible cartridges</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/printers/ink/ink1.png') }}" alt="Ink 1" class="rotator-img active">
                <img src="{{ asset('images/products/printers/ink/ink2.png') }}" alt="Ink 2" class="rotator-img">
                <img src="{{ asset('images/products/printers/ink/ink3.png') }}" alt="Ink 3" class="rotator-img">
            </div>
            <h4>Ink Cartridges</h4>
            <p>All brands and models</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

    </div>
    <div style="background:var(--light); border-radius:var(--radius); padding:16px 20px; margin-top:20px; font-size:0.85rem; color:var(--text-muted);">
        <strong style="color:var(--dark);">Brands we carry:</strong> Brother • Dell • HP • Panasonic • Samsung • Xerox • Sharp • Canon • Okidata • Toshiba • Lexmark • Pitney Bowes • Konica Minolta • Epson • Kyocera
    </div>
</div>

<!-- ── Networking ─────────────────────────────────── -->
<div class="product-section" id="networking">
    <div class="product-section__header">
        <div>
            <div class="section-label">Category 03</div>
            <h2>Networking Products</h2>
        </div>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Request Stock</a>
    </div>
    <p style="color:var(--text-muted); margin-bottom:28px; max-width:680px;">Complete networking equipment from CISCO and other industry-leading brands — for home, SME and enterprise environments.</p>
    <div class="product-grid">

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/networking/router/router1.png') }}" alt="Router 1" class="rotator-img active">
                <img src="{{ asset('images/products/networking/router/router2.png') }}" alt="Router 2" class="rotator-img">
                <img src="{{ asset('images/products/networking/router/router3.png') }}" alt="Router 3" class="rotator-img">
            </div>
            <h4>Wireless Routers</h4>
            <p>Home &amp; enterprise grade</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/networking/switch/switch1.png') }}" alt="Switch 1" class="rotator-img active">
                <img src="{{ asset('images/products/networking/switch/switch2.png') }}" alt="Switch 2" class="rotator-img">
                <img src="{{ asset('images/products/networking/switch/switch3.png') }}" alt="Switch 3" class="rotator-img">
            </div>
            <h4>Network Switches</h4>
            <p>Managed &amp; unmanaged switches</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/networking/accesspoint/ap1.png') }}" alt="Access Point 1" class="rotator-img active">
                <img src="{{ asset('images/products/networking/accesspoint/ap2.png') }}" alt="Access Point 2" class="rotator-img">
                <img src="{{ asset('images/products/networking/accesspoint/ap3.png') }}" alt="Access Point 3" class="rotator-img">
            </div>
            <h4>Access Points</h4>
            <p>Indoor &amp; outdoor WiFi</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/networking/firewall/fw1.jpg') }}" alt="Firewall 1" class="rotator-img active">
                <img src="{{ asset('images/products/networking/firewall/fw2.png') }}" alt="Firewall 2" class="rotator-img">
                <img src="{{ asset('images/products/networking/firewall/fw3.jpg') }}" alt="Firewall 3" class="rotator-img">
            </div>
            <h4>Firewalls</h4>
            <p>SOPHOS, Cisco &amp; more</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/networking/cable/cable1.png') }}" alt="Cable 1" class="rotator-img active">
                <img src="{{ asset('images/products/networking/cable/cable2.png') }}" alt="Cable 2" class="rotator-img">
                <img src="{{ asset('images/products/networking/cable/cable3.png') }}" alt="Cable 3" class="rotator-img">
            </div>
            <h4>Cables &amp; Connectors</h4>
            <p>Cat5e, Cat6, fibre</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/networking/adapters/adapter1.png') }}" alt="Adapter 1" class="rotator-img active">
                <img src="{{ asset('images/products/networking/adapters/adapter2.png') }}" alt="Adapter 2" class="rotator-img">
                <img src="{{ asset('images/products/networking/adapters/adapter3.png') }}" alt="Adapter 3" class="rotator-img">
            </div>
            <h4>Network Adapters</h4>
            <p>PCI &amp; USB adapters</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

    </div>
</div>

<!-- ── CCTV ────────────────────────────────────────── -->
<div class="product-section" id="cctv">
    <div class="product-section__header">
        <div>
            <div class="section-label">Category 04</div>
            <h2>CCTV Cameras &amp; Server Computers</h2>
        </div>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Request Stock</a>
    </div>
    <div class="product-grid">

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/cctv/dome/dome1.png') }}" alt="Dome 1" class="rotator-img active">
                <img src="{{ asset('images/products/cctv/dome/dome2.png') }}" alt="Dome 2" class="rotator-img">
                <img src="{{ asset('images/products/cctv/dome/dome3.png') }}" alt="Dome 3" class="rotator-img">
            </div>
            <h4>Dome Cameras</h4>
            <p>Indoor surveillance cameras</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/cctv/bullet/bullet1.png') }}" alt="Bullet 1" class="rotator-img active">
                <img src="{{ asset('images/products/cctv/bullet/bullet2.png') }}" alt="Bullet 2" class="rotator-img">
                <img src="{{ asset('images/products/cctv/bullet/bullet3.png') }}" alt="Bullet 3" class="rotator-img">
            </div>
            <h4>Bullet Cameras</h4>
            <p>Outdoor weatherproof cameras</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/cctv/dvr/dvr1.png') }}" alt="DVR 1" class="rotator-img active">
                <img src="{{ asset('images/products/cctv/dvr/dvr2.png') }}" alt="DVR 2" class="rotator-img">
                <img src="{{ asset('images/products/cctv/dvr/dvr3.png') }}" alt="DVR 3" class="rotator-img">
            </div>
            <h4>DVR/NVR Recorders</h4>
            <p>Digital video recording systems</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/cctv/servers/server1.png') }}" alt="Server 1" class="rotator-img active">
                <img src="{{ asset('images/products/cctv/servers/server2.png') }}" alt="Server 2" class="rotator-img">
                <img src="{{ asset('images/products/cctv/servers/server3.png') }}" alt="Server 3" class="rotator-img">
            </div>
            <h4>Server Computers</h4>
            <p>Dell &amp; HP rack servers</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/cctv/antivirus/av1.png') }}" alt="Antivirus 1" class="rotator-img active">
                <img src="{{ asset('images/products/cctv/antivirus/av2.png') }}" alt="Antivirus 2" class="rotator-img">
                <img src="{{ asset('images/products/cctv/antivirus/av3.png') }}" alt="Antivirus 3" class="rotator-img">
            </div>
            <h4>Antivirus Software</h4>
            <p>Kaspersky, Norton, Avast &amp; more</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/cctv/accessories/acc1.png') }}" alt="Accessory 1" class="rotator-img active">
                <img src="{{ asset('images/products/cctv/accessories/acc2.png') }}" alt="Accessory 2" class="rotator-img">
                <img src="{{ asset('images/products/cctv/accessories/acc4.png') }}" alt="Accessory 3" class="rotator-img">
            </div>
            <h4>Server Accessories</h4>
            <p>Rack rails, cables &amp; PDUs</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

    </div>
    <div style="background:var(--light); border-radius:var(--radius); padding:16px 20px; margin-top:20px; font-size:0.85rem; color:var(--text-muted);">
        <strong style="color:var(--dark);">Antivirus brands:</strong> Panda • McAfee • BullGuard • Webroot • Kaspersky • Avira • F-Secure • G Data • Norton • ESET NOD32 • AVG • Bitdefender • Avast • Trend Micro • VIPRE
    </div>
</div>

<!-- ── Solar ──────────────────────────────────────── -->
<div class="product-section" id="solar">
    <div class="product-section__header">
        <div>
            <div class="section-label">Category 05</div>
            <h2>Solar Backup Systems</h2>
        </div>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Request Stock</a>
    </div>
    <p style="color:var(--text-muted); margin-bottom:28px; max-width:680px;">Complete solar power solutions for homes, offices and institutions. We supply SAKO, SUNARK and Safan branded equipment.</p>
    <div class="product-grid">

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/solar/panels/panel1.png') }}" alt="Panel 1" class="rotator-img active">
                <img src="{{ asset('images/products/solar/panels/panel2.png') }}" alt="Panel 2" class="rotator-img">
                <img src="{{ asset('images/products/solar/panels/panel3.png') }}" alt="Panel 3" class="rotator-img">
            </div>
            <h4>Solar Panels</h4>
            <p>Monocrystalline &amp; polycrystalline</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/solar/inverters/inv1.png') }}" alt="Inverter 1" class="rotator-img active">
                <img src="{{ asset('images/products/solar/inverters/inv2.png') }}" alt="Inverter 2" class="rotator-img">
                <img src="{{ asset('images/products/solar/inverters/inv3.png') }}" alt="Inverter 3" class="rotator-img">
            </div>
            <h4>Inverters</h4>
            <p>SAKO, SUNARK MPPT inverters</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/solar/batteries/bat1.png') }}" alt="Battery 1" class="rotator-img active">
                <img src="{{ asset('images/products/solar/batteries/bat2.png') }}" alt="Battery 2" class="rotator-img">
                <img src="{{ asset('images/products/solar/batteries/bat3.png') }}" alt="Battery 3" class="rotator-img">
            </div>
            <h4>Lithium Batteries</h4>
            <p>48v 100ah, SAKO LI-WALL 24v 200Ah</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/solar/connectors/mc4-1.png') }}" alt="MC4 1" class="rotator-img active">
                <img src="{{ asset('images/products/solar/connectors/mc4-2.png') }}" alt="MC4 2" class="rotator-img">
                <img src="{{ asset('images/products/solar/connectors/mc4-3.png') }}" alt="MC4 3" class="rotator-img">
            </div>
            <h4>MC4 Connectors</h4>
            <p>Y-branch &amp; extension cables</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/solar/cables/cable1.png') }}" alt="Cable 1" class="rotator-img active">
                <img src="{{ asset('images/products/solar/cables/cable2.png') }}" alt="Cable 2" class="rotator-img">
                <img src="{{ asset('images/products/solar/cables/cable3.png') }}" alt="Cable 3" class="rotator-img">
            </div>
            <h4>Solar Cables</h4>
            <p>Red &amp; black DC cable sets</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/solar/controllers/charge1.png') }}" alt="MPPT 1" class="rotator-img active">
                <img src="{{ asset('images/products/solar/controllers/charge2.png') }}" alt="MPPT 2" class="rotator-img">
                <img src="{{ asset('images/products/solar/controllers/charge3.png') }}" alt="MPPT 3" class="rotator-img">
            </div>
            <h4>Charge Controllers</h4>
            <p>MPPT solar charge controllers</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

    </div>
</div>

<!-- ── POS ────────────────────────────────────────── -->
<div class="product-section" id="pos">
    <div class="product-section__header">
        <div>
            <div class="section-label">Category 06</div>
            <h2>Point of Sale Systems &amp; Equipment</h2>
        </div>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Request Stock</a>
    </div>
    <div class="product-grid">

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/pos/terminals/pos1.png') }}" alt="POS 1" class="rotator-img active">
                <img src="{{ asset('images/products/pos/terminals/pos2.png') }}" alt="POS 2" class="rotator-img">
                <img src="{{ asset('images/products/pos/terminals/pos3.png') }}" alt="POS 3" class="rotator-img">
            </div>
            <h4>POS Terminals</h4>
            <p>Touch-screen POS systems</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/pos/printers/rp1.png') }}" alt="Receipt Printer 1" class="rotator-img active">
                <img src="{{ asset('images/products/pos/printers/rp2.png') }}" alt="Receipt Printer 2" class="rotator-img">
                <img src="{{ asset('images/products/pos/printers/rp3.png') }}" alt="Receipt Printer 3" class="rotator-img">
            </div>
            <h4>Thermal Printers</h4>
            <p>80mm receipt printers</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/pos/scanners/scan1.png') }}" alt="Scanner 1" class="rotator-img active">
                <img src="{{ asset('images/products/pos/scanners/scan2.png') }}" alt="Scanner 2" class="rotator-img">
                <img src="{{ asset('images/products/pos/scanners/scan3.png') }}" alt="Scanner 3" class="rotator-img">
            </div>
            <h4>Barcode Scanners</h4>
            <p>1D &amp; 2D scanners</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/pos/drawers/cd1.png') }}" alt="Cash Drawer 1" class="rotator-img active">
                <img src="{{ asset('images/products/pos/drawers/cd2.png') }}" alt="Cash Drawer 2" class="rotator-img">
                <img src="{{ asset('images/products/pos/drawers/cd3.png') }}" alt="Cash Drawer 3" class="rotator-img">
            </div>
            <h4>Cash Drawers</h4>
            <p>Heavy-duty cash drawers</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/pos/software/soft1.png') }}" alt="Software 1" class="rotator-img active">
                <img src="{{ asset('images/products/pos/software/soft2.png') }}" alt="Software 2" class="rotator-img">
                <img src="{{ asset('images/products/pos/software/soft3.png') }}" alt="Software 3" class="rotator-img">
            </div>
            <h4>POS Software</h4>
            <p>Integrated software solutions</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/pos/readers/cr1.png') }}" alt="Card Reader 1" class="rotator-img active">
                <img src="{{ asset('images/products/pos/readers/cr2.png') }}" alt="Card Reader 2" class="rotator-img">
                <img src="{{ asset('images/products/pos/readers/cr3.png') }}" alt="Card Reader 3" class="rotator-img">
            </div>
            <h4>Card Readers</h4>
            <p>EMV chip &amp; contactless readers</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

    </div>
</div>

<!-- ── Furniture ──────────────────────────────────── -->
<div class="product-section" id="furniture">
    <div class="product-section__header">
        <div>
            <div class="section-label">Category 07</div>
            <h2>Office, School &amp; Home Furniture</h2>
        </div>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Request Stock</a>
    </div>
    <p style="color:var(--text-muted); margin-bottom:28px; max-width:680px;">We supply and install quality furniture with on-site repair service and delivery within two to four weeks.</p>
    <div class="product-grid">

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/furniture/exchair/ex1.png') }}" alt="Chair 1" class="rotator-img active">
                <img src="{{ asset('images/products/furniture/exchair/ex2.png') }}" alt="Chair 2" class="rotator-img">
                <img src="{{ asset('images/products/furniture/exchair/ex3.png') }}" alt="Chair 3" class="rotator-img">
            </div>
            <h4>Executive Chairs</h4>
            <p>Leather &amp; mesh office chairs</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/furniture/exdesk/exd1.png') }}" alt="Desk 1" class="rotator-img active">
                <img src="{{ asset('images/products/furniture/exdesk/exd2.png') }}" alt="Desk 2" class="rotator-img">
                <img src="{{ asset('images/products/furniture/exdesk/exd3.png') }}" alt="Desk 3" class="rotator-img">
            </div>
            <h4>Executive Desks</h4>
            <p>L-shape &amp; straight-line desks</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/furniture/ctable/ctable1.png') }}" alt="Conference 1" class="rotator-img active">
                <img src="{{ asset('images/products/furniture/ctable/ctable2.png') }}" alt="Conference 2" class="rotator-img">
                <img src="{{ asset('images/products/furniture/ctable/ctable3.png') }}" alt="Conference 3" class="rotator-img">
            </div>
            <h4>Conference Tables</h4>
            <p>Meeting room furniture sets</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/furniture/shelves/shelf1.png') }}" alt="Shelf 1" class="rotator-img active">
                <img src="{{ asset('images/products/furniture/shelves/shelf2.png') }}" alt="Shelf 2" class="rotator-img">
                <img src="{{ asset('images/products/furniture/shelves/shelf3.png') }}" alt="Shelf 3" class="rotator-img">
            </div>
            <h4>Bookshelves</h4>
            <p>Wooden office bookshelves</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/furniture/cabinets/cab1.png') }}" alt="Cabinet 1" class="rotator-img active">
                <img src="{{ asset('images/products/furniture/cabinets/cab2.png') }}" alt="Cabinet 2" class="rotator-img">
                <img src="{{ asset('images/products/furniture/cabinets/cab3.png') }}" alt="Cabinet 3" class="rotator-img">
            </div>
            <h4>Filing Cabinets</h4>
            <p>2, 3 &amp; 4 drawer steel cabinets</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/furniture/chairs/staff/chair1.png') }}" alt="Staff Chair 1" class="rotator-img active">
                <img src="{{ asset('images/products/furniture/chairs/staff/chair2.png') }}" alt="Staff Chair 2" class="rotator-img">
                <img src="{{ asset('images/products/furniture/chairs/staff/chair3.png') }}" alt="Staff Chair 3" class="rotator-img">
            </div>
            <h4>Staff Chairs</h4>
            <p>Fabric mesh task chairs</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

    </div>
</div>

<!-- ── Stationery ─────────────────────────────────── -->
<div class="product-section" id="stationery">
    <div class="product-section__header">
        <div>
            <div class="section-label">Category 08</div>
            <h2>Office &amp; School Stationery</h2>
        </div>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Request Stock</a>
    </div>
    <p style="color:var(--text-muted); margin-bottom:28px; max-width:680px;">Complete supply and delivery of office and school stationery to satisfy your institution's needs — on time.</p>
    <div class="product-grid">

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/stationery/pens/pen1.png') }}" alt="Pen 1" class="rotator-img active">
                <img src="{{ asset('images/products/stationery/pens/pen2.png') }}" alt="Pen 2" class="rotator-img">
                <img src="{{ asset('images/products/stationery/pens/pen3.png') }}" alt="Pen 3" class="rotator-img">
            </div>
            <h4>Pens &amp; Markers</h4>
            <p>BIC, Staedtler &amp; others</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/stationery/notebooks/nb1.png') }}" alt="Notebook 1" class="rotator-img active">
                <img src="{{ asset('images/products/stationery/notebooks/nb2.png') }}" alt="Notebook 2" class="rotator-img">
                <img src="{{ asset('images/products/stationery/notebooks/nb3.png') }}" alt="Notebook 3" class="rotator-img">
            </div>
            <h4>Notebooks &amp; Reams</h4>
            <p>A4/A5 books, manuscript books</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/stationery/folders/folder1.png') }}" alt="Folder 1" class="rotator-img active">
                <img src="{{ asset('images/products/stationery/folders/folder2.png') }}" alt="Folder 2" class="rotator-img">
                <img src="{{ asset('images/products/stationery/folders/folder3.png') }}" alt="Folder 3" class="rotator-img">
            </div>
            <h4>Files &amp; Folders</h4>
            <p>Arch levers, suspension files</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/stationery/staplers/stapler1.png') }}" alt="Stapler 1" class="rotator-img active">
                <img src="{{ asset('images/products/stationery/staplers/stapler2.png') }}" alt="Stapler 2" class="rotator-img">
                <img src="{{ asset('images/products/stationery/staplers/stapler3.png') }}" alt="Stapler 3" class="rotator-img">
            </div>
            <h4>Staplers &amp; Punches</h4>
            <p>Office binding equipment</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/stationery/cutting/cut1.png') }}" alt="Cutter 1" class="rotator-img active">
                <img src="{{ asset('images/products/stationery/cutting/cut2.png') }}" alt="Cutter 2" class="rotator-img">
                <img src="{{ asset('images/products/stationery/cutting/cut3.png') }}" alt="Cutter 3" class="rotator-img">
            </div>
            <h4>Cutting Equipment</h4>
            <p>Guillotines &amp; paper trimmers</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

        <div class="product-card product-card--rotator">
            <div class="product-card__img">
                <img src="{{ asset('images/products/stationery/toner/toner1.png') }}" alt="Toner 1" class="rotator-img active">
                <img src="{{ asset('images/products/stationery/toner/toner2.png') }}" alt="Toner 2" class="rotator-img">
                <img src="{{ asset('images/products/stationery/toner/toner3.png') }}" alt="Toner 3" class="rotator-img">
            </div>
            <h4>Toner &amp; Ink</h4>
            <p>Cartridges for all brands</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--sm">Enquire</a>
        </div>

    </div>
</div>

    </div>
</section>

<!-- ── CTA ───────────────────────────────────────────────── -->
<section class="cta-banner">
    <div class="cta-banner__inner">
        <h2>Can't Find What You Need?</h2>
        <p>Contact us — we can source virtually any ICT product or office supply at competitive prices.</p>
        <div class="cta-banner__btns">
            <a href="{{ route('contact') }}" class="btn btn--outline btn--lg">Send an Enquiry</a>
            <a href="tel:+265999199399" class="btn btn--lg" style="background:var(--copper); color:var(--white);">
                <i class="fas fa-phone"></i> Call Us
            </a>
        </div>
    </div>
</section>

@endsection
