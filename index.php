<?php 
get_header(); 
$page_id = get_queried_object_id();
$banner           = get_post_meta($page_id, 'banner_image_url', true);
$main_title       = get_post_meta($page_id, 'main_title', true);
$main_description = get_post_meta($page_id, 'main_description', true);
?> 

<main class="main">

  <!-- 🟩 Hero Section -->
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

  <!-- 🟧 Blog Section (With Left Sidebar) -->
  <section class="blog-layout container">
    <div class="blog-grid">
      
      <!-- 🔹 Left Sidebar -->
      <aside class="blog-sidebar">
        <?php if (is_active_sidebar('sidebar')) : ?>
          <?php dynamic_sidebar('sidebar'); ?>
        <?php else : ?>
          <div class="default-sidebar">
            <h3>Categories</h3>
            <ul>
              <?php wp_list_categories(['title_li' => '']); ?>
            </ul>

            <h3>Recent Posts</h3>
            <ul>
              <?php
              $recent = wp_get_recent_posts(['numberposts' => 2]);
              foreach ($recent as $post) :
                echo '<li><a href="' . get_permalink($post['ID']) . '">' . esc_html($post['post_title']) . '</a></li>';
              endforeach;
              ?>
            </ul>
          </div>
        <?php endif; ?>
      </aside>

      <!-- 🔹 Right Blog Posts -->
      <div class="blog-posts">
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

        <!-- Pagination -->
        <div class="pagination-wrap">
          <?php 
            my_custom_pagination();
          ?>
        </div>
        
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>
