<?php 
//Template Name: Home-alpha
get_header(); ?> 

<main class="main">
  <!-- Hero Section -->
  <section id="hero" class="hero section dark-background">
    <div class="hero-container">
      <div class="overlay"></div>
      <div class="container">
        <div class="row align-items-center">
          <div class=" aos-init aos-animate" data-aos="zoom-out" data-aos-delay="100">
            <div class="hero-content">
              <h1>Shaping Bright Minds at Beacon Grammar School</h1>
              <p>Beacon Grammar School is committed to nurturing creativity, knowledge, and character. We provide quality education in a supportive environment where every child can grow, learn, and achieve their full potential.</p>
              <div class="cta-buttons">
                <a href="#" class="btn-primary">Enroll Now</a>
                <a href="#" class="btn-secondary">Explore Programs</a>
              </div>
            </div>
          </div>
          <!-- <div class="col-lg-5 aos-init aos-animate" data-aos="zoom-out" data-aos-delay="200"><div class="stats-card"><div class="stats-header"><h3>Why Choose Us</h3><div class="decoration-line"></div></div><div class="stats-grid"><div class="stat-item"><div class="stat-icon"><i class="bi bi-trophy-fill"></i></div><div class="stat-content"><h4>98%</h4><p>Graduate Employment</p></div></div><div class="stat-item"><div class="stat-icon"><i class="bi bi-globe"></i></div><div class="stat-content"><h4>45+</h4><p>International Partners</p></div></div><div class="stat-item"><div class="stat-icon"><i class="bi bi-mortarboard"></i></div><div class="stat-content"><h4>15:1</h4><p>Student-Faculty Ratio</p></div></div><div class="stat-item"><div class="stat-icon"><i class="bi bi-building"></i></div><div class="stat-content"><h4>120+</h4><p>Degree Programs</p></div></div></div></div></div> -->
        </div>
      </div>
    </div>
  </section>
  <!-- /Hero Section -->
  <!-- About Section -->
  <section id="about" class="about section">
    <div class="container mb-5 pb-5">
      <!-- Added bottom padding -->
      <div class="container section-title text-center" data-aos="fade-up">
        <h2>Why Beacon Grammar School</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div>
      <div class="row gy-4 align-items-center">
        <!-- Left Side Image -->
        <div class="col-lg-6 text-center">
          <img src="
						<?php echo get_template_directory_uri(); ?> /assets/img/education/campus-6.webp" class="img-fluid rounded shadow" alt="Beacon Grammar School">
        </div>
        <!-- Right Side Content -->
        <div class="col-lg-6">
          <div style=" font-size:1.1rem; line-height:1.6;">
            <p> Beacon Grammar School is committed to providing high-quality education in a safe, nurturing, and inspiring environment. Our mission is to empower students with knowledge, critical thinking, and moral values that prepare them for the challenges of the modern world. </p>
            <p> With a team of experienced teachers, modern classrooms, and a strong emphasis on extracurricular activities, we aim to shape well-rounded individuals who excel academically, socially, and personally. </p>
            <!-- Features with Icons -->
            <div class="features">
              <p>
                <i class="bi bi-check-circle-fill text-success me-2"></i> Experienced and dedicated faculty
              </p>
              <p>
                <i class="bi bi-check-circle-fill text-success me-2"></i> Modern teaching methods
              </p>
              <p>
                <i class="bi bi-check-circle-fill text-success me-2"></i> Focus on character building & discipline
              </p>
              <p>
                <i class="bi bi-check-circle-fill text-success me-2"></i> Encouragement of creativity and innovation
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row mission-vision-row">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div class="value-card h-100">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-eye text-success fs-3 me-2"></i>
              <h3 class="mb-0">Our Vision</h3>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="value-card h-100">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-rocket-takeoff text-primary fs-3 me-2"></i>
              <h3 class="mb-0">Our Mission</h3>
            </div>
            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
          <div class="value-card h-100">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-star text-warning fs-3 me-2"></i>
              <h3 class="mb-0">Our Values</h3>
            </div>
            <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- /About Section -->
  <!-- Featured Programs Section -->
  <section id="featured-programs" class="featured-programs section">
    <!-- Section Title -->
    
    <div class="container section-title" data-aos="fade-up">
      <h2>Our Programs</h2>
      <p>From the very first step in Play Group to the completion of Matriculation, Beacon Grammar School nurtures every child with care, discipline, and quality education.</p>
    </div>
    <!-- End Section Title -->
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
        <div class="row g-4">
  <?php get_template_part('template-parts/programs-loop'); ?>
