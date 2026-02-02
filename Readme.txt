/* --------------------------------------------------------------------------------------------------------------------------------
   🌟 Beacon Grammar School WordPress Theme
   Theme Name: Beacon Grammar School
   Description: Modern School Website Theme
   Author: EYECIX TECHNOLOGIES (SMC-PRIVATE) LIMITED
   Author URI: https://eyecix.com
   Version: 1.0
-------------------------------------------------------------------------------------------------------------------------------- */


/* ================================================================================================================================
   🧩 WORDPRESS THEME DEVELOPMENT QUICK REFERENCE
================================================================================================================================ */


/* --------------------------------------------------------------------------------------------------------------------------------
   1️⃣ Get Theme URL
   ✅ Use this function to get the URL of your theme’s root directory
-------------------------------------------------------------------------------------------------------------------------------- */

// Returns the URL of the active theme directory
<?php echo get_template_directory_uri(); ?>

<!-- ✅ Example: Linking CSS or Images -->
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css">
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Logo">

<!-- ⚠️ Older alternative (not recommended for new themes) -->
<?php bloginfo('template_directory'); ?>

<!-- 🧾 Output Example -->
<!-- https://example.com/wp-content/themes/beacon-grammar-school -->



/* --------------------------------------------------------------------------------------------------------------------------------
   2️⃣ Include Header & Footer
   ✅ Use these functions to include your common header and footer files
-------------------------------------------------------------------------------------------------------------------------------- */

<?php get_header(); ?>
<?php get_footer(); ?>

<!-- 🧩 For custom headers or footers -->
<?php get_header('inner'); ?>  <!-- Loads header-inner.php -->
<?php get_footer('custom'); ?> <!-- Loads footer-custom.php -->



/* --------------------------------------------------------------------------------------------------------------------------------
   3️⃣ Register & Display Navigation Menus
   ✅ Add this code inside functions.php to create menu locations
-------------------------------------------------------------------------------------------------------------------------------- */

<?php
function beacon_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'beacon'),
        'footer'  => __('Footer Menu', 'beacon'),
    ));
}
add_action('init', 'beacon_register_menus');
?>

<!-- ✅ Display the menu in header.php -->
<?php
wp_nav_menu(array(
    'theme_location' => 'primary',
    'container'      => 'nav',
    'menu_class'     => 'main-menu',
));
?>



/* --------------------------------------------------------------------------------------------------------------------------------
   4️⃣ Display Default Page / Post Content
   ✅ Common WordPress Template Tags
-------------------------------------------------------------------------------------------------------------------------------- */

// Display the post or page title
<?php the_title(); ?>

// Display the main content
<?php the_content(); ?>

// Display featured image (after enabling thumbnail support)
<?php the_post_thumbnail('full'); ?>

// Display site homepage URL
<?php echo site_url(); ?>



/* --------------------------------------------------------------------------------------------------------------------------------
   5️⃣ Enable & Display Featured Images
   ✅ Add this inside functions.php
-------------------------------------------------------------------------------------------------------------------------------- */

<?php add_theme_support('post-thumbnails'); ?>

<!-- 🧩 Display the featured image -->
<?php the_post_thumbnail(); ?>

<!-- 🖼️ Predefined thumbnail sizes -->
<?php the_post_thumbnail('thumbnail'); ?>  <!-- 150x150 -->
<?php the_post_thumbnail('medium'); ?>     <!-- 300x300 -->
<?php the_post_thumbnail('large'); ?>      <!-- 1024x1024 -->
<?php the_post_thumbnail('full'); ?>       <!-- Original size -->

<!-- 🧩 Custom image size -->
<?php the_post_thumbnail(array(600, 400)); ?> <!-- Custom resolution -->



/* --------------------------------------------------------------------------------------------------------------------------------
   6️⃣ Display Custom Logo (Header Image)
   ✅ Use this to display a dynamic logo from the customizer
-------------------------------------------------------------------------------------------------------------------------------- */

