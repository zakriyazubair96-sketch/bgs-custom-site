<?php
/*
Template Name: Event
*/
get_header();

// ================= Page & Banner Meta =================
$page       = get_page_by_path('events');
$page_id    = $page ? $page->ID : 0;
$banner     = get_post_meta($page_id, 'banner_image_url', true);
$main_title = get_post_meta($page_id, 'main_title', true);
$main_desc  = get_post_meta($page_id, 'main_description', true);

// ================= Filters =================
$event_status   = isset($_GET['event_status']) ? sanitize_text_field($_GET['event_status']) : 'upcoming';
$event_day      = isset($_GET['event_day']) ? sanitize_text_field($_GET['event_day']) : '';
$event_month    = isset($_GET['event_month']) ? sanitize_text_field($_GET['event_month']) : '';
$event_search   = isset($_GET['event_search']) ? sanitize_text_field($_GET['event_search']) : '';
$selected_cat   = isset($_GET['event_category']) ? sanitize_text_field($_GET['event_category']) : '';
$today          = date('Y-m-d');
$paged          = get_query_var('paged') ?: 1;
$posts_per_page = get_option('posts_per_page');

// ================= Event Categories =================
$event_categories = get_terms([
    'taxonomy'   => 'event_category',
    'hide_empty' => true,
]);

// ================= Meta Query =================
$meta_query = ['relation' => 'AND'];

/* Status filter */
if ($event_status !== 'all') {

    if ($event_status === 'upcoming') {
        $meta_query[] = [
            'key'     => '_event_date',
            'value'   => $today,
            'compare' => '>=',
            'type'    => 'DATE',
        ];
    }

    if ($event_status === 'today') {
        $meta_query[] = [
            'key'     => '_event_date',
            'value'   => $today,
            'compare' => '=',
            'type'    => 'DATE',
        ];
    }

    if ($event_status === 'past') {
        $meta_query[] = [
            'key'     => '_event_date',
            'value'   => $today,
            'compare' => '<',
            'type'    => 'DATE',
        ];
    }
}

/* Day filter (overrides status) */
if (!empty($event_day)) {
    $meta_query = [
        [
            'key'     => '_event_date',
            'value'   => $event_day,
            'compare' => '=',
            'type'    => 'DATE',
        ]
    ];
}

/* Month filter */
if (!empty($event_month)) {
    $meta_query[] = [
        'key'     => '_event_date',
        'value'   => $event_month,
        'compare' => 'LIKE',
    ];
}


// ================= Event Query =================
$args = [
    'post_type'      => 'event',
    'posts_per_page' => $posts_per_page,
    'paged'          => $paged,
    'meta_key'       => '_event_date',
    'orderby'        => 'meta_value',
    'order'          => 'ASC',
    'meta_query'     => $meta_query,
    's'              => $event_search,
];

