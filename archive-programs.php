<?php
/*
Template Name: Program
*/
get_header();
$page_id = get_queried_object_id();
$banner           = get_post_meta($page_id, 'banner_image_url', true);
$main_title       = get_post_meta($page_id, 'main_title', true);
$main_description = get_post_meta($page_id, 'main_description', true);
?>
<main class="main">

<!-- ===== Banner ===== -->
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
                <li class="current"><?php echo get_the_title($page_id); ?></li>
            </ol>
        </nav>

    </div>

    <!-- Breadcrumbs -->


  </div>

    </div>
<section id="featured-programs" class="featured-programs section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Our Programs</h2>
    <p>
      From the very first step in Play Group to the completion of Matriculation,
      Beacon Grammar School nurtures every child with care, discipline, and quality education.
    </p>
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
            </main>
<?php get_footer(); ?>