</div>
      </div>
    </div>
  </section>
  <!-- /Featured Programs Section -->
  <!-- Students Life Block Section -->
  <section id="students-life-block" class="students-life-block section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Student Life</h2>
      <p>Our school provides a vibrant environment where students grow academically, socially, and personally through diverse activities and experiences.</p>
    </div>
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row align-items-center gy-4">
        <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
          <div class="students-life-img position-relative">
            <img src="
													<?php echo get_template_directory_uri(); ?> /assets/img/education/education-square-11.webp" class="img-fluid rounded-4 shadow-sm" alt="Students Life">
            <div class="img-overlay">
              <h3>Explore School Life</h3>
              <a href="students-life.html" class="explore-btn">Explore More <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
          <div class="students-life-content">
            <div class="row g-4 mb-4">
              <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="student-activity-item">
                  <div class="icon-box">
                    <i class="bi bi-people"></i>
                  </div>
                  <h4>Clubs & Societies</h4>
                  <p>Students can join different clubs and societies to enhance teamwork, leadership, and creativity.</p>
                </div>
              </div>
              <div class="col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="student-activity-item">
                  <div class="icon-box">
                    <i class="bi bi-trophy"></i>
                  </div>
                  <h4>Sports & Games</h4>
                  <p>Regular sports events and competitions encourage physical fitness, discipline, and healthy spirit.</p>
                </div>
              </div>
              <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="student-activity-item">
                  <div class="icon-box">
                    <i class="bi bi-music-note-beamed"></i>
                  </div>
                  <h4>Arts & Culture</h4>
                  <p>From music and drama to cultural programs, our school nurtures creativity and expression.</p>
                </div>
              </div>
              <div class="col-md-6" data-aos="zoom-in" data-aos-delay="500">
                <div class="student-activity-item">
                  <div class="icon-box">
                    <i class="bi bi-globe-americas"></i>
                  </div>
                  <h4>Educational Trips</h4>
                  <p>Students enjoy field trips and study tours that provide real-world learning experiences.</p>
                </div>
              </div>
            </div>
            <div class="students-life-cta" data-aos="fade-up" data-aos-delay="600">
              <a href="students-life.html" class="btn btn-primary">View All Activities</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- /Students Life Block Section -->
  <!-- Testimonials Section -->
  <!-- <section id="testimonials" class="testimonials section"><div class="container section-title" data-aos="fade-up"><h2>Testimonials</h2><p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p></div><div class="container"><div class="testimonial-masonry"><div class="testimonial-item" data-aos="fade-up"><div class="testimonial-content"><div class="quote-pattern"><i class="bi bi-quote"></i></div><p>Implementing innovative strategies has revolutionized our approach to market challenges and competitive positioning.</p><div class="client-info"><div class="client-image"><img src="
								<?php echo get_template_directory_uri(); ?> /assets/img/person/person-f-7.webp" alt="Client"></div><div class="client-details"><h3>Rachel Bennett</h3><span class="position">Strategy Director</span></div></div></div></div><div class="testimonial-item highlight" data-aos="fade-up" data-aos-delay="100"><div class="testimonial-content"><div class="quote-pattern"><i class="bi bi-quote"></i></div><p>Exceptional service delivery and innovative solutions have transformed our business operations, leading to remarkable growth and enhanced customer satisfaction across all touchpoints.</p><div class="client-info"><div class="client-image"><img src="
								<?php echo get_template_directory_uri(); ?> /assets/img/person/person-m-7.webp" alt="Client"></div><div class="client-details"><h3>Daniel Morgan</h3><span class="position">Chief Innovation Officer</span></div></div></div></div><div class="testimonial-item" data-aos="fade-up" data-aos-delay="200"><div class="testimonial-content"><div class="quote-pattern"><i class="bi bi-quote"></i></div><p>Strategic partnership has enabled seamless digital transformation and operational excellence.</p><div class="client-info"><div class="client-image"><img src="
								<?php echo get_template_directory_uri(); ?> /assets/img/person/person-f-8.webp" alt="Client"></div><div class="client-details"><h3>Emma Thompson</h3><span class="position">Digital Lead</span></div></div></div></div><div class="testimonial-item" data-aos="fade-up" data-aos-delay="300"><div class="testimonial-content"><div class="quote-pattern"><i class="bi bi-quote"></i></div><p>Professional expertise and dedication have significantly improved our project delivery timelines and quality metrics.</p><div class="client-info"><div class="client-image"><img src="
								<?php echo get_template_directory_uri(); ?> /assets/img/person/person-m-8.webp" alt="Client"></div><div class="client-details"><h3>Christopher Lee</h3><span class="position">Technical Director</span></div></div></div></div><div class="testimonial-item highlight" data-aos="fade-up" data-aos-delay="400"><div class="testimonial-content"><div class="quote-pattern"><i class="bi bi-quote"></i></div><p>Collaborative approach and industry expertise have revolutionized our product development cycle, resulting in faster time-to-market and increased customer engagement levels.</p><div class="client-info"><div class="client-image"><img src="
								<?php echo get_template_directory_uri(); ?> /assets/img/person/person-f-9.webp" alt="Client"></div><div class="client-details"><h3>Olivia Carter</h3><span class="position">Product Manager</span></div></div></div></div><div class="testimonial-item" data-aos="fade-up" data-aos-delay="500"><div class="testimonial-content"><div class="quote-pattern"><i class="bi bi-quote"></i></div><p>Innovative approach to user experience design has significantly enhanced our platform's engagement metrics and customer retention rates.</p><div class="client-info"><div class="client-image"><img src="
								<?php echo get_template_directory_uri(); ?> /assets/img/person/person-m-13.webp" alt="Client"></div><div class="client-details"><h3>Nathan Brooks</h3><span class="position">UX Director</span></div></div></div></div></div></div></section> -->
  <!-- /Testimonials Section -->
  <!-- Stats Section -->
  <section id="stats" class="stats section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row">
        <div class="col-lg-6">
          <div class="stats-overview" data-aos="fade-right" data-aos-delay="200">
            <h2 class="stats-title">Shaping Bright Futures for Over 25 Years</h2>
            <p class="stats-description">Our school is committed to providing quality education, discipline, and character building. We focus on academic excellence along with sports, co-curricular activities, and moral development of every student.</p>
            <div class="stats-cta">
              <a href="about.html" class="btn btn-primary">Learn More</a>
              <a href="gallery.html" class="btn btn-outline">Campus Tour</a>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="stats-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-icon">
                  <i class="bi bi-people-fill"></i>
                </div>
                <div class="stats-number">
                  <span data-purecounter-start="0" data-purecounter-end="98" data-purecounter-duration="1" class="purecounter"></span>%
                </div>
                <div class="stats-label">Student Success Rate</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="stats-card" data-aos="zoom-in" data-aos-delay="400">
                <div class="stats-icon">
                  <i class="bi bi-person-workspace"></i>
                </div>
                <div class="stats-number">
                  <span data-purecounter-start="0" data-purecounter-end="20" data-purecounter-duration="1" class="purecounter"></span>:1
                </div>
                <div class="stats-label">Student–Teacher Ratio</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="stats-card" data-aos="zoom-in" data-aos-delay="500">
                <div class="stats-icon">
                  <i class="bi bi-award"></i>
                </div>
                <div class="stats-number">
                  <span data-purecounter-start="0" data-purecounter-end="50" data-purecounter-duration="1" class="purecounter"></span>+
                </div>
                <div class="stats-label">Annual Awards & Achievements</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="stats-card" data-aos="zoom-in" data-aos-delay="600">
                <div class="stats-icon">
                  <i class="bi bi-book"></i>
                </div>
                <div class="stats-number">
                  <span data-purecounter-start="0" data-purecounter-end="100" data-purecounter-duration="1" class="purecounter"></span>%
                </div>
                <div class="stats-label">Curriculum Coverage</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- /Stats Section -->
  <!-- Events Section -->
  <section id="events" class="events section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>School Events</h2>
      <p>Our school organizes exciting academic, cultural, and co-curricular events throughout the year to engage students from Playgroup to Matric.</p>
    </div>
    <!-- End Section Title -->
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="event-card">
            <div class="event-date">
              <span class="month">FEB</span>
              <span class="day">15</span>
              <span class="year">2025</span>
            </div>
            <div class="event-content">
              <div class="event-tag academic">Academic</div>
              <h3>Science & Project Exhibition</h3>
              <p>Students from Grade 5 to Matric will showcase their creative science projects and models, encouraging innovation and research skills.</p>
              <div class="event-meta">
                <div class="meta-item">
                  <i class="bi bi-clock"></i>
                  <span>09:00 AM - 02:00 PM</span>
                </div>
                <div class="meta-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>Main Auditorium</span>
                </div>
              </div>
              <div class="event-actions">
                <a href="#" class="btn-learn-more">Learn More</a>
                <a href="#" class="btn-calendar">
                  <i class="bi bi-calendar-plus"></i> Add to Calendar </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="event-card">
            <div class="event-date">
              <span class="month">MAR</span>
              <span class="day">10</span>
              <span class="year">2025</span>
            </div>
            <div class="event-content">
              <div class="event-tag sports">Sports</div>
              <h3>Annual Sports Day</h3>
              <p>From races to football matches, our Annual Sports Day promotes teamwork, discipline, and healthy competition among students.</p>
              <div class="event-meta">
                <div class="meta-item">
                  <i class="bi bi-clock"></i>
                  <span>08:30 AM - 04:00 PM</span>
                </div>
                <div class="meta-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>School Playground</span>
                </div>
              </div>
              <div class="event-actions">
                <a href="#" class="btn-learn-more">Learn More</a>
                <a href="#" class="btn-calendar">
                  <i class="bi bi-calendar-plus"></i> Add to Calendar </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="event-card">
            <div class="event-date">
              <span class="month">APR</span>
              <span class="day">22</span>
              <span class="year">2025</span>
            </div>
            <div class="event-content">
              <div class="event-tag arts">Arts</div>
              <h3>Spring Cultural Festival</h3>
              <p>A colorful evening with music, drama, debates, and art exhibitions where students from all grades express their creativity.</p>
              <div class="event-meta">
                <div class="meta-item">
                  <i class="bi bi-clock"></i>
                  <span>06:00 PM - 08:00 PM</span>
                </div>
                <div class="meta-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>School Hall</span>
                </div>
              </div>
              <div class="event-actions">
                <a href="#" class="btn-learn-more">Learn More</a>
                <a href="#" class="btn-calendar">
                  <i class="bi bi-calendar-plus"></i> Add to Calendar </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="event-card">
            <div class="event-date">
              <span class="month">MAY</span>
              <span class="day">8</span>
              <span class="year">2025</span>
            </div>
            <div class="event-content">
              <div class="event-tag community">Community</div>
              <h3>Parent-Teacher Meeting</h3>
              <p>An interactive session for parents and teachers to discuss student progress, learning outcomes, and future goals.</p>
              <div class="event-meta">
                <div class="meta-item">
                  <i class="bi bi-clock"></i>
                  <span>01:00 PM - 06:00 PM</span>
                </div>
                <div class="meta-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>Respective Classrooms</span>
                </div>
              </div>
              <div class="event-actions">
                <a href="#" class="btn-learn-more">Learn More</a>
                <a href="#" class="btn-calendar">
                  <i class="bi bi-calendar-plus"></i> Add to Calendar </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-5">
        <a href="events.html" class="btn-view-all">View All Events</a>
      </div>
    </div>
  </section>
  <!-- /Events Section -->
  <?php
// 🔹 Get all categories
$cat = get_categories(array(
  'taxonomy' => 'category',
));
?>


</main> 
<?php get_footer(); ?>