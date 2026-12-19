<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $siteSettings['site_name'] ?? 'FESCON 2027' }} | Modibbo Adama University, Yola</title>
  <meta name="description" content="International Conference on {{ $siteSettings['conference_title'] ?? 'Environmental Sustainability, Security and Development' }}. {{ $siteSettings['institution_name'] ?? '' }}." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  <style>
    :root {
      --forest-900: {{ $siteSettings['theme_primary'] ?? '#0a3125' }};
      --forest-800: {{ $siteSettings['theme_primary'] ?? '#0a3125' }};
      --forest-700: {{ $siteSettings['theme_primary_light'] ?? '#15803d' }};
      --forest-600: {{ $siteSettings['theme_primary_light'] ?? '#15803d' }};
      --gold-500: {{ $siteSettings['theme_accent'] ?? '#e5a00d' }};
      --gold-400: {{ $siteSettings['theme_accent'] ?? '#e5a00d' }};
      --navy-950: {{ $siteSettings['theme_navy'] ?? '#0b1324' }};
      --navy-900: {{ $siteSettings['theme_navy'] ?? '#0b1324' }};
    }
  </style>
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <!-- Sticky Navigation -->
  <header class="site-header" id="top">
    <div class="container nav-container">
      <a href="#top" class="brand" aria-label="MAU Faculty of Environmental Sciences Conference Home">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="40" height="40" rx="10" fill="currentColor" fill-opacity="0.14"/>
            <path d="M20 8C13.5 11.5 10 17.5 10 23.5C10 28.5 14 32 20 32C26 32 30 28.5 30 23.5C30 17.5 26.5 11.5 20 8Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
            <path d="M20 14V31" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M20 20L25 16.5M20 25L15 21.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
        </span>
        <span class="brand-text">
          <strong>{{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</strong>
          <span>MAU, Yola &middot; Environmental Sciences</span>
        </span>
      </a>

      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="primaryNav">
        <span></span><span></span><span></span>
      </button>

      <nav class="primary-nav" id="primaryNav" aria-label="Primary navigation">
        <ul>
          <li><a href="#about">About</a></li>
          <li><a href="#sub-themes">Sub-Themes</a></li>
          <li><a href="#speakers">Speakers</a></li>
          <li><a href="#abstracts">Abstracts</a></li>
          <li><a href="#dates">Dates</a></li>
          <li><a href="#registration">Fees</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>

        @auth
          <div style="display:flex;gap:8px;align-items:center;">
            @if(auth()->user()->canAccessAdmin())
              <a href="{{ route('admin.dashboard') }}" class="btn btn-gold btn-sm">Admin Panel</a>
            @else
              <a href="{{ route('participant.dashboard') }}" class="btn btn-primary btn-sm nav-cta">Participant Portal</a>
            @endif
          </div>
        @else
          <div style="display:flex;gap:8px;align-items:center;">
            <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm">Sign In</a>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm nav-cta">Sign Up</a>
          </div>
        @endauth
      </nav>
    </div>
  </header>

  <main id="main-content">
    <!-- Hero Section -->
    <section class="hero" aria-labelledby="hero-title">
      <div class="hero-media" aria-hidden="true">
        <img src="{{ asset('assets/hero-bg.jpg') }}" alt="" class="hero-bg-img" />
        <div class="hero-overlay"></div>
      </div>

      <div class="container hero-content">
        <div class="hero-top-bar">
          <div class="institution-pill">
            <span class="dot" aria-hidden="true"></span>
            {{ $siteSettings['institution_name'] ?? 'Faculty of Environmental Sciences · Modibbo Adama University, Yola, Nigeria' }}
          </div>
          <span class="conference-badge">International Conference &middot; May 2027</span>
        </div>

        <div class="hero-grid">
          <div class="hero-main">
            <p class="hero-kicker">International Conference On</p>
            <h1 id="hero-title">{{ $siteSettings['conference_title'] ?? 'Environmental Sustainability, Security and Development' }}</h1>
            <p class="hero-subtitle">{{ $siteSettings['conference_subtitle'] ?? 'Pathways to Resilient Communities and Sustainable Futures' }}</p>

            <div class="hero-actions">
              <a href="{{ auth()->check() && !auth()->user()->canAccessAdmin() ? route('participant.abstracts.create') : route('register') }}" class="btn btn-gold btn-lg">
                <span>{{ auth()->check() && !auth()->user()->canAccessAdmin() ? 'Submit an Abstract' : 'Register & Submit Abstract' }}</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
              </a>
              <a href="{{ auth()->check() && !auth()->user()->canAccessAdmin() ? route('participant.payments.index') : '#registration' }}" class="btn btn-outline-light btn-lg">Registration &amp; Fees</a>
              <button type="button" class="btn btn-ghost-light btn-lg" id="openFlierBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                <span>Official Flier</span>
              </button>
            </div>
          </div>

          <aside class="hero-card" aria-label="Conference countdown and key information">
            <div class="countdown-header">
              <span class="eyebrow">Countdown to Opening Day</span>
              <span class="date-chip">{{ $siteSettings['conference_dates'] ?? '5 – 8 May 2027' }}</span>
            </div>
            <div class="countdown-grid" id="countdown" role="timer" aria-live="polite">
              <div class="countdown-item"><span class="countdown-num" id="cd-days">---</span><span class="countdown-label">Days</span></div>
              <div class="countdown-item"><span class="countdown-num" id="cd-hours">--</span><span class="countdown-label">Hours</span></div>
              <div class="countdown-item"><span class="countdown-num" id="cd-mins">--</span><span class="countdown-label">Mins</span></div>
              <div class="countdown-item"><span class="countdown-num" id="cd-secs">--</span><span class="countdown-label">Secs</span></div>
            </div>

            <div class="hero-meta-list">
              <div class="hero-meta-item">
                <span class="meta-icon" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </span>
                <div>
                  <span class="meta-label">Venue</span>
                  <strong>{{ $siteSettings['conference_venue'] ?? 'Modibbo Adama University, Yola, Adamawa State, Nigeria' }}</strong>
                </div>
              </div>
              <div class="hero-meta-item">
                <span class="meta-icon" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <div>
                  <span class="meta-label">Conference Chairman</span>
                  <strong>Prof. N. A. Udeani</strong>
                </div>
              </div>
              <div class="hero-meta-item">
                <span class="meta-icon" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                </span>
                <div>
                  <span class="meta-label">Submission Email</span>
                  <strong><a href="mailto:{{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}">{{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}</a></strong>
                </div>
              </div>
            </div>

            <button type="button" class="btn btn-calendar" id="downloadIcsBtn">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
              <span>Add Conference Dates to Calendar (.ics)</span>
            </button>
          </aside>
        </div>
      </div>
    </section>

    <!-- Quick Highlights Strip -->
    <section class="stats-strip" aria-label="Conference quick facts">
      <div class="container stats-grid">
        <div class="stat-item"><strong>1. Sign Up</strong><span>Create account &amp; verify email</span></div>
        <div class="stat-item"><strong>2. Submit Abstract</strong><span>Online review across 7 tracks</span></div>
        <div class="stat-item"><strong>3. Get Approved</strong><span>Instant email notification</span></div>
        <div class="stat-item"><strong>4. Make Payment</strong><span>Paystack, ZainPay or Bank</span></div>
      </div>
    </section>

    <!-- About: Objectives & Expected Outcomes -->
    <section class="section" id="about" aria-labelledby="about-heading">
      <div class="container">
        <div class="section-header">
          <span class="section-eyebrow">About the Conference</span>
          <h2 id="about-heading">Conference Objectives &amp; Expected Outcomes</h2>
          <p class="section-lead">
            The conference aims to provide an interdisciplinary platform for scholars, researchers, professionals, policymakers, development practitioners and communities to examine contemporary environmental challenges and develop practical pathways towards environmental sustainability, security and development.
          </p>
        </div>

        <div class="about-grid">
          <div class="panel objectives-panel">
            <div class="panel-header">
              <span class="panel-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
              </span>
              <h3>Specifically, the Conference Will:</h3>
            </div>
            <ol class="numbered-list">
              <li>Examine emerging environmental challenges and their implications for sustainability, security and development.</li>
              <li>Promote interdisciplinary research and knowledge exchange.</li>
              <li>Explore innovative approaches to climate change adaptation, disaster risk reduction and community resilience.</li>
              <li>Identify policy and institutional strategies for sustainable development.</li>
              <li>Strengthen collaboration among academia, government, industry, development partners and communities.</li>
              <li>Provide a platform for early-career researchers and students.</li>
              <li>Generate actionable recommendations for resilient communities and sustainable futures.</li>
            </ol>
          </div>

          <div class="panel outcomes-panel">
            <div class="panel-header">
              <span class="panel-icon outcomes-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
              </span>
              <h3>Expected Outcomes</h3>
            </div>
            <ul class="check-list">
              <li>Enhanced research and knowledge sharing.</li>
              <li>Policy recommendations for environmental sustainability and resilience.</li>
              <li>Strengthened partnerships and networks.</li>
              <li>Innovative solutions for sustainable development.</li>
              <li>Conference proceedings and special publications.</li>
              <li>Creation of a platform for continued collaboration.</li>
              <li>Increased engagement of young researchers and practitioners.</li>
              <li>Contributions to resilient and sustainable communities.</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Sub-Themes Section -->
    <section class="section section-alt" id="sub-themes" aria-labelledby="themes-heading">
      <div class="container">
        <div class="section-header section-header-row">
          <div>
            <span class="section-eyebrow">Research Tracks</span>
            <h2 id="themes-heading">Conference Sub-Themes</h2>
            <p class="section-lead">Explore the seven multidisciplinary tracks welcoming original research, case studies, policy papers, and review articles.</p>
          </div>
          <div class="theme-search-wrap">
            <label for="themeSearch" class="sr-only">Filter sub-themes or topics</label>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" id="themeSearch" placeholder="Search topics (e.g. GIS, climate, ceramics, AI)..." autocomplete="off" />
          </div>
        </div>

        <div class="themes-grid" id="themesGrid">
          @php
            $tracks = [
              ['01', 'theme-accent-1', 'Sub-Theme 1: Sustainable Architecture, Building and Resilient Built Environments', 'Sustainable Architecture, Building and Resilient Built Environments', [
                'Climate-responsive design',
                'Green buildings',
                'Sustainable construction',
                'Resilient housing',
                'Circular economy in construction',
                'Passive Design for thermal comfort',
                'Energy Efficient Buildings',
                'Vernacular Architecture & Cultural Sustainability',
                'Building Roof Rainwater harvesting',
                'Building adaptive reuse & Circular economy',
                'Healthy Buildings / Biophilic Design',
                'Green building rating system market',
              ], false],
              ['02', 'theme-accent-2', 'Sub-Theme 2: Geospatial Intelligence, Surveying and Digital Technologies for Sustainable Development', 'Geospatial Intelligence, Surveying and Digital Technologies for Sustainable Development', ['GIS and remote sensing', 'Spatial data and digital mapping', 'Land administration', 'AI and geospatial analytics', 'Digital technologies for environmental monitoring and management'], false],
              ['03', 'theme-accent-3', 'Sub-Theme 3: Sustainable Urban and Regional Planning, Smart Cities and Inclusive Development', 'Sustainable Urban and Regional Planning, Smart Cities and Inclusive Development', ['Sustainable urban growth and regional development', 'Climate-resilient cities and urban infrastructure', 'Smart cities and smart infrastructure', 'Sustainable mobility and transportation planning', 'Inclusive and participatory planning', 'Urban regeneration and environmental management', 'Renewable energy and circular economy in urban development', 'Social inclusion, green jobs and sustainable livelihoods'], false],
              ['04', 'theme-accent-4', 'Sub-Theme 4: Climate Change, Environmental Security and Disaster Risk Reduction', 'Climate Change, Environmental Security and Disaster Risk Reduction', ['Climate adaptation and mitigation', 'Environmental security', 'Disaster risk management', 'Early warning systems', 'Risk-sensitive planning', 'Climate-induced conflicts and resource security'], false],
              ['05', 'theme-accent-5', 'Sub-Theme 5: Nature-Based Solutions, Environmental Resources and Ecosystem Resilience', 'Nature-Based Solutions, Environmental Resources and Ecosystem Resilience', ['Ecosystem restoration', 'Biodiversity conservation', 'Water and land resources management', 'Sustainable land management', 'Community-based conservation', 'Nature-based approaches to climate adaptation'], false],
              ['06', 'theme-accent-6', 'Sub-Theme 6: Sustainable Industrial Design, Materials Innovation and Environmental Solutions', 'Sustainable Industrial Design, Materials Innovation and Environmental Solutions', ['Sustainable ceramics, production processes and material innovation', 'Sustainable textiles, fibres, fabrics and eco-friendly production', 'Graphic design for environmental awareness, sustainability communication and advocacy', 'Eco-design and environmentally responsible product development', 'Waste reduction, recycling, reuse and circular design', 'Sustainable materials and low-impact manufacturing', 'Design for climate resilience, environmental protection and sustainable livelihoods', 'Indigenous materials, cultural heritage and sustainable design practices'], false],
              ['07', 'theme-accent-7', 'Sub-Theme 7: Multidisciplinary Innovations for Sustainable Development', 'Multidisciplinary Innovations for Sustainable Development', ['Engineering and technology for sustainable infrastructure and energy', 'Physical and earth sciences, environmental physics and chemistry', 'Life sciences, ecology, agriculture and public health', 'Data science, artificial intelligence and emerging technologies', 'Social sciences, economics, law, policy and governance', 'Any other field relevant to environmental sustainability and development'], true],
            ];
          @endphp

          @foreach($tracks as [$num, $accent, $fullKey, $heading, $topics, $isWide])
            <article class="theme-card {{ $isWide ? 'theme-card-wide' : '' }}">
              <div class="theme-card-top">
                <span class="theme-num {{ $accent }}">{{ $num }}</span>
                <h3>{{ $heading }}</h3>
              </div>
              <ul class="topic-list {{ $isWide ? 'topic-list-cols' : '' }}">
                @foreach($topics as $topic)
                  <li>{{ $topic }}</li>
                @endforeach
              </ul>
              <a href="{{ auth()->check() && !auth()->user()->canAccessAdmin() ? route('participant.abstracts.create', ['theme' => $fullKey]) : route('register') }}" class="theme-submit-link">
                Submit abstract to Track {{ $num }} &rarr;
              </a>
            </article>
          @endforeach
        </div>
        <p class="empty-search-msg" id="emptySearchMsg" hidden>No sub-themes matched your search.</p>
      </div>
    </section>

    <!-- Speakers & Leadership Section -->
    <section class="section" id="speakers" aria-labelledby="speakers-heading">
      <div class="container">
        <div class="section-header">
          <span class="section-eyebrow">Distinguished Guests &amp; Leadership</span>
          <h2 id="speakers-heading">Conference Chairman, Keynote Speakers &amp; Lead Presenters</h2>
        </div>

        <div class="chairman-banner">
          <div class="speaker-avatar avatar-chairman" aria-hidden="true">NU</div>
          <div class="chairman-info">
            <span class="role-badge badge-navy">Conference Chairman</span>
            <h3>Prof. N. A. Udeani</h3>
            <p>Faculty of Environmental Sciences, Modibbo Adama University, Yola</p>
          </div>
        </div>

        <div class="speakers-group">
          <h3 class="group-label">Keynote Speakers</h3>
          <div class="speakers-grid">
            <article class="speaker-card">
              <div class="speaker-avatar avatar-keynote" aria-hidden="true">NM</div>
              <div class="speaker-body">
                <span class="role-badge badge-crimson">Keynote Speaker 1</span>
                <h4>Prof. Nasiru Idris Madugu</h4>
                <p>Nasarawa State University, Keffi</p>
              </div>
            </article>
            <article class="speaker-card">
              <div class="speaker-avatar avatar-keynote" aria-hidden="true">MM</div>
              <div class="speaker-body">
                <span class="role-badge badge-crimson">Keynote Speaker 2</span>
                <h4>Dr. Mahmud Sanusi Mohammed</h4>
                <p>Managing Director, Upper Benue River Basin Development Authority</p>
              </div>
            </article>
          </div>
        </div>

        <div class="speakers-group">
          <h3 class="group-label">Lead Paper Presenters</h3>
          <div class="speakers-grid">
            <article class="speaker-card">
              <div class="speaker-avatar avatar-lead-1" aria-hidden="true">AC</div>
              <div class="speaker-body">
                <span class="role-badge badge-emerald">Lead Paper Presenter 1</span>
                <h4>Prof. Augustine Clement</h4>
                <p>Vice-Chancellor, Adamawa State University, Mubi</p>
              </div>
            </article>
            <article class="speaker-card">
              <div class="speaker-avatar avatar-lead-2" aria-hidden="true">PS</div>
              <div class="speaker-body">
                <span class="role-badge badge-amber">Lead Paper Presenter 2</span>
                <h4>Surveyor Pwavidon Simon (FSNP)</h4>
                <p>Surveyor General of Adamawa State</p>
              </div>
            </article>
          </div>
        </div>

        <div class="speakers-group">
          <h3 class="group-label">International Paper Presenters</h3>
          <div class="speakers-grid">
            <article class="speaker-card">
              <div class="speaker-avatar avatar-lead-1" aria-hidden="true">IP1</div>
              <div class="speaker-body">
                <span class="role-badge badge-emerald">International Paper Presenter 1</span>
                <h4>Distinguished International Scholar</h4>
                <p>International Partner Institution &middot; Details to be announced</p>
              </div>
            </article>
            <article class="speaker-card">
              <div class="speaker-avatar avatar-lead-2" aria-hidden="true">IP2</div>
              <div class="speaker-body">
                <span class="role-badge badge-amber">International Paper Presenter 2</span>
                <h4>Distinguished International Scholar</h4>
                <p>International Partner Institution &middot; Details to be announced</p>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Call for Abstracts Section -->
    <section class="section section-dark" id="abstracts" aria-labelledby="abstracts-heading">
      <div class="container">
        <div class="abstracts-grid">
          <div class="abstracts-info">
            <span class="section-eyebrow eyebrow-gold">Call for Abstracts</span>
            <h2 id="abstracts-heading">Submission Guidelines</h2>
            <p class="section-lead light-lead">
              Authors are invited to submit abstracts of original research, case studies, policy papers and review articles related to the conference theme and sub-themes.
            </p>

            <div class="guidelines-grid">
              <div class="guideline-item">
                <span class="g-label">Word Count &amp; Spacing</span>
                <strong>Not more than 250 words (single spacing)</strong>
                <p>Include title, author(s), affiliation(s), and contact details.</p>
              </div>
              <div class="guideline-item">
                <span class="g-label">Submission Format</span>
                <strong>Microsoft Word (.doc / .docx) or PDF</strong>
                <p>Upload directly through your participant portal.</p>
              </div>
              <div class="guideline-item">
                <span class="g-label">Typography &amp; Language</span>
                <strong>Times New Roman, 12pt &middot; English</strong>
                <p>All submissions must be written in clear English.</p>
              </div>
              <div class="guideline-item">
                <span class="g-label">Keywords</span>
                <strong>3 – 5 Keywords</strong>
                <p>Placed immediately below the abstract body.</p>
              </div>
            </div>
          </div>

          <div class="abstract-helper-card">
            <h3>Online Submission Portal</h3>
            <p class="helper-desc">Create your free participant account to upload your abstract, track editorial review status in real time, receive email notifications upon approval, and pay your registration fee online.</p>
            <div style="display:flex;flex-direction:column;gap:12px;">
              @auth
                @if(auth()->user()->canAccessAdmin())
                  <a href="{{ route('admin.abstracts.index') }}" class="btn btn-gold btn-lg">Review Submitted Abstracts &rarr;</a>
                @else
                  <a href="{{ route('participant.abstracts.create') }}" class="btn btn-gold btn-lg">Submit Your Abstract Now &rarr;</a>
                  <a href="{{ route('participant.dashboard') }}" class="btn btn-outline-dark">Go to Participant Portal</a>
                @endif
              @else
                <a href="{{ route('register') }}" class="btn btn-gold btn-lg">Sign Up &amp; Submit Abstract &rarr;</a>
                <a href="{{ route('login') }}" class="btn btn-outline-dark">Already Registered? Sign In</a>
              @endauth
            </div>
            <p class="form-note" style="margin-top:16px;">
              Need help? Email <strong><a href="mailto:{{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}">{{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}</a></strong>.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Important Dates -->
    <section class="section" id="dates" aria-labelledby="dates-heading">
      <div class="container">
        <div class="section-header">
          <span class="section-eyebrow">Schedule &amp; Milestones</span>
          <h2 id="dates-heading">Important Dates</h2>
        </div>

        <ol class="timeline">
          <li class="timeline-item"><div class="timeline-card"><span class="timeline-date">10 January 2027</span><h3>Abstract Submission Opens</h3><p>Portal opens for original research, case studies, policy papers, and review articles.</p></div></li>
          <li class="timeline-item"><div class="timeline-card"><span class="timeline-date">15 March 2027</span><h3>Early Registration Deadline</h3><p>Complete early registration via Paystack, ZainPay, or Bank Transfer.</p></div></li>
          <li class="timeline-item"><div class="timeline-card"><span class="timeline-date">31 March 2027</span><h3>Notification of Acceptance</h3><p>Authors receive editorial review feedback and acceptance emails.</p></div></li>
          <li class="timeline-item"><div class="timeline-card"><span class="timeline-date">15 April 2027</span><h3>Full Paper Submission</h3><p>Deadline for full manuscripts for conference proceedings and special publications.</p></div></li>
          <li class="timeline-item"><div class="timeline-card"><span class="timeline-date">20 April 2027</span><h3>Final Registration Deadline</h3><p>Final date for all participant and presenter registrations.</p></div></li>
          <li class="timeline-item timeline-highlight"><div class="timeline-card"><span class="timeline-date">{{ $siteSettings['conference_dates'] ?? '5 – 8 May 2027' }}</span><h3>Conference Dates</h3><p>{{ $siteSettings['conference_venue'] ?? 'Modibbo Adama University, Yola, Adamawa State, Nigeria.' }}</p></div></li>
        </ol>
      </div>
    </section>

    <!-- Registration Fees & Payment Details -->
    <section class="section section-alt" id="registration" aria-labelledby="registration-heading">
      <div class="container">
        <div class="section-header">
          <span class="section-eyebrow">Registration &amp; Payment</span>
          <h2 id="registration-heading">Registration Fees &amp; Bank Details</h2>
          <p class="section-lead">Pay online instantly with Paystack or ZainPay from your dashboard, or remit to the official bank account below.</p>
        </div>

        <div class="fees-grid">
          <article class="fee-card fee-featured"><span class="fee-tag">Standard</span><h3>Local Participants</h3><p class="fee-price">₦30,000</p><p class="fee-desc">Academics, researchers, professionals, policymakers, and practitioners within Nigeria.</p></article>
          <article class="fee-card"><span class="fee-tag">Academic</span><h3>Students (Local)</h3><p class="fee-price">₦15,000</p><p class="fee-desc">Undergraduate and postgraduate students with valid student ID.</p></article>
          <article class="fee-card"><span class="fee-tag">Global</span><h3>International Participants</h3><p class="fee-price">US$100</p><p class="fee-desc">International scholars and development partners attending from outside Nigeria.</p></article>
          <article class="fee-card"><span class="fee-tag">Guest</span><h3>Accompanying Persons</h3><p class="fee-price">₦20,000</p><p class="fee-desc">Guests accompanying registered conference participants.</p></article>
        </div>

        <div class="payment-card">
          <div class="payment-header">
            <div>
              <span class="section-eyebrow eyebrow-emerald">Official Bank Account</span>
              <h3>Payment Details</h3>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
              <a href="{{ auth()->check() && !auth()->user()->canAccessAdmin() ? route('participant.payments.index') : route('register') }}" class="btn btn-gold btn-sm">Pay Online (Paystack / ZainPay)</a>
              <button type="button" class="btn btn-primary btn-sm copy-btn" data-copy="Account Name: {{ $siteSettings['bank_account_name'] ?? 'MAU ENVIRONMENTAL CONFERENCE' }} | Account Number: {{ $siteSettings['bank_account_number'] ?? '5601234567' }} | Bank: {{ $siteSettings['bank_name'] ?? 'First Bank Nigeria Plc.' }}">Copy Bank Details</button>
            </div>
          </div>

          <div class="payment-details-grid">
            <div class="payment-field"><span class="pf-label">Account Name</span><strong class="pf-value">{{ $siteSettings['bank_account_name'] ?? 'MAU ENVIRONMENTAL CONFERENCE' }}</strong></div>
            <div class="payment-field">
              <span class="pf-label">Account Number</span>
              <div class="pf-copy-row">
                <strong class="pf-value mono">{{ $siteSettings['bank_account_number'] ?? '5601234567' }}</strong>
                <button type="button" class="icon-copy-btn copy-btn" data-copy="{{ $siteSettings['bank_account_number'] ?? '5601234567' }}">Copy</button>
              </div>
            </div>
            <div class="payment-field"><span class="pf-label">Bank</span><strong class="pf-value">{{ $siteSettings['bank_name'] ?? 'First Bank Nigeria Plc.' }}</strong></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section class="section" id="contact" aria-labelledby="contact-heading">
      <div class="container">
        <div class="section-header">
          <span class="section-eyebrow">Get in Touch</span>
          <h2 id="contact-heading">Enquiries &amp; Conference Desk</h2>
        </div>

        <div class="contact-grid">
          <div class="contact-card">
            <div class="contact-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </div>
            <h3>Submission Email</h3>
            <p><a href="mailto:{{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}" class="contact-link">{{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}</a></p>
            <span class="contact-sub">Abstracts, full papers &amp; official correspondence</span>
          </div>

          <div class="contact-card">
            <div class="contact-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <h3>Enquiries / Contacts</h3>
            <ul class="phone-list">
              <li><a href="tel:08034463044">08034463044</a></li>
              <li><a href="tel:08036310993">08036310993</a></li>
              <li><a href="tel:+2348034931016">+234 803 493 1016</a></li>
              <li><a href="tel:08034608998">08034608998</a></li>
            </ul>
          </div>

          <div class="contact-card">
            <div class="contact-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
            </div>
            <h3>Conference Website &amp; Venue</h3>
            <p class="contact-link">www.mau.edu.ng/conference2026</p>
            <span class="contact-sub">{{ $siteSettings['conference_venue'] ?? 'Modibbo Adama University, Yola, Adamawa State, Nigeria' }}</span>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <p class="footer-tagline">“Building Knowledge, Partnerships and Innovative Solutions for a Resilient and Sustainable Future”</p>
        <p class="footer-org">{{ $siteSettings['institution_name'] ?? 'Faculty of Environmental Sciences · Modibbo Adama University, Yola, Nigeria' }}</p>
      </div>
      <div class="footer-links">
        <a href="{{ route('register') }}">Sign Up</a>
        <a href="{{ route('login') }}">Sign In</a>
        <a href="#sub-themes">Sub-Themes</a>
        <a href="#registration">Fees</a>
        <a href="{{ asset('assets/conference-flier.jpg') }}" download="MAU-FES-Conference-2027-Flier.jpg">Download Flier</a>
      </div>
    </div>
    <div class="container footer-bottom">
      <span>&copy; 2027 Faculty of Environmental Sciences, Modibbo Adama University, Yola.</span>
      <a href="#top" class="back-to-top">Back to top &uarr;</a>
    </div>
  </footer>

  <!-- Official Flier Modal -->
  <div class="modal" id="flierModal" role="dialog" aria-modal="true" aria-labelledby="flierModalTitle" hidden>
    <div class="modal-backdrop" id="flierBackdrop"></div>
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="flierModalTitle">Official Conference Flier</h3>
        <div class="modal-header-actions">
          <a href="{{ asset('assets/conference-flier.jpg') }}" download="MAU-FES-Conference-2027-Flier.jpg" class="btn btn-primary btn-sm">Download Flier</a>
          <button type="button" class="modal-close" id="closeFlierBtn" aria-label="Close flier preview">&times;</button>
        </div>
      </div>
      <div class="modal-body">
        <img src="{{ asset('assets/conference-flier.jpg') }}" alt="Official Conference Flier" />
      </div>
    </div>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite" hidden></div>
  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
