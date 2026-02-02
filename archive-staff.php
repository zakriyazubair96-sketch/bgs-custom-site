<?php
/* Template Name: Staff Archive */
get_header();

// Get the page ID (the page using this template)
$page = get_page_by_path('staff');
$page_id = $page ? $page->ID : 0;

// Fetch banner and titles from that page
$banner           = get_post_meta($page_id, 'banner_image_url', true);
$main_title       = get_post_meta($page_id, 'main_title', true);
$main_description = get_post_meta($page_id, 'main_description', true);

$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$posts_per_page = get_option('posts_per_page');
$selected_departments = isset($_GET['department']) ? array_filter((array) $_GET['department']) : [];
$all_departments = get_terms([
    'taxonomy'   => 'department',
    'hide_empty' => true,
]);

$tax_query = ['relation' => 'AND'];
if (!empty($selected_departments)) {
    $tax_query[] = [
        'taxonomy' => 'department',
        'field'    => 'slug',
        'terms'    => $selected_departments,
        'operator' => 'IN',
    ];
}

$args = [
    'post_type'      => 'staff',
    'posts_per_page' => $posts_per_page,
    'paged'          => $paged,
    'orderby'        => 'title',
    'order'          => 'ASC',
];

if (count($tax_query) > 1) {
    $args['tax_query'] = $tax_query;
}

$query = new WP_Query($args);
?>

<div class="main">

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


    <div class="container py-5">
        <h3 class="mb-4">Our Staff</h3>
        <div class="row">        
            <aside class="col-md-3 mb-4">
                <div class="staff-filter-card">
                    <div class="filter-header">
                        <i class="bi bi-funnel"></i>
                        <h5>Filter Staff</h5>
                    </div>
                    <form method="get">
                        <div class="mb-3">                
                            <select name="department[]" class="form-select school-select" multiple>
                                <option value="" <?php echo empty($selected_departments) ? 'selected' : ''; ?>>
                                    All Departments
                                </option>
                                <?php foreach ($all_departments as $dept) : ?>
                                    <option value="<?php echo esc_attr($dept->slug); ?>"
                                        <?php echo in_array($dept->slug, $selected_departments) ? 'selected' : ''; ?>>
                                        <?php echo esc_html($dept->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>                               
                        <button type="submit" class="btn btn-school w-100 mb-2">
                            Apply Filter
                        </button>                              
                        <a href="<?php echo esc_url(get_post_type_archive_link('staff')); ?>" class="btn btn-outline-school w-100">
                            Reset Filter
                        </a>
                    </form>
                </div>
            </aside>
            <!-- Staff Grid -->
            <div class="col-md-9">         
                <div class="row g-4">
                    <?php if ($query->have_posts()) : ?>
                        <?php while ($query->have_posts()) : $query->the_post(); ?>
                            <div class="col-md-4">
                                <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                                    <div class="card h-100 p-3">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('large', ['class' => 'img-fluid mb-3']); ?>
                                        <?php endif; ?>
                                        <h5><?php the_title(); ?></h5>
                                        <?php the_excerpt(); ?>
                                    </div>
                                </a>
                            </div>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php else : ?>
                        <p>No staff found for selected filters.</p>
                    <?php endif; ?>
                </div>
                <!-- Pagination -->
                <div class="pagination-wrapper mt-4"class="" data-aos="fade-up" data-aos-delay="400">
                    <?php my_custom_pagination(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
