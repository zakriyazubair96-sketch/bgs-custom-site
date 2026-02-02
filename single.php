
<?php 
get_header(); 
?>

<main class="main">
  <!-- Hero Section -->
  <!-- Single Blog Post Section -->
  <section class="single-post-section">
    <div class="container">

      <?php while (have_posts()) { 
        the_post(); 
        $imagepath = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large'); 
      ?>

      <!-- 🔹 Two-column layout (Post + Sidebar) -->
      <div class="single-post-layout">
        <article class="single-post">
          <?php if ($imagepath) { ?>
            <img src="<?php echo esc_url($imagepath[0]); ?>" alt="<?php the_title(); ?>" class="single-post-image">
          <?php } ?>
          <div class="single-post-content">
            <h1 class="single-post-title"><?php the_title(); ?></h1>
            <div class="single-post-meta">
              <span class="single-post-date"><?php echo get_the_date('F j, Y'); ?></span>
              <span class="meta-separator">•</span>
              <span class="single-post-author">By <?php the_author(); ?></span>
            </div>
            <div class="single-post-body">
              <?php the_content(); ?>
          </div>
          <div class="back-to-blog">
            <a href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>" class="btn-back-blog">
                ← Back to Blog
            </a>
          </div>
            <!-- 🔹 Extra Text Section -->
            <div class="extra-text-box">
              <?php
                if (comments_open() || get_comments_number()) :  
                  echo '<h3 class="comment-list-title">Comments</h3>';
                  echo '<ul class="comment-list">';
                  wp_list_comments([
                    'style' => 'ul',
                    'avatar_size' => 50,
                    'per_page' => 10,
                    'reply_button' => 'Reply',
                  ]);
                  echo '</ul>';
                else :
                  echo '<p>No comments yet. Be the first to share your thoughts!</p>';
                endif;
              ?>
            </div>
        </article>
        <!-- 🔹 Sidebar Comment Section -->
        <aside class="comment-sidebar">          
          <?php comment_form(); ?>
        </aside>
      </div>
      <?php } ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
