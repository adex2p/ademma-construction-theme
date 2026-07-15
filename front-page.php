<?php get_header(); ?>

<main id="content">
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-badge">Enterprise Construction & Development</div>
                    <h1>Luxury construction, intelligent design, and enduring value.</h1>
                    <p class="lead">ADEMMA REAL ESTATE AND CONSTRUCTION COMPANY LTD delivers premium construction, real estate development, project management, architectural design, renovation, and property management with uncompromising quality.</p>
                    <div class="hero-actions">
                        <a href="#contact" class="btn btn-primary btn-lg me-3">Request a Consultation</a>
                        <a href="https://wa.me/2348133661950" class="btn btn-outline-light btn-lg" target="_blank" rel="noopener">WhatsApp Us</a>
                    </div>
                    <div class="hero-highlights mt-4">
                        <span>Luxury Standards</span>
                        <span>Transparent Delivery</span>
                        <span>Global-Grade Execution</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-card">
                        <img src="https://images.unsplash.com/photo-1511818966892-d7d671e672a2?auto=format&fit=crop&w=900&q=80" alt="Construction site with cranes" class="img-fluid mb-3 hero-image">
                        <h3>Trusted by investors, developers, and homeowners</h3>
                        <p>We blend world-class construction expertise with premium client care to create exceptional spaces.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <p class="eyebrow">About ADEMMA</p>
                    <h2>Why elite projects choose ADEMMA.</h2>
                    <p>ADEMMA REAL ESTATE AND CONSTRUCTION COMPANY LTD specializes in construction, real estate development, project management, architectural design, renovation, and property management. Our work is defined by precision, innovation, and the pursuit of enduring value.</p>
                </div>
                <div class="col-lg-6">
                    <div class="feature-box">
                        <h4>What defines our delivery</h4>
                        <ul class="list-unstyled mt-3">
                            <li>• Experienced professionals</li>
                            <li>• High-quality workmanship</li>
                            <li>• Transparent pricing</li>
                            <li>• Timely delivery</li>
                            <li>• Modern technology</li>
                            <li>• Customer-focused support</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section alt-section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5">
                <p class="eyebrow">Our Services</p>
                <h2>Full-spectrum construction and property solutions</h2>
            </div>
            <div class="row g-4">
                <?php $services = array(
                    array('title' => 'Construction', 'text' => 'High-standard building and infrastructure works for residential, commercial, and industrial projects.'),
                    array('title' => 'Real Estate', 'text' => 'Development and advisory services tailored for premium land and property opportunities.'),
                    array('title' => 'Project Management', 'text' => 'Detailed planning, budgeting, monitoring, and execution for seamless project delivery.'),
                    array('title' => 'Architectural & Engineering Design', 'text' => 'Innovative design and engineering support for striking and sustainable spaces.'),
                    array('title' => 'Renovation & Remodeling', 'text' => 'Luxury upgrades that elevate both function and aesthetics.'),
                    array('title' => 'Property Management', 'text' => 'Reliable administration, maintenance planning, and tenant-focused service support.')
                ); ?>
                <?php foreach ($services as $service) : ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="info-card h-100">
                            <h4><?php echo esc_html($service['title']); ?></h4>
                            <p><?php echo esc_html($service['text']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5">
                <p class="eyebrow">Before & After</p>
                <h2>Renovation transformations that elevate value</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="before-after-card">
                        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1000&q=80" alt="Before renovation">
                        <div class="overlay-label">Before</div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="before-after-card">
                        <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1000&q=80" alt="After renovation">
                        <div class="overlay-label after">After</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="section alt-section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5">
                <p class="eyebrow">Portfolio</p>
                <h2>Signature projects built for performance and prestige</h2>
            </div>
            <div class="portfolio-filters mb-4">
                <button class="filter-btn active" data-filter="*">All</button>
                <button class="filter-btn" data-filter="residential">Residential</button>
                <button class="filter-btn" data-filter="commercial">Commercial</button>
                <button class="filter-btn" data-filter="renovation">Renovation</button>
            </div>
            <div class="row g-4 portfolio-grid">
                <?php $portfolio = array(
                    array('title' => 'Luxury Residence', 'category' => 'residential', 'image' => 'https://images.unsplash.com/photo-1460317442991-0ec209397118?auto=format&fit=crop&w=900&q=80'),
                    array('title' => 'Corporate Headquarters', 'category' => 'commercial', 'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=80'),
                    array('title' => 'Executive Loft Renovation', 'category' => 'renovation', 'image' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=900&q=80'),
                    array('title' => 'Boutique Apartments', 'category' => 'residential', 'image' => 'https://images.unsplash.com/photo-1448630360428-65456885c650?auto=format&fit=crop&w=900&q=80'),
                    array('title' => 'Retail Complex', 'category' => 'commercial', 'image' => 'https://images.unsplash.com/photo-1472224375729-6e1b6f3ee4a8?auto=format&fit=crop&w=900&q=80'),
                    array('title' => 'Modern Villa Upgrade', 'category' => 'renovation', 'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=900&q=80')
                ); ?>
                <?php foreach ($portfolio as $item) : ?>
                    <div class="col-md-6 col-lg-4 portfolio-item <?php echo esc_attr($item['category']); ?>">
                        <div class="project-card">
                            <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>">
                            <div class="p-3">
                                <h4><?php echo esc_html($item['title']); ?></h4>
                                <p><?php echo esc_html(ucfirst($item['category'])); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5">
                <p class="eyebrow">Leadership</p>
                <h2>Meet the team behind the build</h2>
            </div>
            <div class="row g-4">
                <?php $team = array(
                    array('name'=>'Adewale Adebayo','role'=>'Managing Director','image'=>'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80'),
                    array('name'=>'Nneka Okafor','role'=>'Project Director','image'=>'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80'),
                    array('name'=>'Daniel Hassan','role'=>'Operations Lead','image'=>'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=600&q=80')
                ); ?>
                <?php foreach ($team as $member) : ?>
                    <div class="col-md-4">
                        <div class="team-card">
                            <img src="<?php echo esc_url($member['image']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
                            <h4><?php echo esc_html($member['name']); ?></h4>
                            <p><?php echo esc_html($member['role']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="testimonials" class="section alt-section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5">
                <p class="eyebrow">Client Testimonials</p>
                <h2>Professionals trust our process and results</h2>
            </div>
            <div class="testimonial-slider">
                <?php $testimonials = array(
                    array('quote' => 'Their team delivered a flawless development with clear communication and remarkable craftsmanship.', 'name' => 'Mrs. Adebayo'),
                    array('quote' => 'From planning to completion, every detail was executed with excellence and professionalism.', 'name' => 'Mr. Okafor'),
                    array('quote' => 'A premium partner for our renovation and construction needs.', 'name' => 'Dr. Hassan')
                ); ?>
                <?php foreach ($testimonials as $testimonial) : ?>
                    <div class="testimonial-card">
                        <p>“<?php echo esc_html($testimonial['quote']); ?>”</p>
                        <strong><?php echo esc_html($testimonial['name']); ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <p class="eyebrow">FAQ</p>
                    <h2>Common questions about our services</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <h4>Do you handle both residential and commercial projects?</h4>
                            <p>Yes. We manage a wide variety of residential, commercial, and development projects.</p>
                        </div>
                        <div class="faq-item">
                            <h4>Can you support renovation and remodeling?</h4>
                            <p>Absolutely. We offer premium renovation, remodeling, and upgrade services.</p>
                        </div>
                        <div class="faq-item">
                            <h4>How soon can we begin?</h4>
                            <p>We typically begin with a consultation and feasibility review to map the earliest possible start date.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="newsletter-card">
                        <h3>Subscribe for updates</h3>
                        <p>Receive latest project highlights, industry insight, and company news.</p>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Your email address" aria-label="Email" required>
                            <button type="submit">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section alt-section py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <p class="eyebrow">Contact Us</p>
                    <h2>Discuss your next development with our team.</h2>
                    <p>From bespoke renovations to large-scale construction, we’re ready to support your next project.</p>
                    <ul class="list-unstyled contact-list">
                        <li><strong>Phone:</strong> <?php echo esc_html(get_theme_mod('ademma_phone_1', '+2347042721126')); ?></li>
                        <li><strong>Phone:</strong> <?php echo esc_html(get_theme_mod('ademma_phone_2', '+2348133661950')); ?></li>
                        <li><strong>Phone:</strong> <?php echo esc_html(get_theme_mod('ademma_phone_3', '+2348101188921')); ?></li>
                        <li><strong>Email:</strong> <?php echo esc_html(get_theme_mod('ademma_email_1', 'adamsemmanuel247@mail.com')); ?></li>
                        <li><strong>Alternate Email:</strong> <?php echo esc_html(get_theme_mod('ademma_email_2', 'solarie@msn.com')); ?></li>
                        <li><strong>Address:</strong> <?php echo esc_html(get_theme_mod('ademma_address', '116 Odetunde Street, Fagba, Lagos State, Nigeria')); ?></li>
                    </ul>
                    <div class="social-links mt-3">
                        <?php $socials = array('facebook' => get_theme_mod('ademma_social_facebook', ''), 'instagram' => get_theme_mod('ademma_social_instagram', ''), 'linkedin' => get_theme_mod('ademma_social_linkedin', '')); ?>
                        <?php foreach ($socials as $key => $url) : if (!empty($url)) : ?>
                            <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr(ucfirst($key)); ?>"><?php echo esc_html(ucfirst($key)); ?></a>
                        <?php endif; endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <form class="contact-form">
                        <div class="mb-3"><input type="text" class="form-control" placeholder="Full Name" required></div>
                        <div class="mb-3"><input type="email" class="form-control" placeholder="Email Address" required></div>
                        <div class="mb-3"><input type="text" class="form-control" placeholder="Phone Number"></div>
                        <div class="mb-3"><textarea class="form-control" rows="5" placeholder="Project details"></textarea></div>
                        <button type="submit" class="btn btn-primary">Send Inquiry</button>
                    </form>
                    <div class="map-card mt-4">
                        <iframe src="https://www.google.com/maps?q=116%20Odetunde%20Street,%20Fagba,%20Lagos%20State,%20Nigeria&output=embed" loading="lazy" title="ADEMMA location map"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<a class="whatsapp-float" href="https://wa.me/2348133661950" target="_blank" rel="noopener">WhatsApp</a>

<?php get_footer(); ?>
