<?php get_header(); ?>

<main class="main">
  <!-- Single Gallery Section -->
  <section class="single-gallery-section container">

    <?php while ( have_posts() ) : the_post(); 
      $imagepath = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
    ?>

      <!-- Post Title -->
      <h1 class="gallery-post-title"><?php the_title(); ?></h1>

      <!-- Image + Sidebar Layout -->
      <div class="single-gallery-layout">

        <!-- Image -->
        <article class="single-gallery-post">
          <?php if ( $imagepath ) : ?>
            <div class="gallery-image">
              <img 
                src="<?php echo esc_url( $imagepath[0] ); ?>" 
                alt="<?php echo esc_attr( get_the_title() ); ?>"
              >
            </div>
          <?php endif; ?>
        </article>

        <!-- Sidebar -->
        <aside class="gallery-sidebar">

          <!-- Meta -->
          <div class="gallery-post-meta">
            <span class="date">
              <h3>Post Date:</h3>
              <p><?php echo get_the_date( 'F j, Y' ); ?></p>
            </span>

            <span class="author">
              <h3>Posted By:</h3>
              <p><?php the_author(); ?></p>
            </span>
          </div>

          <!-- Excerpt -->
          <?php if ( has_excerpt() ) : ?>
            <div class="gallery-excerpt">
              <?php the_excerpt(); ?>
            </div>
          <?php endif; ?>

        </aside>
      </div>

      <!-- Content -->
      <div class="gallery-post-content">
        <div class="gallery-post-body">
          <?php the_content(); ?>
        </div>
      </div>

    <?php endwhile; ?>

  </section>
</main>

<?php get_footer(); ?>
