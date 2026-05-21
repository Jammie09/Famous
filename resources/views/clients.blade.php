@extends('layouts.app')

@section('title', 'Our Clients — Famous Technology Plus')
@section('meta_description', 'Famous Technology Plus has successfully served 18+ major clients including banks, NGOs, government institutions and private companies across Malawi.')

@section('content')

<!-- ── PAGE HERO ─────────────────────────────────────────── -->
<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Clients</span>
            </div>
            <div class="section-label" style="color:var(--copper);">Our Portfolio</div>
            <h1>Clients We've Served</h1>
            <p>Since 2017, Famous Technology Plus has successfully executed contracts for over 18 organizations — from major banks and NGOs to government institutions and private companies across Malawi.</p>
        </div>
    </div>
</section>

<!-- ── STATS BAR ──────────────────────────────────────────── -->
<div style="background:var(--light); border-bottom:1px solid var(--border); padding:24px 0;">
    <div class="container">
        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:24px; text-align:center;">
            @foreach([
                ['18+','Clients Served'],
                ['100%','Satisfaction Rate'],
                ['8+','Years Active'],
                ['6+','Sectors Covered'],
            ] as $stat)
            <div>
                <div style="font-family:var(--font-display); font-size:2rem; font-weight:800; color:var(--blue);">{{ $stat[0] }}</div>
                <div style="font-size:0.8rem; color:var(--text-muted); margin-top:2px;">{{ $stat[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- ── CLIENTS TABLE ─────────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div class="section__header">
            <div class="section-label">Executed Contracts</div>
            <h2>Our Client Portfolio</h2>
            <p style="color:var(--text-muted); margin-top:10px;">All clients are satisfied with the products which Famous Technology Plus supplied, delivered, and installed.</p>
        </div>

        <div class="clients-table-card">
            <table class="clients-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Organization</th>
                        <th>Service Rendered</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['01','Centenary Bank Limited','Supply, Delivery & Installation of Server Accessories','Lilongwe City Centre'],
                        ['02','Wealth Net Finance','Supply and Delivery of Servers','Private Bag B445, Lilongwe'],
                        ['03','Compassion International Malawi','Supply and Delivery of Goods','Malawi'],
                        ['04','NOCMA','Supply and Delivery of Computers','Lilongwe, Malawi'],
                        ['05','NVITUS','Supply, Delivery & Installation of Windows Software','Lilongwe'],
                        ['06','MSILIKALI SACCO','Supply and Delivery of Network Accessories','Malawi'],
                        ['07','Alliance One Tobacco Malawi','Supply and Installation of Server Accessories','Malawi'],
                        ['08','Malawi College of Health Sciences','Supply and Delivery of Network Accessories','Central Office'],
                        ['09','National Registration Bureau','Supply and Delivery of ICT Equipment','Malawi'],
                        ['10','PYXUS Agriculture Malawi Limited','Supply and Delivery of ICT Equipment','Malawi'],
                        ['11','Southern Region Waterboard','Supply and Delivery of Server and Software','Malawi'],
                        ['12','United Nations Development Programme','Supply and Delivery of 2D Scanners','Malawi'],
                        ['13','Smallholder Farmers Fertilizer Revolving Fund','Supply and Delivery of Server and Firewall','Malawi'],
                        ['14','Tobacco Commission','Supply and Delivery of ICT Equipment','Malawi'],
                        ['15','SFFRFM','Supply and Delivery of ICT Equipment','Malawi'],
                        ['16','JCM Power','Supply and Delivery of ICT Equipment','Malawi'],
                        ['17','Maula Prison Malawi','Supply and Delivery of Routes and Software','Malawi'],
                        ['18','Legal Aid Malawi','Supply and Delivery of Software','Malawi'],
                    ] as $client)
                    <tr>
                        <td>{{ $client[0] }}</td>
                        <td>{{ $client[1] }}</td>
                        <td>{{ $client[2] }}</td>
                        <td>{{ $client[3] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Sectors -->
        <div style="margin-top:60px;">
            <div class="section__header section__header--center">
                <div class="section-label">Sectors</div>
                <h2>Industries We Serve</h2>
            </div>
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; max-width:900px; margin:0 auto;">
                @foreach([
                    ['fas fa-university','Banking & Finance','Centenary Bank, Wealth Net Finance'],
                    ['fas fa-globe','International Organizations','UNDP, Compassion International'],
                    ['fas fa-landmark','Government Institutions','NOCMA, National Registration Bureau, Tobacco Commission'],
                    ['fas fa-leaf','Agriculture','PYXUS Agriculture, SFFRFM, Alliance One Tobacco'],
                    ['fas fa-droplet','Utilities & Infrastructure','Southern Region Waterboard'],
                    ['fas fa-scale-balanced','Legal & Justice','Legal Aid Malawi, Maula Prison'],
                ] as $sector)
                <div style="background:var(--white); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; text-align:center;">
                    <div style="width:52px;height:52px;background:var(--blue-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:var(--blue);font-size:1.2rem;">
                        <i class="{{ $sector[0] }}"></i>
                    </div>
                    <h4 style="font-size:0.95rem; margin-bottom:6px;">{{ $sector[1] }}</h4>
                    <p style="font-size:0.78rem; color:var(--text-muted);">{{ $sector[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- ── TESTIMONIAL ─────────────────────────────────────────── -->
<section class="section section--light">
    <div class="container">
        <div style="max-width:700px; margin:0 auto; text-align:center;">
            <div class="section-label" style="justify-content:center;">Client Satisfaction</div>
            <h2>What Our Clients Say</h2>
            <div style="background:var(--white); border-radius:var(--radius-lg); padding:48px; margin-top:36px; border:1px solid var(--border); position:relative;">
                <div style="position:absolute;top:-1px;left:60px;right:60px;height:3px;background:linear-gradient(90deg,var(--blue),var(--copper));border-radius:0 0 3px 3px;"></div>
                <i class="fas fa-quote-left" style="font-size:2rem;color:var(--blue);opacity:0.2;display:block;margin-bottom:12px;"></i>
                <p style="font-size:1.1rem; line-height:1.85; color:var(--text); font-style:italic;">
                    "All clients are satisfied with the products which Famous Technology Plus supply, deliver, and install."
                </p>
                <p style="margin-top:20px; font-size:0.85rem; color:var(--text-muted);">— Company Client Record, Famous Technology Plus Profile</p>
            </div>
        </div>
    </div>
</section>

<!-- ── CTA ───────────────────────────────────────────────── -->
<section class="cta-banner">
    <div class="cta-banner__inner">
        <h2>Join Our Growing Client Base</h2>
        <p>Whether you're a bank, NGO, government ministry, or private business — we have the right ICT solution for you.</p>
        <div class="cta-banner__btns">
            <a href="{{ route('contact') }}" class="btn btn--outline btn--lg">Get a Quote</a>
            <a href="{{ route('services') }}" class="btn btn--lg" style="background:var(--copper); color:var(--white);">View Services</a>
        </div>
    </div>
</section>

@endsection