<?php 
$logo = get_header_image(); 
?>
<img src="<?php echo esc_url($logo); ?>" alt="Beacon Grammar School Logo" class="site-logo" style="height:60px;">
<h1 class="sitename mb-0">Beacon Grammar School</h1>



/* --------------------------------------------------------------------------------------------------------------------------------
   7️⃣ Useful Template Tags
   ✅ Handy snippets for theme design
-------------------------------------------------------------------------------------------------------------------------------- */

// Display post URL
<?php the_permalink(); ?>

// Display post excerpt (trimmed words)
<?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>

// Display publish date
<?php echo get_the_date('F j, Y'); ?>

// Display author name
<?php the_author(); ?>

// Display category names
<?php the_category(', '); ?>

// Display tags
<?php the_tags('<p>Tags: ', ', ', '</p>'); ?>


wp_list_comments();
comment_form();
get_post_thumbnail_id();

<title>
    <?php 
      bloginfo('name'); 
      if ( !is_front_page() ) { 
        echo ' | '; 
        wp_title(''); 
      }
      if ( is_front_page() ) { 
        echo ' | '; 
        bloginfo('description'); 
      }
    ?>
  </title>

add_theme_support('custom-background');
single_cat_title(); catgrey get kalye....

<!-- Category Filter Buttons -->
Function	Why Use?	Simple Explanation
get_terms()	WP سے categories لینے کیلئے	DB سے سارے terms fetch کرتا ہے
sanitize_text_field()	Security	User input safe بناتا ہے
esc_attr()	URL safe بناتا ہے	Output کو HTML attribute میں safe کرتا ہے
esc_html()	Text safe بناتا ہے	HTML injection روکنے کے لیے


  // add_meta_box() WordPress built-in function hai
    // Arguments:
    // 1) ID of meta box
    // 2) Title of the box
    // 3) Callback function to render fields
    // 4) Post type (staff)
    // 5) Context: 'normal', 'side', 'advanced'
    // 6) Priority: 'default', 'high', 'low'
 update_post_meta
 get_post_meta

        backup events/////
        <?php
/*
Template Name: Event
*/
get_header();

// ================= Banner Meta =================
$page = get_page_by_path('events');
$page_id = $page ? $page->ID : 0;
$banner           = get_post_meta($page_id, 'banner_image_url', true);
$main_title       = get_post_meta($page_id, 'main_title', true);
$main_description = get_post_meta($page_id, 'main_description', true);

// ================= Pagination =================
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$posts_per_page = get_option('posts_per_page');

// ================= Event Categories =================
$event_categories = get_terms([
    'taxonomy'   => 'event_category',
    'hide_empty' => true,
]);

// ================= Category Filter =================
$total_events = wp_count_posts('event')->publish;
$selected_category = isset($_GET['event_category']) ? sanitize_text_field($_GET['event_category']) : '';

$args = [
    'post_type'      => 'event',
    'posts_per_page' => $posts_per_page,
    'paged'          => $paged,
    'meta_key'       => '_event_date',
    'orderby'        => 'meta_value',
    'order'          => 'ASC',
];

if ($selected_category) {
    $args['tax_query'] = [
        [
            'taxonomy' => 'event_category',
            'field'    => 'slug',
            'terms'    => $selected_category,
        ]
    ];
}

$events = new WP_Query($args);

// ================= Featured Event =================
$featured_event_query = new WP_Query([
    'post_type'      => 'event',
    'posts_per_page' => 1,
    'meta_key'       => '_event_featured',
    'meta_value'     => '1',
]);
// ================= Auto Update Featured Event =================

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
</div>

