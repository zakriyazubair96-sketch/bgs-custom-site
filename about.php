<?php
/*
Template Name: About Us
*/
get_header();

// Main fields
$about_main_title = get_post_meta(get_the_ID(),'about_main_title', true);

$history_heading  = get_post_meta(get_the_ID(),'history_heading', true);
$history_paragraf = get_post_meta(get_the_ID(),'history_paragraf', true);
$history_content  = get_post_meta(get_the_ID(),'history_content', true);

$mission_heading  = get_post_meta(get_the_ID(),'mission_heading', true);
$mission_text     = get_post_meta(get_the_ID(),'mission_text', true);

$vision_heading   = get_post_meta(get_the_ID(),'vision_heading', true);
$vision_text      = get_post_meta(get_the_ID(),'vision_text', true);

$core_heading     = get_post_meta(get_the_ID(),'core_heading', true);
$banner = get_post_meta(get_the_ID(), 'banner_image_url', true);
$main_title       = get_post_meta(get_the_ID(), 'main_title', true);
$main_description = get_post_meta(get_the_ID(), 'main_description', true);

// Core values
$core_titles = $core_texts = [];
for ($i = 1; $i <= 4; $i++) {
    $core_titles[$i] = get_post_meta(get_the_ID(), "core_title_$i", true);
    $core_texts[$i]  = get_post_meta(get_the_ID(), "core_text_$i", true);
}

// About image
$about_image_url = get_post_meta(get_the_ID(), 'about_image_url', true);
?>

<main class="main">
<div class="page-title dark-background" style="background-image: url('<?php echo esc_url($banner); ?>');">
    <div class="container position-relative">

        <?php if ($main_title): ?>
            <h1><?php echo esc_html($main_title); ?></h1>
        <?php endif; ?>

        <div class="mx-auto" style="width: 60%;">
            <?php if ($main_description): ?>
                <p><?php echo esc_html($main_description); ?></p>
            <?php endif; ?>
        </div>

        <nav class="breadcrumbs">
            <ol>
                <li><a href="<?php echo home_url(); ?>">Home</a></li>
                <li class="current"><?php the_title(); ?></li>
            </ol>
        </nav>

    </div>
