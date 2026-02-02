<?php
/* Template Name: Gallery */
get_header();

// Get the current page ID
$page = get_page_by_path('gallery');
$page_id = $page ? $page->ID : 0;

// Fetch banner meta
$banner           = get_post_meta($page_id, 'banner_image_url', true);
$main_title       = get_post_meta($page_id, 'main_title', true);
$main_description = get_post_meta($page_id, 'main_description', true);

// Album filter
$selected_album = isset($_GET['gallery_album']) ? sanitize_text_field($_GET['gallery_album']) : 'all';

// Get all gallery albums
$terms = get_terms([
    'taxonomy'   => 'gallery_album',
    'hide_empty' => true,
]);
if (!is_array($terms)) $terms = [];

// WP_Query for gallery
$args = [
    'post_type'      => 'gallery',
    'posts_per_page' => get_option('posts_per_page'),
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
];

if ($selected_album !== 'all') {
    $args['tax_query'] = [
        [
            'taxonomy' => 'gallery_album',
            'field'    => 'slug',
            'terms'    => $selected_album,
        ]
    ];
}

$gallery_query = new WP_Query($args);

// Gallery page URL
$gallery_url = get_permalink($page_id);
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
                <li class="current"><?php echo get_the_title($page_id); ?></li>
            </ol>
        </nav>

    </div>
</div>
    <div class="container">
        <section class="gallery-section">
            <!-- Section Header -->
            <div class="section-header text-center">
                <h2>Life on Campus</h2>
                <p>Moments captured from campus life</p>
            </div>
            <!-- Filters -->
            <div class="gallery-filters text-center mb-4">
                <a href="<?php echo esc_url($gallery_url); ?>" class="filter-btn <?php echo ($selected_album === 'all') ? 'active' : ''; ?>">All</a>             
                <?php foreach ($terms as $term) : ?>
                    <a href="<?php echo esc_url(add_query_arg('gallery_album', $term->slug, $gallery_url)); ?>" class="filter-btn <?php echo ($selected_album === $term->slug) ? 'active' : ''; ?>">
                        <?php echo esc_html($term->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Gallery Grid -->
            <div class="row gallery-grid">
                <?php if ($gallery_query->have_posts()) : ?>
                    <?php while ($gallery_query->have_posts()) : $gallery_query->the_post(); ?>
                        <div class="col-lg-4 col-md-6 mb-4 gallery-item">
                            <a href="<?php the_permalink(); ?>" class="gallery-card-link">
                                <div class="gallery-card position-relative">
                                    <?php the_post_thumbnail('large', ['class' => 'img-fluid']); ?>
                                    <div class="gallery-overlay">
                                        <span class="gallery-icon mb-2">
                                            <i class="bi bi-arrows-fullscreen fs-3"></i>
                                        </span>
                                        <h4><?php the_title(); ?></h4>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p class="text-center">No images found</p>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="pagination-wrap mt-4 text-center">
                <?php
                    if (function_exists('my_custom_pagination')) {
                        my_custom_pagination($gallery_query);
                    }
                ?>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>
