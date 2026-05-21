@extends('layouts.app')

@section('title', 'Contact Us — Famous Technology Plus')
@section('meta_description', 'Contact Famous Technology Plus in Lilongwe, Malawi. Call +265 999 19 93 99 or email famoustechplus@gmail.com for ICT and office equipment enquiries.')

@section('content')

<!-- ── PAGE HERO ─────────────────────────────────────────── -->
<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Contact</span>
            </div>
            <div class="section-label" style="color:var(--copper);">Get in Touch</div>
            <h1>Contact Us</h1>
            <p>Have a question or need a quote? Reach out to our team — we respond to all enquiries within 24 hours and are happy to assist.</p>
        </div>
    </div>
</section>

<!-- ── CONTACT MAIN ────────────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div class="contact-grid">

            <!-- Form -->
            <div class="contact-form">
                <h2 style="font-size:1.5rem; margin-bottom:8px;">Send Us a Message</h2>
                <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:28px;">Fill in your details below and we'll get back to you within 24 hours.</p>

                @if(session('success'))
                <div style="background:#E6F4EA; border:1px solid #A8D5B5; color:#2E7D52; padding:14px 18px; border-radius:var(--radius); margin-bottom:20px; font-size:0.875rem;">
                    <i class="fas fa-check-circle" style="margin-right:6px;"></i> {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" id="contactForm">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" placeholder="John" required value="{{ old('first_name') }}">
                            @error('first_name')<span style="color:#c0392b;font-size:0.8rem;">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" placeholder="Banda" required value="{{ old('last_name') }}">
                            @error('last_name')<span style="color:#c0392b;font-size:0.8rem;">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" placeholder="john@company.com" required value="{{ old('email') }}">
                        @error('email')<span style="color:#c0392b;font-size:0.8rem;">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="+265 999 000 000" value="{{ old('phone') }}">
                        </div>
                        <div class="form-group">
                            <label for="organization">Organization / Company</label>
                            <input type="text" id="organization" name="organization" placeholder="Your Company Ltd" value="{{ old('organization') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject / Service of Interest *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Select a subject…</option>
                            <optgroup label="Products">
                                <option value="Laptops & Computers" {{ old('subject')=='Laptops & Computers'?'selected':'' }}>Laptops & Computers</option>
                                <option value="Printers & Scanners" {{ old('subject')=='Printers & Scanners'?'selected':'' }}>Printers & Scanners</option>
                                <option value="Networking Products" {{ old('subject')=='Networking Products'?'selected':'' }}>Networking Products</option>
                                <option value="CCTV Cameras" {{ old('subject')=='CCTV Cameras'?'selected':'' }}>CCTV Cameras</option>
                                <option value="Solar Systems" {{ old('subject')=='Solar Systems'?'selected':'' }}>Solar Systems</option>
                                <option value="POS Equipment" {{ old('subject')=='POS Equipment'?'selected':'' }}>POS Equipment</option>
                                <option value="Office Furniture" {{ old('subject')=='Office Furniture'?'selected':'' }}>Office Furniture</option>
                                <option value="Stationery" {{ old('subject')=='Stationery'?'selected':'' }}>Stationery</option>
                            </optgroup>
                            <optgroup label="Services">
                                <option value="Hardware Maintenance" {{ old('subject')=='Hardware Maintenance'?'selected':'' }}>Hardware Maintenance</option>
                                <option value="Network Installation" {{ old('subject')=='Network Installation'?'selected':'' }}>Network Installation</option>
                                <option value="CCTV Installation" {{ old('subject')=='CCTV Installation'?'selected':'' }}>CCTV Installation</option>
                                <option value="Server Management" {{ old('subject')=='Server Management'?'selected':'' }}>Server Management</option>
                                <option value="Solar Installation" {{ old('subject')=='Solar Installation'?'selected':'' }}>Solar Installation</option>
                                <option value="Internet Services" {{ old('subject')=='Internet Services'?'selected':'' }}>Internet Services</option>
                                <option value="PBX Systems" {{ old('subject')=='PBX Systems'?'selected':'' }}>PBX Systems</option>
                            </optgroup>
                            <option value="General Enquiry" {{ old('subject')=='General Enquiry'?'selected':'' }}>General Enquiry</option>
                            <option value="Request a Quote" {{ old('subject')=='Request a Quote'?'selected':'' }}>Request a Quote</option>
                        </select>
                        @error('subject')<span style="color:#c0392b;font-size:0.8rem;">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" placeholder="Tell us what you need — quantity, specifications, timeline, budget…" required>{{ old('message') }}</textarea>
                        @error('message')<span style="color:#c0392b;font-size:0.8rem;">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="btn btn--primary btn--lg" style="width:100%; justify-content:center;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                    <p style="font-size:0.78rem; color:var(--text-muted); margin-top:12px; text-align:center;">
                        We respond to all enquiries within 24 hours.
                    </p>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info">
                <div class="contact-info-card">
                    <div class="contact-info-card__icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4>Physical Address</h4>
                        <p>Behind Road Traffic<br>Julekha Complex<br>P.O. Box 30241, Lilongwe</p>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-card__icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <h4>Phone Number</h4>
                        <a href="tel:+265999199399">+265 999 19 93 99</a>
                        <p style="margin-top:4px; font-size:0.8rem;">Mon–Fri, 8am–5pm</p>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-card__icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4>Email Address</h4>
                        <a href="mailto:famoustechplus@gmail.com">famoustechplus@gmail.com</a>
                        <p style="margin-top:4px; font-size:0.8rem;">We reply within 24 hours</p>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-card__icon"><i class="fab fa-whatsapp"></i></div>
                    <div>
                        <h4>WhatsApp</h4>
                        <a href="https://wa.me/265999199399">+265 999 19 93 99</a>
                        <p style="margin-top:4px; font-size:0.8rem;">Chat with us on WhatsApp</p>
                    </div>
                </div>

                <!-- Business hours -->
                <div style="background:var(--white); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px;">
                    <h4 style="font-size:0.95rem; margin-bottom:16px; display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-clock" style="color:var(--blue);"></i> Business Hours
                    </h4>
                    <div style="display:flex;flex-direction:column;gap:8px;font-size:0.85rem;">
                        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Monday – Friday</span><span style="font-weight:500;">8:00am – 5:00pm</span></div>
                        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Saturday</span><span style="font-weight:500;">9:00am – 1:00pm</span></div>
                        <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Sunday</span><span style="color:var(--text-muted);">Closed</span></div>
                    </div>
                    <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--border); font-size:0.82rem; color:var(--text-muted);">
                        <i class="fas fa-circle" style="color:#2E7D52; font-size:0.5rem; margin-right:5px;"></i>
                        Emergency support available on call 24 hours
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── MAP / LOCATION ─────────────────────────────────────── -->
<section style="background:var(--light); padding:60px 0;">
    <div class="container">
        <div class="section__header section__header--center" style="margin-bottom:36px;">
            <div class="section-label">Find Us</div>
            <h2>Our Location</h2>
            <p style="color:var(--text-muted); margin-top:8px;">We are located behind the Road Traffic Department in Julekha Complex, Lilongwe.</p>
        </div>
        <div style="background:var(--dark); border-radius:var(--radius-lg); overflow:hidden; height:380px; display:flex; align-items:center; justify-content:center; border:1px solid var(--border);">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3862.5!2d33.7797!3d-13.9795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zLTEzLjk3OTUsIDMzLjc3OTc!5e0!3m2!1sen!2smw!4v1680000000000!5m2!1sen!2smw"
                width="100%"
                height="380"
                style="border:0; display:block;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        <div style="text-align:center; margin-top:20px;">
            <a href="https://maps.google.com/?q=Julekha+Complex+Lilongwe+Malawi" target="_blank" class="btn btn--primary">
                <i class="fas fa-directions"></i> Get Directions
            </a>
        </div>
    </div>
