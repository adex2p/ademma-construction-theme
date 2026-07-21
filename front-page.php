<?php get_header(); ?>

<h1 style="background:red;color:white;padding:20px;">
THIS IS THE CORRECT FRONT PAGE
</h1>

<main id="content">
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7" data-aos="fade-up">
                    <div class="hero-badge">Premium Construction & Real Estate</div>
                    <h1>Building Dreams. Delivering Excellence</h1>
                    <h2 class="hero-subtitle">Reliable Construction. Smart Real Estate. Lasting Value.</h2>
                    <p class="lead">ADEMMA REAL ESTATE AND CONSTRUCTION COMPANY LTD delivers high-quality construction, real estate development, renovation, and project management services across Nigeria with integrity, innovation, and excellence.</p>
                    <div class="hero-actions">
                        <a href="#contact" class="btn btn-primary btn-lg me-3">Get a Free Quote</a>
                        <a href="#projects" class="btn btn-outline-light btn-lg">View Our Projects</a>
                    </div>
                    <div class="hero-highlights mt-4">
                        <span>Licensed & Experienced</span>
                        <span>Premium Quality</span>
                        <span>Trusted by Clients</span>
                    </div>
                </div>
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="hero-card">
                        <img src="https://images.unsplash.com/photo-1511818966892-d7d671e672a2?auto=format&fit=crop&w=900&q=80" alt="Construction project" class="img-fluid mb-3 hero-image">
                        <h3>Trusted by investors, developers, and homeowners</h3>
                        <p>From concept to completion, we shape innovative developments with precision and integrity.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section stats-section py-5" data-aos="fade-up">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <h3 class="counter" data-target="250">0</h3>
                        <p>50+ Completed Projects</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <h3 class="counter" data-target="150">0</h3>
                        <p>100% Clients Satisfaction</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <h3 class="counter" data-target="20">0</h3>
                        <p>P10+ Years Experience</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <h3 class="counter" data-target="98">0</h3>
                        <p>Client Satisfaction</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <p class="eyebrow">About Company</p>
                    <h2>Delivering quality construction and real estate solutions.</h2>
                    <p>ADEMMA REAL ESTATE AND CONSTRUCTION COMPANY LTD specializes in construction, real estate development, project management, architectural design, renovation, and property management. We create lasting value through precise planning, premium workmanship, and exceptional client service.</p>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="feature-box">
                        <h4>What defines our work</h4>
                        <ul class="list-unstyled mt-3">
                            <li><i class="fa-solid fa-circle-check"></i> Experienced professionals</li>
                            <li><i class="fa-solid fa-circle-check"></i> High-quality workmanship</li>
                            <li><i class="fa-solid fa-circle-check"></i> Transparent pricing</li>
                            <li><i class="fa-solid fa-circle-check"></i> Timely delivery</li>
                            <li><i class="fa-solid fa-circle-check"></i> Modern technology</li>
                            <li><i class="fa-solid fa-circle-check"></i> Customer-focused support</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section alt-section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5" data-aos="fade-up">
                <p class="eyebrow">Services</p>
                <h2>Comprehensive construction and real estate services</h2>
            </div>
            <div class="row g-4">
                <?php $services = array(
                    array('title' => 'Building Construction', 'icon' => 'fa-helmet-safety', 'text' => 'We construct residential, commercial, and industrial buildings to the highest quality standards.'),
                    array('title' => 'Real Estate Development', 'icon' => 'fa-building', 'text' => 'We develop and deliver modern residential estates and commercial properties.'),
                    array('title' => 'Project Management', 'icon' => 'fa-list-check', 'text' => 'Professional planning, supervision, budgeting, and execution from start to finish.'),
                    array('title' => 'Architectural Design', 'icon' => 'fa-ruler-combined', 'text' => 'Creative building designs that combine functionality, beauty, and sustainability.'),
                    array('title' => 'Renovation & Remodeling', 'icon' => 'fa-hammer', 'text' => 'Transforming existing buildings into modern, functional, and attractive spaces.'),
                    array('title' => 'Civil Engineering', 'icon' => 'fa-house-circle-check', 'text' => 'Roads, drainage system, foundations, and other civil engineering projects.')
                ); ?>
                <?php foreach ($services as $service) : ?>
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in">
                        <div class="info-card h-100 text-center">
                            <div class="service-icon"><i class="fa-solid <?php echo esc_attr($service['icon']); ?>"></i></div>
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
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <p class="eyebrow">Why Choose ADEMMA</p>
                    <h2>Built on trust, excellence, and long-term value.</h2>
                    <p>We bring together experienced professionals, modern methods, and transparent communication to deliver projects that stand the test of time.</p>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-card">
                                <h4><i class="fa-solid fa-shield-halved"></i> Safety-First</h4>
                                <p>Rigorous safety practices and responsible construction standards.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card">
                                <h4><i class="fa-solid fa-leaf"></i> Sustainable</h4>
                                <p>Eco-conscious techniques that promote lasting environmental value.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card">
                                <h4><i class="fa-solid fa-rocket"></i> Innovation</h4>
                                <p>Advanced tools and approaches for accurate and efficient delivery.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card">
                                <h4><i class="fa-solid fa-headset"></i> Client Care</h4>
                                <p>Responsive support and clear communication throughout the project.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="section alt-section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5" data-aos="fade-up">
                <p class="eyebrow">OUR PROJECTS</p>
                <h2>Delivering Excellence in Every Project</h2>
            </div>
            <div class="masonry-grid row g-4">
                <?php $projects = array(
                    array('title' => 'Luxury Residential Estate', 'image' => 'https://images.unsplash.com/photo-1460317442991-0ec209397118?auto=format&fit=crop&w=900&q=80', 'size' => 'large'),
                    array('title' => 'Corporate Office Complex', 'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=80', 'size' => 'medium'),
                    array('title' => 'Building Renovation', 'image' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=900&q=80', 'size' => 'medium'),
                    array('title' => 'Residential Estate Development', 'image' => 'https://images.unsplash.com/photo-1448630360428-65456885c650?auto=format&fit=crop&w=900&q=80', 'size' => 'large'),
                    array('title' => 'Shopping Mall Construction', 'image' => 'https://images.unsplash.com/photo-1472224375729-6e1b6f3ee4a8?auto=format&fit=crop&w=900&q=80', 'size' => 'medium'),
                    array('title' => 'Luxury Smart Home', 'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=900&q=80', 'size' => 'medium')
                ); ?>
                <?php foreach ($projects as $project) : ?>
                    <div class="col-md-6 col-lg-4 masonry-item <?php echo esc_attr($project['size']); ?>" data-aos="fade-up">
                        <div class="project-card">
                            <img src="<?php echo esc_url($project['image']); ?>" alt="<?php echo esc_attr($project['title']); ?>">
                            <div class="p-3">
                                <h4><?php echo esc_html($project['title']); ?></h4>
                                <p>Designed and delivered with quality, innovation, and attention to details.</p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5" data-aos="fade-up">
                <p class="eyebrow">Construction Gallery</p>
                <h2>Showcasing progress and precision</h2>
            </div>
            <div class="row g-4">
                <?php $gallery = array(
                    'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1503387762-592deb9759ab?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?auto=format&fit=crop&w=900&q=80'
                ); ?>
                <?php foreach ($gallery as $image) : ?>
                    <div class="col-md-6 col-lg-3" data-aos="zoom-in">
                        <div class="gallery-card">
                            <img src="<?php echo esc_url($image); ?>" alt="Construction gallery image">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="testimonials" class="section alt-section py-5">
        <div class="container">
            <div class="section-heading text-center mb-5" data-aos="fade-up">
                <p class="eyebrow">Testimonials</p>
                <h2>What our clients say</h2>
            </div>
            <div class="row g-4">
                <?php $testimonials = array(
                    array('quote' => 'Their team delivered a beautiful, efficient project with amazing communication and care.', 'name' => 'Mrs. Adebayo'),
                    array('quote' => 'Professional, dependable, and always focused on quality.', 'name' => 'Mr. Okafor'),
                    array('quote' => 'A premium construction partner that exceeded our expectations.', 'name' => 'Dr. Hassan')
                ); ?>
                <?php foreach ($testimonials as $testimonial) : ?>
                    <div class="col-lg-4" data-aos="fade-up">
                        <div class="testimonial-card">
                            <p>“<?php echo esc_html($testimonial['quote']); ?>”</p>
                            <strong><?php echo esc_html($testimonial['name']); ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section py-5">
        <div class="container">
            <div class="cta-card" data-aos="fade-up">
                <h2>Ready to build something exceptional?</h2>
                <p>Let’s discuss your next residential, commercial, or renovation project.</p>
                <a href="#contact" class="btn btn-primary btn-lg">Get a Quote</a>
            </div>
        </div>
    </section>

    <section id="contact" class="section alt-section py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <p class="eyebrow">Contact</p>
                    <h2>Let’s bring your vision to life.</h2>
                    <p>Reach out today for consultations, site visits, or project planning support.</p>
                    <ul class="list-unstyled contact-list">
                        <li><i class="fa-solid fa-phone"></i> <?php echo esc_html(get_theme_mod('ademma_phone_1', '+2347042721126')); ?></li>
                        <li><i class="fa-solid fa-phone"></i> <?php echo esc_html(get_theme_mod('ademma_phone_2', '+2348133661950')); ?></li>
                        <li><i class="fa-solid fa-envelope"></i> <?php echo esc_html(get_theme_mod('ademma_email_1', 'adamsemmanuel247@mail.com')); ?></li>
                        <li><i class="fa-solid fa-location-dot"></i> <?php echo esc_html(get_theme_mod('ademma_address', '116 Odetunde Street, Fagba, Lagos State, Nigeria')); ?></li>
                    </ul>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="contact-form">
                        <div class="mb-3"><input type="text" class="form-control" placeholder="Your Name" required></div>
                        <div class="mb-3"><input type="email" class="form-control" placeholder="Email Address" required></div>
                        <div class="mb-3"><input type="text" class="form-control" placeholder="Phone Number"></div>
                        <div class="mb-3"><textarea class="form-control" rows="5" placeholder="Tell us about your project"></textarea></div>
                        <button type="submit" class="btn btn-primary">Send Inquiry</button>
                    </div>
                    <div class="map-card mt-4">
                        <iframe src="https://www.google.com/maps?q=116%20Odetunde%20Street,%20Fagba,%20Lagos%20State,%20Nigeria&output=embed" loading="lazy" title="ADEMMA location map"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<a class="whatsapp-float" href="https://wa.me/2348133661950" target="_blank" rel="noopener">WhatsApp</a>
<section class="services-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Our Services</h2>
            <p>Professional construction and real estate solutions you can trust.</p>
        </div>

        <div class="row">

            <div class="col-md-4 mb-4">
                <div class="service-card p-4 shadow rounded">
                    <h4>🏗️ Building Construction</h4>
                    <p>We construct residential, commercial, and industrial buildings with quality workmanship.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="service-card p-4 shadow rounded">
                    <h4>🏡 Real Estate Development</h4>
                    <p>We develop modern estates and commercial properties tailored to clients' needs.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="service-card p-4 shadow rounded">
                    <h4>📐 Architectural Design</h4>
                    <p>Creative and functional architectural designs for every type of project.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="service-card p-4 shadow rounded">
                    <h4>🔨 Renovation & Remodeling</h4>
                    <p>Giving old buildings a fresh, modern, and functional appearance.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="service-card p-4 shadow rounded">
                    <h4>🚧 Civil Engineering</h4>
                    <p>Roads, drainage systems, foundations, and infrastructure development.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="service-card p-4 shadow rounded">
                    <h4>📋 Project Management</h4>
                    <p>Professional planning, supervision, budgeting, and successful project delivery.</p>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Why Choose ADEMMA?</h2>
            <p>Your trusted partner for construction and real estate excellence.</p>
        </div>

        <div class="row text-center">

            <div class="col-md-3 mb-4">
                <h4>🏆 Quality</h4>
                <p>We deliver projects using quality materials and professional workmanship.</p>
            </div>

            <div class="col-md-3 mb-4">
                <h4>⏰ On-Time Delivery</h4>
                <p>Every project is completed according to the agreed schedule.</p>
            </div>

            <div class="col-md-3 mb-4">
                <h4>👷 Expert Team</h4>
                <p>Experienced engineers, architects, and project managers.</p>
            </div>

            <div class="col-md-3 mb-4">
                <h4>🤝 Client Satisfaction</h4>
                <p>We build long-term relationships through trust and excellent service.</p>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
