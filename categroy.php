<?php 
get_header(); 
?> 
<main class="main">
  <!-- Hero Section -->
    <div class="page-title dark-background" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/img/education/showcase-1.webp);">
      <div class="container position-relative">
        <h1>Blog</h1>
        
        <div class="mx-auto" style="width: 60%;">
          <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
        </div>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="<?php echo site_URl() ?>">Home</a></li>
            <li class="current"><a href=""><?php the_title() ?></a></li>
          </ol>
        </nav>
      </div>
    </div>
  <!-- blog section -->
<section class="blog-section">
    <?php while (have_posts()) { 
        the_post(); 
        $imagepath = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
    ?>
    
    <div class="blog-item">
        <?php if ($imagepath) { ?>
            <img src="<?php echo esc_url($imagepath[0]); ?>" alt="<?php the_title(); ?>" class="blog-image">
        <?php } ?>
        
        <div class="blog-content">
            <h2 class="blog-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>
            
            <p class="blog-excerpt">
                <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
            </p>
            
            <p class="blog-date"> <?php echo get_the_date('F j, Y'); ?></p>
            
            <a href="<?php the_permalink(); ?>" class="read-more-btn">Read More →</a>
        </div>
    </div>
    
    <?php } ?>
</section>
<?php echo wp_pagenavi();?>


</main>
<?php get_footer(); ?>      