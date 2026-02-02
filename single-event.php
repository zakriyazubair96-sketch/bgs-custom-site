<?php
get_header();

// ================= Event Meta =================
$event_id        = get_the_ID();
$event_date      = get_post_meta($event_id, '_event_date', true);
$event_start     = get_post_meta($event_id, '_event_start_time', true);
$event_end       = get_post_meta($event_id, '_event_end_time', true);
$event_location  = get_post_meta($event_id, '_event_location', true);
$organizer_id    = get_post_meta($event_id, '_event_organizer', true);
$featured_image  = get_the_post_thumbnail_url($event_id, 'large');
?>

<main class="main">

    <!-- Page Title / Banner -->
    <div class="page-title dark-background" style="background-image: url('<?php echo esc_url($featured_image); ?>');">
        <div class="container position-relative">
            <h1><?php the_title(); ?></h1>
            <p><?php echo wp_trim_words(get_the_content(), 30); ?></p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="<?php echo esc_url(home_url()); ?>">Home</a></li>
                    <li class="current"><?php the_title(); ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Event Section -->
    <section id="event" class="event section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row">

                <!-- Main Event Content -->
                <div class="col-lg-8">

                    <?php if ($featured_image): ?>
                    <div class="event-image mb-4" data-aos="fade-up">
                        <img src="<?php echo esc_url($featured_image); ?>" alt="<?php the_title(); ?>" class="img-fluid rounded">
                    </div>
                    <?php endif; ?>

                    <div class="event-meta mb-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="row g-3">
                            <?php if ($event_date): ?>
                            <div class="col-md-4">
                                <div class="meta-item">
                                    <i class="bi bi-calendar-date"></i>
                                    <span><?php echo esc_html(date('m/d/Y', strtotime($event_date))); ?></span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if ($event_start && $event_end): ?>
                            <div class="col-md-4">
                                <div class="meta-item">
                                    <i class="bi bi-clock"></i>
                                    <span><?php echo esc_html(date('h:i A', strtotime($event_start)) . ' - ' . date('h:i A', strtotime($event_end))); ?></span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if ($event_location): ?>
                            <div class="col-md-4">
                                <div class="meta-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span><?php echo esc_html($event_location); ?></span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="event-content" data-aos="fade-up" data-aos-delay="200">
<div class="event-content">
    <?php
    echo apply_filters(
        'the_content',
        get_post_field( 'post_content', get_the_ID() )
    );
    ?>
</div>

                    </div>


                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="event-sidebar">

                        <!-- Event Organizer -->
                        <?php if ($organizer_id): ?>
                        <div class="sidebar-widget organizer-info" data-aos="fade-left" data-aos-delay="300">
                            <h3>Event Organizer</h3>
                            <div class="organizer-details">
                                <?php if (has_post_thumbnail($organizer_id)): ?>
                                <div class="organizer-image">
                                    <img src="<?php echo get_the_post_thumbnail_url($organizer_id, 'medium'); ?>" class="img-fluid rounded" alt="<?php echo get_the_title($organizer_id); ?>">
                                </div>
                                <?php endif; ?>
                                <div class="organizer-content">
                                    <h4><?php echo get_the_title($organizer_id); ?></h4>
                                    <p><?php echo get_post_meta($organizer_id, 'position', true); ?></p>
                                    <p>Contact:</p>
                                    <div class="organizer-contact">
                                        <p><i class="bi bi-envelope"></i> <?php echo get_post_meta($organizer_id, 'staff_email', true); ?></p>
                                        <p><i class="bi bi-telephone"></i> <?php echo get_post_meta($organizer_id, 'staff_mobile', true); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Related Events -->
                        <div class="sidebar-widget related-events" data-aos="fade-left" data-aos-delay="400">
                            <h3>Related Events</h3>
                            <?php
                            $related = new WP_Query([
                                'post_type'      => 'event',
                                'posts_per_page' => 3,
                                'post__not_in'   => [$event_id],
                                'orderby'        => 'rand',
                            ]);
                            if ($related->have_posts()):
                                while ($related->have_posts()): $related->the_post();
                                    $r_date = get_post_meta(get_the_ID(), '_event_date', true);
                            ?>
                            <div class="related-event-item">
                                <div class="related-event-date">
                                    <span class="day"><?php echo date('d', strtotime($r_date)); ?></span>
                                    <span class="month"><?php echo strtoupper(date('M', strtotime($r_date))); ?></span>
                                </div>
                                <div class="related-event-info">
                                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <p><i class="bi bi-geo-alt"></i> <?php echo esc_html(get_post_meta(get_the_ID(), '_event_location', true)); ?></p>
                                </div>
                            </div>
                            <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
