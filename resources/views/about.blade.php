@extends('layouts.app')

@section('title', 'About Us — Famous Technology Plus')
@section('meta_description', 'Learn about Famous Technology Plus — Lilongwe-based ICT company incorporated in 2017, serving government, NGOs and businesses across Malawi.')

@section('content')

<!-- ── PAGE HERO ─────────────────────────────────────────── -->
<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>About Us</span>
            </div>
            <div class="section-label" style="color:var(--copper);">Who We Are</div>
            <h1>About Famous Technology Plus</h1>
            <p>A dynamic Lilongwe-based ICT company incorporated in 2017 — bridging the gap between quality technology and affordability in Malawi.</p>
        </div>
    </div>
</section>

<!-- ── INTRO ──────────────────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div class="about-intro">
            <div class="about-intro__body">
                <div class="section-label">Our Introduction</div>
                <h2>Malawi's Trusted ICT &amp; Office Solutions Partner</h2>
                <p style="color:var(--text-muted); margin:16px 0; line-height:1.85;">
                    Famous Technology Plus deals in the distribution and supply of ICT Equipment, Office Equipment, Networking Products, Antivirus Software, Microsoft Software, Office Furniture, and Stationery. Maintaining quality control is our prime concern so our customers receive superior quality products.
                </p>
                <p style="color:var(--text-muted); margin-bottom:16px; line-height:1.85;">
                    Famous is there to fill a gap associated with high prices due to inflation and devaluation of the Kwacha. Despite these economic hurdles, we endeavour to supply high-quality products at competitive prices for a long time to come.
                </p>
                <p style="color:var(--text-muted); line-height:1.85;">
                    Incorporated in 2017 with The Registrar of Companies, we have an office in Lilongwe with a strategic plan to expand to other towns and regions. Our products are sourced from the USA, UK, South Africa, the Middle East, and Malawi.
                </p>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:28px;">
                    <div style="background:var(--light); border-radius:var(--radius); padding:20px;">
                        <div style="font-family:var(--font-display); font-size:1.6rem; font-weight:800; color:var(--blue);">2017</div>
                        <div style="font-size:0.82rem; color:var(--text-muted); margin-top:2px;">Year Incorporated</div>
                    </div>
                    <div style="background:var(--light); border-radius:var(--radius); padding:20px;">
                        <div style="font-family:var(--font-display); font-size:1.6rem; font-weight:800; color:var(--blue);">8+</div>
                        <div style="font-size:0.82rem; color:var(--text-muted); margin-top:2px;">Permanent Employees</div>
                    </div>
                    <div style="background:var(--light); border-radius:var(--radius); padding:20px;">
                        <div style="font-family:var(--font-display); font-size:1.6rem; font-weight:800; color:var(--copper);">18+</div>
                        <div style="font-size:0.82rem; color:var(--text-muted); margin-top:2px;">Clients Served</div>
                    </div>
                    <div style="background:var(--light); border-radius:var(--radius); padding:20px;">
                        <div style="font-family:var(--font-display); font-size:1.6rem; font-weight:800; color:var(--copper);">10+</div>
                        <div style="font-size:0.82rem; color:var(--text-muted); margin-top:2px;">Services Offered</div>
                    </div>
                </div>
            </div>

            <div class="about-intro__visual">
                <div class="about-intro__img-box">
                    <i class="fas fa-building" style="font-size:8rem;"></i>
                    <h3 style="color:var(--white); margin-top:16px; font-size:1.2rem;">Famous Technology Plus</h3>
                    <p style="color:rgba(255,255,255,0.6); font-size:0.85rem; margin-top:6px;">Julekha Complex, Lilongwe</p>
                </div>
                <div class="about-badge">
                    <div class="about-badge__num">8+</div>
                    <div class="about-badge__label">Years of Excellence</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── MISSION ────────────────────────────────────────────── -->