<!-- ===== Events Section ===== -->
<section id="events-2" class="events-2 section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">

            <!-- Events List -->
            <div class="col-lg-8">
                <div class="events-list">
                    <?php 
                    $has_upcoming = false;
                    if ($events->have_posts()) : 
                        while ($events->have_posts()) : $events->the_post(); 
                            $date     = get_post_meta(get_the_ID(), '_event_date', true);
                            $start    = get_post_meta(get_the_ID(), '_event_start_time', true);
                            $end      = get_post_meta(get_the_ID(), '_event_end_time', true);
                            $location = get_post_meta(get_the_ID(), '_event_location', true);

                            // Combine date + end time
                            $event_end_datetime = $date . ' ' . $end;

                            // Skip past events
                            if(strtotime($event_end_datetime) < current_time('timestamp')) continue;

                            $has_upcoming = true;
                    ?>
                    <div class="event-item" data-aos="fade-up">
                        <div class="event-date">
                            <span class="day"><?php echo date('d', strtotime($date)); ?></span>
                            <span class="month"><?php echo strtoupper(date('M', strtotime($date))); ?></span>
                        </div>
                        <div class="event-content">
                            <h3><?php the_title(); ?></h3>
                            <div class="event-meta">
                                <p><i class="bi bi-clock"></i>
                                    <?php echo date('h:i A', strtotime($start)); ?> - <?php echo date('h:i A', strtotime($end)); ?>
                                </p>
                                <p><i class="bi bi-geo-alt"></i> <?php echo esc_html($location); ?></p>
                            </div>
                            <p><?php echo wp_trim_words(get_the_excerpt(), 28); ?></p>

                            <!-- Learn More + Register Button -->
                        <div class="event-buttons">
                            <a href="<?php the_permalink(); ?>" class="btn-event">
                                Learn More <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="<?php echo esc_url(add_query_arg('event_id', get_the_ID(), site_url('/event-registration'))); ?>" class="btn-register">
                                Register Now <i class="bi bi-pencil-square"></i>
                            </a>
                        </div>
                        </div>
                    </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                    <?php 
                        if (!$has_upcoming) {
                            echo '<p>No upcoming events found.</p>';
                        }
                    ?>
                    <?php else : ?>
                        <p>No upcoming events found.</p>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper" data-aos="fade-up" data-aos-delay="400">
                    <?php my_custom_pagination($events); ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar">

                    <!-- Featured Event -->
                    <?php if ($featured_event_query->have_posts()) : ?>
                        <?php while ($featured_event_query->have_posts()) : $featured_event_query->the_post();
                            $f_date = get_post_meta(get_the_ID(), '_event_date', true);
                        ?>
                        <div class="sidebar-item featured-event" data-aos="fade-up" data-aos-delay="200">
                            <h3 class="sidebar-title">Featured Event</h3>
                            <div class="featured-event-content">
                                <?php the_post_thumbnail('medium', ['class'=>'img-fluid']); ?>
                                <h4><?php the_title(); ?></h4>
                                <p><i class="bi bi-calendar-event"></i> <?php echo date('F d, Y', strtotime($f_date)); ?></p>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>
                                <a href="<?php the_permalink(); ?>" class="btn-register">Register Now</a>
                            </div>
                        </div>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php endif; ?>

                    <!-- Event Categories -->
                    <?php if (!empty($event_categories)) : ?>
                    <div class="sidebar-item" data-aos="fade-up" data-aos-delay="300">
                        <h3 class="sidebar-title">Event Categories</h3>
                        <div class="categories">
                            <ul>
                                <li>
                                    <a href="<?php echo esc_url(get_permalink($page_id)); ?>"
                                       class="<?php echo empty($selected_category) ? 'active' : ''; ?>">
                                        All <span>(<?php echo esc_html($total_events); ?>)</span>
                                    </a>
                                </li>
                                <?php foreach ($event_categories as $term) : ?>
                                    <li>
                                        <a href="<?php echo esc_url(add_query_arg('event_category', $term->slug, get_permalink($page_id))); ?>"
                                           class="<?php echo ($selected_category === $term->slug) ? 'active' : ''; ?>">
                                            <?php echo esc_html($term->name); ?>
                                            <span>(<?php echo esc_html($term->count); ?>)</span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>
