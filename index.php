<?php
$currentPage = 'index.php';
$pageTitle = 'Abhyudaya CMS | Your Single-Window Growth Partner';
$pageDescription = 'End-to-end business consulting, operational management and specialized advisory solutions for sustainable growth across Karnataka.';
$pageKey = 'home';
$isServicePage = false;
require __DIR__ . '/header.php';
?>
    <main>
        <section aria-labelledby="hero-title" class="hero" id="home">
            <div class="container-xl hero-grid">
                <div class="hero-copy">
                    <p class="hero-company">Abhyudaya Consultants &amp; Management Services</p>
                    <h1 id="hero-title">Your Single-Window <span>Growth Partner</span></h1>
                    <p class="hero-description">End-to-end business consulting, operational management, and specialized advisory solutions for sustainable growth.</p>
                    <div class="hero-actions">
                        <a class="btn-brand btn-green" href="#services">Explore Our Services <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                        <a class="btn-brand btn-outline" href="contact.php"><i aria-hidden="true" class="bi bi-telephone"></i> Contact Us</a>
                    </div>
                    <ul class="hero-capabilities">
                        <li><i aria-hidden="true" class="bi bi-bullseye"></i>Strategic<br />Advisory</li>
                        <li><i aria-hidden="true" class="bi bi-layers-fill"></i>Project<br />Execution</li>
                        <li><i aria-hidden="true" class="bi bi-leaf-fill"></i>Sustainable<br />Growth</li>
                    </ul>
                </div>
                <div class="hero-visual">
                    <!-- Each panel shows a different part of hero-collage.webp -->
                    <svg aria-label="Industrial plant, solar farm and eco-resort" class="hero-panels" role="img" viewBox="-10 0 760 860">
                        <g transform="translate(205 72)"><g class="hero-panel"><g clip-path="url(#panelClip)"><image height="1092" href="assets/images/hero-collage.webp" width="1177" x="-218" y="-192" /></g><use class="panel-edge" href="#panelShape" /></g></g>
                        <g transform="translate(262 330)"><g class="hero-panel"><g clip-path="url(#panelClip)"><image height="1092" href="assets/images/hero-collage.webp" width="1177" x="-247" y="-524" /></g><use class="panel-edge" href="#panelShape" /></g></g>
                        <g transform="translate(116 594)"><g class="hero-panel"><g clip-path="url(#panelClip)"><image height="1092" href="assets/images/hero-collage.webp" width="1177" x="-469" y="-790" /></g><use class="panel-edge" href="#panelShape" /></g></g>
                    </svg>
                    <img alt="" class="hero-person" height="1536" src="assets/images/hero-person.webp" width="1024" />
                    <svg aria-hidden="true" class="leaf leaf-a"><use href="#leaf" /></svg>
                    <svg aria-hidden="true" class="leaf leaf-b"><use href="#leaf" /></svg>
                    <svg aria-hidden="true" class="leaf leaf-c"><use href="#leaf" /></svg>
                </div>
            </div>
            <svg aria-hidden="true" class="hero-wave" preserveAspectRatio="none" viewBox="0 0 1440 170">
                <path d="M0 34C250 132 520 128 800 96C1080 64 1260 24 1440 0V70L0 130Z" fill="url(#ribbonFill)" />
                <path d="M0 58C260 146 540 140 820 110C1090 82 1270 44 1440 26V80L0 130Z" fill="#fff" fill-opacity=".75" />
                <path d="M0 74C260 154 540 148 820 118C1090 90 1270 54 1440 38V190H0Z" fill="#f7f8fa" />
            </svg>
        </section>

        <section class="page-section about-section" id="about">
            <div class="container-xl about-grid">
                <div class="about-copy">
                    <span class="eyebrow">Who We Are</span>
                    <h2>Integrated Expertise. <br />Practical Execution. <br /><span class="accent">Sustainable Growth.</span></h2>
                    <p>Abhyudaya Consultants &amp; Management Services (Abhyudaya CMS) is a multidisciplinary consulting and management company offering integrated solutions across business operations, property and asset management, industrial engineering, financial advisory and sustainable development.</p>
                    <p>We bridge the gap between strategic planning and on-ground execution by supporting clients throughout their journey &ndash; from feasibility studies and planning to project implementation, asset management and operational support.</p>
                    <a class="btn-brand btn-navy about-toggle" href="about.php">Read More <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                </div>
                <svg aria-label="Consultants reviewing project plans around a table" class="about-visual" role="img" viewBox="0 0 660 450">
                    <defs>
                        <path d="M128 22H606Q648 22 638 62L564 392Q555 430 516 430H38Q-4 430 6 390L80 60Q89 22 128 22Z" id="aboutShape" />
                        <clipPath id="aboutClip"><use href="#aboutShape" /></clipPath>
                    </defs>
                    <path class="about-frame" d="M28 250L72 52Q82 8 126 8H320" />
                    <path class="about-frame" d="M632 190L586 398Q576 442 532 442H330" />
                    <g clip-path="url(#aboutClip)"><image height="434" href="assets/images/service-1.webp" preserveAspectRatio="xMidYMid slice" width="652" x="0" y="10" /></g>
                    <use class="about-edge" href="#aboutShape" />
                </svg>
            </div>
        </section>

        <section class="page-section services-section" id="services">
            <svg aria-hidden="true" class="sprig sprig-left"><use href="#sprig" /></svg>
            <svg aria-hidden="true" class="sprig sprig-right"><use href="#sprig" /></svg>
            <div class="container-xl">
                <div class="section-heading">
                    <span class="eyebrow">What We Do</span>
                    <h2>Comprehensive Solutions for Business, Assets &amp; Development</h2>
                    <p>We bring together expertise across multiple business verticals to provide a single-window approach to consulting, management and project execution.</p>
                </div>
                <div class="service-grid">
                    <article class="service-card" id="service-1">
                        <div class="service-media"><svg aria-hidden="true" preserveAspectRatio="xMidYMid slice" viewBox="226 186 352 201"><image height="1092" href="assets/images/hero-collage.webp" width="1177" /></svg></div>
                        <div class="service-body">
                            <div class="service-head"><i aria-hidden="true" class="bi bi-gear-wide-connected service-icon"></i><span aria-hidden="true" class="service-number">01</span></div>
                            <h3>Strategic Business Engineering</h3>
                            <p class="service-detail">Transforming business ideas into structured opportunities through feasibility studies, strategic planning, industrial engineering and turnkey project execution.</p>
                            <a aria-label="Explore Service: Strategic Business Engineering" class="service-open" href="strategic-business-engineering.php">Explore Service <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card" id="service-2">
                        <div class="service-media"><img alt="" height="512" loading="lazy" src="assets/images/service-2.webp" width="768" /></div>
                        <div class="service-body">
                            <div class="service-head"><i aria-hidden="true" class="bi bi-buildings service-icon"></i><span aria-hidden="true" class="service-number">02</span></div>
                            <h3>Operational &amp; Institution Management</h3>
                            <p class="service-detail">Streamlining business operations through property management, facility administration, operational outsourcing, vendor coordination and NRI asset management.</p>
                            <a aria-label="Explore Service: Operational &amp; Institution Management" class="service-open" href="operational-institution-management.php">Explore Service <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card" id="service-3">
                        <div class="service-media"><img alt="" height="512" loading="lazy" src="assets/images/service-3.webp" width="768" /></div>
                        <div class="service-body">
                            <div class="service-head"><i aria-hidden="true" class="bi bi-graph-up-arrow service-icon"></i><span aria-hidden="true" class="service-number">03</span></div>
                            <h3>Financial &amp; Investment Advisory</h3>
                            <p class="service-detail">Supporting informed financial decisions through investment consultation, financial planning, enterprise capital support and strategic advisory.</p>
                            <a aria-label="Explore Service: Financial &amp; Investment Advisory" class="service-open" href="financial-investment-advisory.php">Explore Service <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card" id="service-4">
                        <div class="service-media"><img alt="" height="512" loading="lazy" src="assets/images/service-4.webp" width="768" /></div>
                        <div class="service-body">
                            <div class="service-head"><i aria-hidden="true" class="bi bi-sun service-icon"></i><span aria-hidden="true" class="service-number">04</span></div>
                            <h3>Renewable Energy Solutions</h3>
                            <p class="service-detail">Supporting sustainable energy development through commercial solar solutions, energy efficiency initiatives and clean energy infrastructure projects.</p>
                            <a aria-label="Explore Service: Renewable Energy Solutions" class="service-open" href="renewable-energy-solutions.php">Explore Service <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card" id="service-5">
                        <div class="service-media"><img alt="" height="512" loading="lazy" src="assets/images/service-5.webp" width="768" /></div>
                        <div class="service-body">
                            <div class="service-head"><i aria-hidden="true" class="bi bi-flower1 service-icon"></i><span aria-hidden="true" class="service-number">05</span></div>
                            <h3>Soil Health &amp; Agricultural Advisory</h3>
                            <p class="service-detail">Improving agricultural productivity through soil restoration, irrigation planning, crop management, plantation development and sustainable farming practices.</p>
                            <a aria-label="Explore Service: Soil Health &amp; Agricultural Advisory" class="service-open" href="soil-health-agricultural-advisory.php">Explore Service <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card" id="service-6">
                        <div class="service-media"><img alt="" height="512" loading="lazy" src="assets/images/service-6.webp" width="768" /></div>
                        <div class="service-body">
                            <div class="service-head"><i aria-hidden="true" class="bi bi-house-door service-icon"></i><span aria-hidden="true" class="service-number">06</span></div>
                            <h3>Agri-Tourism &amp; Farm Development</h3>
                            <p class="service-detail">Developing agricultural and tourism opportunities through managed farmland, commercial orchards, organic farming, eco-resorts and agri-tourism projects.</p>
                            <a aria-label="Explore Service: Agri-Tourism &amp; Farm Development" class="service-open" href="agri-tourism-farm-development.php">Explore Service <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card" id="service-7">
                        <div class="service-media"><img alt="" height="512" loading="lazy" src="assets/images/service-7.webp" width="768" /></div>
                        <div class="service-body">
                            <div class="service-head"><i aria-hidden="true" class="bi bi-megaphone service-icon"></i><span aria-hidden="true" class="service-number">07</span></div>
                            <h3>Advertisement &amp; Brand Promotion</h3>
                            <p class="service-detail">Helping businesses strengthen market presence through commercial product sourcing, vendor network development, distribution coordination and brand visibility management.</p>
                            <a aria-label="Explore Service: Advertisement &amp; Brand Promotion" class="service-open" href="advertisement-brand-promotion.php">Explore Service <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="page-section turnkey-section premium-turnkey" id="turnkey-projects" aria-labelledby="turnkey-heading">
            <div class="container-xl turnkey-grid">
                <div class="turnkey-intro">
                    <span class="eyebrow">Turnkey Projects</span>
                    <h2 id="turnkey-heading">From Concept to <span class="accent">Commissioning</span></h2>
                    <p>End-to-end project setup solutions combining infrastructure planning, implementation and commercially viable business models.</p>
                </div>
                <div class="turnkey-project-list" id="turnkey-project-list">
                    <article class="turnkey-card">
                        <div class="turnkey-media"><img src="assets/images/project-healthcare.webp" alt="Modern clinical laboratory with testing equipment" loading="lazy" width="600" height="600" /></div>
                        <div class="turnkey-card-copy">
                            <span class="premium-icon"><i class="bi bi-hospital" aria-hidden="true"></i></span>
                            <h3>Laboratories &amp; Hospitals Turnkey Projects</h3>
                            <p>Commercial healthcare facility setup with infrastructure planning, project coordination and sustainable business revenue models.</p>
                        </div>
                    </article>
                    <article class="turnkey-card">
                        <div class="turnkey-media"><img src="assets/images/project-food.webp" alt="Modern food production and bottling line" loading="lazy" width="600" height="600" /></div>
                        <div class="turnkey-card-copy">
                            <span class="premium-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                            <h3>Upcoming Food Products Turnkey Project</h3>
                            <p>Developing food manufacturing opportunities through production infrastructure, operational planning and scalable business models.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="page-section technology-section premium-technology" id="technology-management" aria-labelledby="technology-heading">
            <div class="container-xl">
                <div class="technology-showcase">
                    <div class="technology-feature">
                        <div class="technology-intro">
                            <span class="eyebrow">Technology-Driven Project Management</span>
                            <h2 id="technology-heading">Smarter Planning.<br /><span class="accent">Efficient Execution.</span></h2>
                            <p>Combining industry expertise with modern technology to improve project planning, coordination and execution.</p>
                        </div>
                        <div class="technology-visual">
                            <img src="assets/images/technology-project-management.webp" alt="Illustrative project managers reviewing engineering and planning software" loading="lazy" width="887" height="887" />
                        </div>
                    </div>
                    <ul class="technology-pillars">
                        <li><span class="premium-icon"><i aria-hidden="true" class="bi bi-clipboard-data"></i></span><h3>Data-Driven Planning</h3></li>
                        <li><span class="premium-icon"><i aria-hidden="true" class="bi bi-gear-wide-connected"></i></span><h3>Technology-Enabled Management</h3></li>
                        <li><span class="premium-icon"><i aria-hidden="true" class="bi bi-graph-up-arrow"></i></span><h3>Performance Optimization</h3></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="why-section" id="why-us">
            <svg aria-hidden="true" class="why-wave why-wave-top" preserveAspectRatio="none" viewBox="0 0 1440 130">
                <path d="M0 0H1440V96C1210 128 1010 108 760 62C500 14 240 18 0 74Z" fill="#e4e8ee" />
                <path d="M0 0H1440V72C1220 112 1010 96 760 48C500 0 240 4 0 58Z" fill="#f7f8fa" />
            </svg>
            <div class="container-xl">
                <div class="section-heading">
                    <span class="eyebrow">Why Choose Us?</span>
                    <h2>One Partner. Multiple Expertise. <span class="accent">Complete Accountability.</span></h2>
                    <p>We combine multidisciplinary expertise, regional knowledge and practical execution to deliver solutions that address diverse business, investment and management requirements.</p>
                </div>
                <div class="why-grid">
                    <article class="why-card">
                        <i aria-hidden="true" class="bi bi-layers"></i>
                        <h3>Integrated Single-Window Solutions</h3>
                        <p>Multiple business and management requirements addressed through one coordinated partner.</p>
                    </article>
                    <article class="why-card">
                        <i aria-hidden="true" class="bi bi-geo-alt"></i>
                        <h3>Strong Regional Expertise</h3>
                        <p>Focused regional presence and local networks across Hubli, Mysore, Sirsi and key Karnataka growth corridors.</p>
                    </article>
                    <article class="why-card">
                        <i aria-hidden="true" class="bi bi-gear"></i>
                        <h3>End-to-End Project Execution</h3>
                        <p>Supporting clients from initial feasibility and strategic planning through implementation and commissioning.</p>
                    </article>
                    <article class="why-card">
                        <i aria-hidden="true" class="bi bi-shield-check"></i>
                        <h3>Transparent &amp; Accountable Approach</h3>
                        <p>Structured processes, coordinated execution and clear communication throughout the engagement.</p>
                    </article>
                    <article class="why-card">
                        <i aria-hidden="true" class="bi bi-sliders"></i>
                        <h3>Customized Solutions</h3>
                        <p>Solutions aligned with individual business objectives, project requirements and investment goals.</p>
                    </article>
                </div>
            </div>
            <svg aria-hidden="true" class="why-wave why-wave-bottom" preserveAspectRatio="none" viewBox="0 0 1440 110">
                <path d="M0 54C240 8 480 12 760 56C1030 98 1230 92 1440 42V130H0Z" fill="#f7f8fa" />
            </svg>
        </section>

        <section class="page-section industries-section" id="industries">
            <div class="container-xl">
                <div class="section-heading">
                    <span class="eyebrow">Industries We Serve</span>
                    <h2>Supporting Businesses Across Diverse Industries</h2>
                    <p>Our multidisciplinary capabilities enable us to support businesses, entrepreneurs, investors and individuals across a wide range of industries.</p>
                </div>
                <div class="industry-grid">
                    <article class="industry-card" id="industry-1">
                        <div class="industry-media"><img alt="" height="543" loading="lazy" src="assets/images/industry-1.webp" width="724" /></div>
                        <i aria-hidden="true" class="bi bi-gear-wide-connected industry-icon"></i>
                        <h3>Manufacturing &amp; Industrial Engineering</h3>
                    </article>
                    <article class="industry-card" id="industry-2">
                        <div class="industry-media"><img alt="" height="543" loading="lazy" src="assets/images/industry-2.webp" width="724" /></div>
                        <i aria-hidden="true" class="bi bi-buildings industry-icon"></i>
                        <h3>Real Estate &amp; Property Management</h3>
                    </article>
                    <article class="industry-card" id="industry-3">
                        <div class="industry-media"><img alt="" height="543" loading="lazy" src="assets/images/industry-3.webp" width="724" /></div>
                        <i aria-hidden="true" class="bi bi-tree industry-icon"></i>
                        <h3>Agriculture &amp; Plantation Development</h3>
                    </article>
                    <article class="industry-card" id="industry-4">
                        <div class="industry-media"><img alt="" height="543" loading="lazy" src="assets/images/industry-4.webp" width="724" /></div>
                        <i aria-hidden="true" class="bi bi-sun industry-icon"></i>
                        <h3>Renewable Energy &amp; Sustainability</h3>
                    </article>
                    <article class="industry-card" id="industry-5">
                        <div class="industry-media"><img alt="" height="543" loading="lazy" src="assets/images/industry-5.webp" width="724" /></div>
                        <i aria-hidden="true" class="bi bi-basket industry-icon"></i>
                        <h3>Food Processing &amp; Agri-Industries</h3>
                    </article>
                    <article class="industry-card" id="industry-6">
                        <div class="industry-media"><img alt="" height="543" loading="lazy" src="assets/images/industry-6.webp" width="724" /></div>
                        <i aria-hidden="true" class="bi bi-house-heart industry-icon"></i>
                        <h3>Hospitality &amp; Agri-Tourism</h3>
                    </article>
                    <article class="industry-card" id="industry-7">
                        <div class="industry-media"><img alt="" height="543" loading="lazy" src="assets/images/industry-7.webp" width="724" /></div>
                        <i aria-hidden="true" class="bi bi-bank industry-icon"></i>
                        <h3>Commercial &amp; Institutional Operations</h3>
                    </article>
                    <article class="industry-card" id="industry-8">
                        <div class="industry-media"><img alt="" height="543" loading="lazy" src="assets/images/industry-8.webp" width="724" /></div>
                        <i aria-hidden="true" class="bi bi-graph-up-arrow industry-icon"></i>
                        <h3>Financial &amp; Investment Services</h3>
                    </article>
                </div>
            </div>
        </section>

        <section class="page-section community-section" id="community-values" aria-labelledby="community-heading">
            <div class="container-xl">
                <div class="community-panel community-compact">
                    <div class="community-heading">
                        <span class="eyebrow">Beyond Business</span>
                        <h2 id="community-heading">Committed to Community. <span class="accent">Driven by Values.</span></h2>
                    </div>
                    <div class="community-description">
                        <p>Our commitment goes beyond business. Through our Rotary involvement, we support community development initiatives focused on education, healthcare and social welfare.</p>
                    </div>
                    <div class="community-image"><img src="assets/images/community-values.webp" alt="Illustrative image of volunteers supporting children's education" width="600" height="600" loading="lazy" /></div>
                </div>
            </div>
        </section>

        <section class="page-section reviews-section" id="reviews">
            <div class="container-xl">
                <div class="section-heading">
                    <span class="eyebrow">Client Reviews</span>
                    <h2>Building Relationships Through Trust &amp; Commitment</h2>
                    <p>We believe successful partnerships are built on transparency, professional coordination and a commitment to delivering value.</p>
                </div>
                <!-- data-rating is the rating the client gave, 1 to 5, halves allowed -->
                <div class="review-grid">
                    <article class="review-card" data-rating="5">
                        <div class="review-person">
                            <span aria-hidden="true" class="review-avatar">B</span>
                            <div><h3>Business Client</h3><small>Manufacturing Sector</small></div>
                            <img alt="Google" class="review-google" height="28" src="assets/images/google-g.svg" width="28" />
                        </div>
                        <blockquote>&ldquo;Abhyudaya CMS helped us streamline operations and expand into new markets with confidence.&rdquo;</blockquote>
                    </article>
                    <article class="review-card" data-rating="4.5">
                        <div class="review-person">
                            <span aria-hidden="true" class="review-avatar">I</span>
                            <div><h3>Institution Partner</h3><small>Education Sector</small></div>
                            <img alt="Google" class="review-google" height="28" src="assets/images/google-g.svg" width="28" />
                        </div>
                        <blockquote>&ldquo;Their turnkey project management delivered our facility on schedule and ready to operate.&rdquo;</blockquote>
                    </article>
                    <article class="review-card" data-rating="5">
                        <div class="review-person">
                            <span aria-hidden="true" class="review-avatar">E</span>
                            <div><h3>Entrepreneur</h3><small>Agri-Business</small></div>
                            <img alt="Google" class="review-google" height="28" src="assets/images/google-g.svg" width="28" />
                        </div>
                        <blockquote>&ldquo;Practical advisory across investments and renewable energy aligned perfectly with our growth goals.&rdquo;</blockquote>
                    </article>
                </div>
            </div>
        </section>

        <section aria-labelledby="cta-title" class="growth-cta">
            <svg aria-hidden="true" class="cta-wave" preserveAspectRatio="none" viewBox="0 0 1440 70">
                <path d="M0 0H1440V22C1180 70 960 56 720 34C470 12 220 14 0 52Z" fill="#f7f8fa" />
            </svg>
            <div class="container-xl cta-grid">
                <h2 id="cta-title">Ready to grow with <span class="accent">Abhyudaya CMS?</span></h2>
                <p>Partner with Abhyudaya CMS and unlock sustainable growth through innovation, efficiency, and strategic excellence.</p>
                <a class="btn-brand btn-lime" href="contact.php">Contact us now <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
            </div>
        </section>
    </main>
<?php require __DIR__ . '/footer.php'; ?>