<section class="section section--light">
    <div class="container">
        <div style="max-width:780px; margin:0 auto; text-align:center;">
            <div class="section-label" style="justify-content:center;">
                <span style="display:none;"></span>Our Mission
            </div>
            <h2 style="margin-bottom:1.5rem;">What Drives Us</h2>
            <div style="background:var(--white); border-radius:var(--radius-lg); padding:48px; border:1px solid var(--border); position:relative;">
                <div style="position:absolute; top:-1px; left:40px; right:40px; height:3px; background:linear-gradient(90deg, var(--blue), var(--copper)); border-radius:0 0 3px 3px;"></div>
                <i class="fas fa-quote-left" style="font-size:2.5rem; color:var(--blue); opacity:0.2; display:block; margin-bottom:16px;"></i>
                <p style="font-size:1.1rem; line-height:1.9; color:var(--text); font-style:italic;">
                    The mission at Famous Tech Plus is to add value and contribute to our client's long-term success and competitive strength. This is accomplished by helping clients identify solutions that improve performance, assisting in implementing those solutions, and by aiding in managing the subsequent change.
                </p>
                <p style="font-size:1rem; line-height:1.85; color:var(--text-muted); margin-top:16px; font-style:italic;">
                    We also believe that the success of every project will be determined by the consideration given during the selection of a competent vendor. We possess a proven ability to deliver and are committed to providing quality products.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ── MANAGEMENT TEAM ─────────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div class="section__header section__header--center">
            <div class="section-label">Our People</div>
            <h2>Management Team</h2>
            <p style="color:var(--text-muted); max-width:480px; margin:10px auto 0;">
                Famous Technology Plus is led by an experienced and dedicated management team committed to excellence.
            </p>
        </div>

        <div class="team-grid">
            <div class="team-card animate-up">
                <div class="team-card__avatar">IM</div>
                <h4>Isaac Maulidi</h4>
                <p>Director</p>
            </div>
            <div class="team-card animate-up">
                <div class="team-card__avatar">GS</div>
                <h4>Gift Sawanga</h4>
                <p>Administrator</p>
            </div>
            <div class="team-card animate-up">
                <div class="team-card__avatar">PS</div>
                <h4>Patrick C. Saidi</h4>
                <p>Marketing Manager</p>
            </div>
            <div class="team-card animate-up">
                <div class="team-card__avatar">HJ</div>
                <h4>Harun Juma</h4>
                <p>IT Manager</p>
            </div>
        </div>
    </div>
</section>

<!-- ── SWOT / STRENGTHS ───────────────────────────────────── -->
<section class="section section--light">
    <div class="container">
        <div class="section__header section__header--center">
            <div class="section-label">Our Position</div>
            <h2>Strengths &amp; Opportunities</h2>
        </div>
        <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:24px; max-width:900px; margin:0 auto;">
            <div style="background:var(--white); border-radius:var(--radius-lg); padding:32px; border:1px solid var(--border);">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:16px;">
                    <div style="width:36px;height:36px;background:var(--blue-light);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--blue);">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 style="font-size:1.05rem;">Our Strengths</h3>
                </div>
                <ul style="display:flex;flex-direction:column;gap:10px;">
                    @foreach([
                        'Knowledge, experience & diversity of shareholders',
                        'Sound financial management skills',
                        'Innovative supplying & installation processes',
                        'High quality, competitively priced product range',
                        'Cheaper sources of high-quality products',
                    ] as $item)
                    <li style="display:flex;gap:10px;font-size:0.875rem;color:var(--text);">
                        <i class="fas fa-check-circle" style="color:var(--blue);margin-top:2px;flex-shrink:0;"></i>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>

            <div style="background:var(--white); border-radius:var(--radius-lg); padding:32px; border:1px solid var(--border);">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:16px;">
                    <div style="width:36px;height:36px;background:rgba(184,132,106,0.15);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--copper);">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 style="font-size:1.05rem;">Opportunities</h3>
                </div>
                <ul style="display:flex;flex-direction:column;gap:10px;">
                    @foreach([
                        'Government support for SMEs through new legislation',
                        'Everyday-use products with huge market potential',
                        'Growing ICT adoption across Malawi',
                        'SME supply gap left by large international firms',
                        'Regional expansion beyond Lilongwe',
                    ] as $item)
                    <li style="display:flex;gap:10px;font-size:0.875rem;color:var(--text);">
                        <i class="fas fa-arrow-trend-up" style="color:var(--copper);margin-top:2px;flex-shrink:0;"></i>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ── CTA ───────────────────────────────────────────────── -->
<section class="cta-banner">
    <div class="cta-banner__inner">
        <h2>Work With Us</h2>
        <p>Whether you're a small business, NGO, or government institution — we have the right solution for you.</p>
        <div class="cta-banner__btns">
            <a href="{{ route('contact') }}" class="btn btn--outline btn--lg">Get in Touch</a>
            <a href="{{ route('services') }}" class="btn btn--lg" style="background:var(--copper); color:var(--white);">Our Services</a>
        </div>
    </div>
</section>

@endsection
