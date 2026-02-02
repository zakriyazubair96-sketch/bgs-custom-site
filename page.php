<?php get_header(); ?>
<!-- baner -->
 <div class="page-title dark-background" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/img/education/showcase-1.webp);">
<div class="container position-relative">

  <!-- Dynamic title -->
  <h1>
    <?php
      if (is_category()) {
        single_cat_title(); // Category page title
      } elseif (is_single() || is_page()) {
        the_title(); // Post or page title
      } elseif (is_home()) {
        echo 'Blog'; // Blog home
      } else {
        echo get_the_title();
      }
    ?>
  </h1>

  <!-- Dynamic content / description -->
  <div class="mx-auto" style="width: 60%;">
    <p>
      <?php
        if (is_category()) {
          echo category_description(); // Category description
        } elseif (is_single() || is_page()) {
          the_content(); // Post or page content
        } elseif (is_home()) {
          echo 'Welcome to our blog!'; // Default text for blog home
        }
      ?>
    </p>
  </div>

  <!-- Breadcrumbs -->
  <nav class="breadcrumbs">
    <ol>
      <li><a href="<?php echo site_url(); ?>">Home</a></li>

      <?php
      if (is_category()) {
          // Category breadcrumb
          echo '<li class="current">' . single_cat_title('', false) . '</li>';

      } elseif (is_single()) {
          // Single post breadcrumb
          $categories = get_the_category();
          if ($categories) {
              $category = $categories[0]; // first category
              echo '<li><a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a></li>';
          }
          echo '<li class="current">' . get_the_title() . '</li>';

      } elseif (is_page()) {
          // Page breadcrumb with parent hierarchy
          $ancestors = get_post_ancestors(get_the_ID());
          $ancestors = array_reverse($ancestors); // so parent comes first
          foreach ($ancestors as $ancestor_id) {
              echo '<li><a href="' . get_permalink($ancestor_id) . '">' . get_the_title($ancestor_id) . '</a></li>';
          }
          echo '<li class="current">' . get_the_title() . '</li>';

      } elseif (is_home()) {
          // Blog home
          echo '<li class="current">Blog</li>';
      }
      ?>
    </ol>
  </nav>

</div>

  </div>
    <!-- history -->
    <section id="history" class="history section">
      <div class="container" data-aos="fade-up" data-aos-delay="100"> 
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <div class="about-content" data-aos="fade-up" data-aos-delay="200">
              <h3>Our Story</h3>
              <h2><?php the_title() ?></h2>
              <p><?php the_content(); ?> </p>
            
              <div class="timeline">
                <div class="timeline-item">
                  <div class="timeline-dot"></div>
                  <div class="timeline-content">
                    <h4>1965</h4>
                    <p>Beacon Grammar School was founded with a vision to deliver affordable yet high-quality education to the local community.</p>
                  </div>
                </div>
              
                <div class="timeline-item">
                  <div class="timeline-dot"></div>
                  <div class="timeline-content">
                    <h4>1982</h4>
                    <p>Expanded our campus facilities and introduced modern teaching methods to support student growth and development.</p>
                  </div>
                </div>
              
                <div class="timeline-item">
                  <div class="timeline-dot"></div>
                  <div class="timeline-content">
                    <h4>1998</h4>
                    <p>Launched co-curricular and extracurricular programs to encourage holistic education and personal growth of students.</p>
                  </div>
                </div>
              
                <div class="timeline-item">
                  <div class="timeline-dot"></div>
                  <div class="timeline-content">
                    <h4>2010</h4>
                    <p>Introduced advanced learning resources, digital classrooms, and continued to strengthen our commitment to excellence in education.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        
          <div class="col-lg-6">
            <div class="about-image" data-aos="zoom-in" data-aos-delay="300">
                <?php the_post_thumbnail(array(600,400)); ?>
              
            
              <div class="mission-vision" data-aos="fade-up" data-aos-delay="400">
                <div class="mission">
                  <h3>Our Mission</h3>
                  <p>To provide a balanced education that nurtures intellectual curiosity, critical thinking, and moral values, empowering students to succeed in a dynamic world.</p>
                </div>
              
                <div class="vision">
                  <h3>Our Vision</h3>
                  <p>To be a leading educational institution that shapes responsible, confident, and compassionate individuals ready to make a positive impact on society.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-5">
  <div class="col-lg-12">
    <div class="core-values" data-aos="fade-up" data-aos-delay="500">
      <h3 class="text-center mb-4">Our Core Values</h3>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        
        <div class="col">
          <div class="value-card">
            <div class="value-icon">
              <i class="bi bi-book"></i>
            </div>
            <h4>Academic Excellence</h4>
            <p>We strive to deliver high-quality education that builds a strong foundation of knowledge and learning.</p>
          </div>
        </div>

        <div class="col">
          <div class="value-card">
            <div class="value-icon">
              <i class="bi bi-people"></i>
            </div>
            <h4>Character & Discipline</h4>
            <p>We instill values of honesty, respect, and responsibility to nurture disciplined and confident individuals.</p>
          </div>
        </div>

        <div class="col">
          <div class="value-card">
            <div class="value-icon">
              <i class="bi bi-lightbulb"></i>
            </div>
            <h4>Creativity & Innovation</h4>
            <p>We encourage curiosity, problem-solving, and innovative thinking to prepare students for future challenges.</p>
          </div>
        </div>

        <div class="col">
          <div class="value-card">
            <div class="value-icon">
              <i class="bi bi-globe"></i>
            </div>
            <h4>Global Perspective</h4>
            <p>We prepare students to be responsible global citizens, embracing diversity and respecting all cultures.</p>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>


      </div>

    </section>
<?php 
get_footer();

?>