if ($selected_cat) {
    $args['tax_query'] = [
        [
            'taxonomy' => 'event_category',
            'field'    => 'slug',
            'terms'    => $selected_cat,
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

// ================= Calendar Setup =================
$calendar_month = isset($_GET['cal_month']) ? intval($_GET['cal_month']) : date('m');
$calendar_year  = isset($_GET['cal_year']) ? intval($_GET['cal_year']) : date('Y');

$first_day     = strtotime("$calendar_year-$calendar_month-01");
$days_in_month = date('t', $first_day);
$start_weekday = date('w', $first_day); // 0 (Sun) - 6 (Sat)
$month_name    = date('F Y', $first_day);

// Fetch month events
$month_events = [];
$calendar_query = new WP_Query([
    'post_type'      => 'event',
    'posts_per_page' => -1,
    'meta_query'     => [
        [
            'key'     => '_event_date',
            'value'   => ["$calendar_year-$calendar_month-01", "$calendar_year-$calendar_month-$days_in_month"],
            'compare' => 'BETWEEN',
            'type'    => 'DATE',
        ]
    ]
]);
while ($calendar_query->have_posts()) {
    $calendar_query->the_post();
    $day = date('j', strtotime(get_post_meta(get_the_ID(), '_event_date', true)));
    $month_events[$day][] = get_the_title();
}
wp_reset_postdata();

// ================= Total Events =================
$total_events = wp_count_posts('event')->publish;

?>

<main class="main">
    <!-- ===== Banner ===== -->
    <div class="page-title dark-background" style="background-image: url('<?php echo esc_url($banner); ?>');">
        <div class="container position-relative">
            <?php if ($main_title): ?><h1><?php echo esc_html($main_title); ?></h1><?php endif; ?>
            <div class="mx-auto" style="width: 60%;">
                <?php if ($main_desc): ?><p><?php echo esc_html($main_desc); ?></p><?php endif; ?>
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
            <!-- Filter Bar -->
            <form method="get" class="event-filter-bar">
                <select name="event_status">
                    <option value="all" <?php selected($event_status,'all'); ?>>All</option>
                    <option value="upcoming" <?php selected($event_status,'upcoming'); ?>>Upcoming</option>
                    <option value="today" <?php selected($event_status,'today'); ?>>Today</option>
                    <option value="past" <?php selected($event_status,'past'); ?>>Past</option>
                </select>
                <input type="search" name="event_search" placeholder="Search events"
                       value="<?php echo esc_attr($event_search); ?>">
                <button class="btn-event">Find Events</button>
            </form>

            <!-- Events List -->
            <div class="col-lg-9">
                <div class="events-list">
                    <?php if ($events->have_posts()) : ?>
                        <?php while ($events->have_posts()) : $events->the_post();
                            $date     = get_post_meta(get_the_ID(), '_event_date', true);
                            $start    = get_post_meta(get_the_ID(), '_event_start_time', true);
                            $end      = get_post_meta(get_the_ID(), '_event_end_time', true);
                            $location = get_post_meta(get_the_ID(), '_event_location', true);
                            $event_end_datetime = $date . ' ' . $end;
                            $is_closed = (strtotime($event_end_datetime) < current_time('timestamp'));
                        ?>
                        <div class="event-item" data-aos="fade-up">
                            <div class="event-date">
                                <span class="day"><?php echo date('d', strtotime($date)); ?></span>
                                <span class="month"><?php echo strtoupper(date('M', strtotime($date))); ?></span>
                            </div>
                            <div class="event-content">
                                <h3><?php the_title(); ?></h3>
                                <div class="event-meta">
                                    <p><i class="bi bi-clock"></i> <?php echo date('h:i A', strtotime($start)); ?> - <?php echo date('h:i A', strtotime($end)); ?></p>
                                    <p><i class="bi bi-geo-alt"></i> <?php echo esc_html($location); ?></p>
                                </div>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 28); ?></p>
                                <div class="event-buttons">
                                    <a href="<?php the_permalink(); ?>" class="btn-event">Learn More <i class="bi bi-arrow-right"></i></a>
                                    <?php if ($is_closed): ?>
                                        <a href="" class="btn-register btn-closed" disabled>Closed <i class="bi bi-x-circle"></i></a>     
                                    <?php else: ?>
                                        <a href="<?php echo esc_url(add_query_arg('event_id', get_the_ID(), site_url('/event-registration'))); ?>" class="btn-register">Register Now <i class="bi bi-pencil-square"></i></a>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php else: ?>
                        <p>No events found.</p>
                    <?php endif; ?>
                </div>
                <!-- Pagination -->
                <div class="pagination-wrapper" data-aos="fade-up" data-aos-delay="400">
                    <?php my_custom_pagination($events); ?>
                </div>
            </div>
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="sidebar">
                    <!-- Calendar Widget -->
<div class="sidebar-item calendar-widget">
    <h3 class="sidebar-title">Upcoming Events</h3>
    <div class="calendar-header d-flex justify-content-between align-items-center">
        <?php
        $prev_month = $calendar_month - 1;
        $prev_year  = $calendar_year;
        if ($prev_month < 1) { $prev_month = 12; $prev_year--; }
        $next_month = $calendar_month + 1;
        $next_year  = $calendar_year;
        if ($next_month > 12) { $next_month = 1; $next_year++; }
        ?>
        <a href="?cal_month=<?php echo $prev_month; ?>&cal_year=<?php echo $prev_year; ?>" class="calendar-nav">‹</a>
        <span class="calendar-title"><?php echo esc_html($month_name); ?></span>
        <a href="?cal_month=<?php echo $next_month; ?>&cal_year=<?php echo $next_year; ?>" class="calendar-nav">›</a>
    </div>

    <div class="calendar-grid">
        <?php 
        $week_days = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];
        foreach ($week_days as $wd) {
            echo '<div class="calendar-weekday">'.$wd.'</div>';
        }

        // Empty cells for first day of month
        for ($i = 0; $i < $start_weekday; $i++) {
            echo '<div class="calendar-day empty"></div>';
        }

        // Days of the month
        for ($day = 1; $day <= $days_in_month; $day++) :
            $has_event = isset($month_events[$day]);
            $event_titles = $has_event ? implode(', ', $month_events[$day]) : '';
            $day_date = $calendar_year.'-'.str_pad($calendar_month,2,'0',STR_PAD_LEFT).'-'.str_pad($day,2,'0',STR_PAD_LEFT);

            // Only mark as closed if this day has an event and it is in the past
            $is_event_closed = $has_event && strtotime($day_date) < strtotime(date('Y-m-d'));

            // CSS classes
            $day_classes = '';
            if ($has_event && !$is_event_closed) $day_classes .= ' has-event';
            if ($is_event_closed) $day_classes .= ' event-closed';
        ?>
            <div class="calendar-day <?php echo $day_classes; ?>"
                 title="<?php echo esc_attr($is_event_closed ? $event_titles.' (Closed)' : $event_titles); ?>"
                 <?php if (!$is_event_closed) : ?>
                     onclick="window.location='?event_day=<?php echo $day_date; ?>'"
                 <?php endif; ?>>
                <?php echo $day; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>


                    <!-- Featured Event -->
                    <?php if ($featured_event_query->have_posts()) : while ($featured_event_query->have_posts()) : $featured_event_query->the_post();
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
                    <?php endwhile; wp_reset_postdata(); endif; ?>
                    <?php if (!empty($event_categories)) : ?>
                    <div class="sidebar-item" data-aos="fade-up" data-aos-delay="300">
                        <h3 class="sidebar-title">Event Categories</h3>
                        <div class="categories">
                            <ul>
                                <li>
                                    <a href="<?php echo esc_url(get_permalink($page_id)); ?>" class="<?php echo empty($selected_category) ? 'active' : ''; ?>">  All <span>(<?php echo esc_html($total_events); ?>)</span></a>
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