</section>

<!-- ── FAQ ───────────────────────────────────────────────── -->
<section class="section">
    <div class="container" style="max-width:800px;">
        <div class="section__header section__header--center">
            <div class="section-label">FAQs</div>
            <h2>Common Questions</h2>
        </div>
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach([
                ['Do you offer delivery?', 'Yes. We deliver goods to our clients. Furniture delivery is typically within two to four weeks. ICT equipment and stationery delivery timelines vary — contact us for details.'],
                ['Can you source specific products not listed on your website?', 'Absolutely. We can source virtually any ICT product, office equipment, or stationery item. Contact us with your specifications and we will provide a quote.'],
                ['Do you offer warranty on products?', 'Yes. As authorized resellers for brands like HP, Dell, IBM, and Cisco, all products come with the manufacturer\'s standard warranty. Extended warranty options may be available.'],
                ['Do you provide on-site repair services?', 'Yes. We offer out-call repair services for both hardware and software problems at client premises. All emergency calls are returned within 24 hours.'],
                ['Do you supply both wholesale and retail?', 'Yes. We supply on both a wholesale and retail basis to retailers, organizations, government ministries, NGOs, and the private sector.'],
            ] as $faq)
            <details style="background:var(--white); border:1px solid var(--border); border-radius:var(--radius-lg); padding:20px 24px; cursor:pointer;">
                <summary style="font-family:var(--font-display); font-weight:600; font-size:0.95rem; list-style:none; display:flex; justify-content:space-between; align-items:center;">
                    {{ $faq[0] }}
                    <i class="fas fa-plus" style="color:var(--blue); font-size:0.8rem; flex-shrink:0;"></i>
                </summary>
                <p style="margin-top:14px; color:var(--text-muted); font-size:0.875rem; line-height:1.75;">{{ $faq[1] }}</p>
            </details>
            @endforeach
        </div>
    </div>
</section>

@endsection