</div>
  <!-- End Page Title -->

  <!-- History / Story Section -->
  <section id="history" class="history section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="about-content" data-aos="fade-up" data-aos-delay="200">
            <?php if ($history_heading): ?>
              <h3><?php echo esc_html($about_main_title); ?></h3>
            <?php endif; ?>
            <h2><?php echo esc_html($history_heading); ?></h2>
            <?php if ($history_paragraf): ?>
              <p><?php echo esc_html($history_paragraf); ?></p>
            <?php endif; ?>
            
            <?php if (!empty($history_content)) : ?>
                <?php echo wp_kses_post($history_content); ?>
            <?php endif; ?>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="about-image aos-init aos-animate" data-aos="zoom-in" data-aos-delay="300">
            <?php 
            // Get image URL from meta
            $about_image_url = get_post_meta(get_the_ID(), 'about_image_url', true); 
            ?>
            <img src="<?php echo esc_url($about_image_url ? $about_image_url : 'assets/img/education/campus-5.webp'); ?>" 
                 alt="Campus" class="img-fluid rounded">

            <div class="mission-vision aos-init aos-animate" data-aos="fade-up" data-aos-delay="400">
              <div class="mission">
                <h3><?php echo esc_html(get_post_meta(get_the_ID(), 'mission_heading', true) ?: 'Our Mission'); ?></h3>
                <p><?php echo wp_kses_post(get_post_meta(get_the_ID(), 'mission_text', true) ?: 'To provide a balanced education that nurtures intellectual curiosity, critical thinking, and moral values, empowering students to succeed in a dynamic world.'); ?></p>
              </div>

              <div class="vision">
                <h3><?php echo esc_html(get_post_meta(get_the_ID(), 'vision_heading', true) ?: 'Our Vision'); ?></h3>
                <p><?php echo wp_kses_post(get_post_meta(get_the_ID(), 'vision_text', true) ?: 'To be a leading educational institution that shapes responsible, confident, and compassionate individuals ready to make a positive impact on society.'); ?></p>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Core Values Section -->
    <?php if ($core_heading): ?>
    <div class="row mt-5">
      <div class="col-lg-12">
        <div class="core-values" data-aos="fade-up" data-aos-delay="500">
          <h3 class="text-center mb-4"><?php echo esc_html($core_heading); ?></h3>
          <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
    
            <!-- Core Value 1 -->
            <?php if ($core_titles[1] || $core_texts[1]): ?>
            <div class="col">
              <div class="value-card">
                <div class="value-icon">
                  <i class="<?php echo esc_attr(get_post_meta(get_the_ID(), 'core_icon_1', true)); ?>"></i>
                </div>
                <h4><?php echo esc_html($core_titles[1]); ?></h4>
                <p><?php echo wp_kses_post($core_texts[1]); ?></p>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Core Value 2 -->
            <?php if ($core_titles[2] || $core_texts[2]): ?>
            <div class="col">
              <div class="value-card">
                <div class="value-icon">
                  <i class="<?php echo esc_attr(get_post_meta(get_the_ID(), 'core_icon_2', true)); ?>"></i>
                </div>
                <h4><?php echo esc_html($core_titles[2]); ?></h4>
                <p><?php echo wp_kses_post($core_texts[2]); ?></p>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Core Value 3 -->
            <?php if ($core_titles[3] || $core_texts[3]): ?>
            <div class="col">
              <div class="value-card">
                <div class="value-icon">
                  <i class="<?php echo esc_attr(get_post_meta(get_the_ID(), 'core_icon_3', true)); ?>"></i>
                </div>
                <h4><?php echo esc_html($core_titles[3]); ?></h4>
                <p><?php echo wp_kses_post($core_texts[3]); ?></p>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Core Value 4 -->
            <?php if ($core_titles[4] || $core_texts[4]): ?>
            <div class="col">
              <div class="value-card">
                <div class="value-icon">
                  <i class="<?php echo esc_attr(get_post_meta(get_the_ID(), 'core_icon_4', true)); ?>"></i>
                </div>
                <h4><?php echo esc_html($core_titles[4]); ?></h4>
                <p><?php echo wp_kses_post($core_texts[4]); ?></p>
              </div>
            </div>
            <?php endif; ?>
            
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
            
    </div>
  </section>
  <section id="leadership" class="leadership section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row mb-5">
        <div class="col-lg-5" data-aos="fade-left" data-aos-delay="300">
          <div class="about-image">
            <?php 
            $leader_image_2 = get_post_meta(get_the_ID(), 'leader_image_2', true);
            if ($leader_image_2): ?>
                <img src="<?php echo esc_url($leader_image_2); ?>"
                     alt="Leadership Image"
                     class="img-fluid rounded">
            <?php endif; ?>
          </div>
        </div>        
        <div class="col-lg-7" data-aos="fade-right" data-aos-delay="200">
          <h3 class="section-subtitle">
            <?php echo esc_html( get_post_meta(get_the_ID(), 'leader_small_heading', true) ); ?>
          </h3>
          <h2 class="section-heading">
            <?php echo esc_html( get_post_meta(get_the_ID(), 'leader_main_heading', true) ); ?>
          </h2>
          <p class="section-description">
            <?php echo esc_html( get_post_meta(get_the_ID(), 'leader_description', true) ); ?>
          </p>
          <div class="stats-container mt-4">
            <div class="row">
              <div class="col-md-4 col-6">
                <div class="stat-item">
                  <h3>
                    <?php echo esc_html( get_post_meta(get_the_ID(), 'stat_1_number', true) ); ?>
                  </h3>
                  <p>
                    <?php echo esc_html( get_post_meta(get_the_ID(), 'stat_1_label', true) ); ?>
                  </p>
                </div>
              </div>
              <div class="col-md-4 col-6">
                <div class="stat-item">
                  <h3>
                    <?php echo esc_html( get_post_meta(get_the_ID(), 'stat_2_number', true) ); ?>
                  </h3>
                  <p>
                    <?php echo esc_html( get_post_meta(get_the_ID(), 'stat_2_label', true) ); ?>
                  </p>
                </div>
              </div>
              <div class="col-md-4 col-6">
                <div class="stat-item">
                  <h3>
                    <?php echo esc_html( get_post_meta(get_the_ID(), 'stat_3_number', true) ); ?>
                  </h3>
                  <p>
                    <?php echo esc_html( get_post_meta(get_the_ID(), 'stat_3_label', true) ); ?>
                  </p>
                </div>
              </div>                
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
