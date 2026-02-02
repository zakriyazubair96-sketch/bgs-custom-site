<?php
get_header();
?>

<div class="main">
    <div class="container py-5">
        <div class="row">
            <main class="col-lg-4">
                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <?php
                    $imagepath = wp_get_attachment_image_src( get_post_thumbnail_id( get_the_ID() ), 'large' );
                    ?>
                    <article class="single-gallery-post mb-4">
                        <?php if ( $imagepath ) : ?>
                            <div class="gallery-image">
                                <img src="<?php echo esc_url( $imagepath[0] ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>"class="img-fluid">
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endwhile; endif; ?>
            </main>
            <aside class="col-lg-8">
                <div class="staff-sidebar"> 
                    <h2 class="mb-4"><?php the_title(); ?></h2>
                    <div class="filter-row">
                        <!-- Departments -->
                        <div class="filter-column">
                            <div class="mb-4">
                                <h5>Departments</h5>
                                <ul class="list-group">
                                    <?php
                                    $departments = wp_get_post_terms(get_the_ID(), 'department');
                                    if ($departments && !is_wp_error($departments)) :
                                        foreach ($departments as $dept) :
                                            echo '<li class="list-group-item filter-border"><a href="' . esc_url(add_query_arg('department[]', $dept->slug, get_post_type_archive_link('staff'))) . '">' . esc_html($dept->name) . '</a></li>';
                                        endforeach;
                                    else :
                                        echo '<li class="list-group-item filter-border">No Department</li>';
                                    endif;
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <!-- Grades -->
                        <div class="filter-column">
                            <div class="mb-4">
                                <h5>Grades</h5>
                                <ul class="list-group">
                                    <?php
                                    $grades = wp_get_post_terms(get_the_ID(), 'staff_grade');
                                    if ($grades && !is_wp_error($grades)) :
                                        foreach ($grades as $grade) :
                                            echo '<li class="list-group-item filter-border"><a href="' . esc_url(add_query_arg('staff_grade[]', $grade->slug, get_post_type_archive_link('staff'))) . '">' . esc_html($grade->name) . '</a></li>';
                                        endforeach;
                                    else :
                                        echo '<li class="list-group-item filter-border">No Grade</li>';
                                    endif;
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <div class="filter-column">
                            <div class="mb4">
                                <h5>Contact info</h5>
                                <ul class="list-group">
                                    <li class="list-group-item filter-border" > <strong>Mobile:</strong> <?php echo esc_html(get_post_meta(get_the_ID(),'staff_mobile',true)); ?> </li>
                                    <li class="list-group-item filter-border" > <strong>Email:</strong> <?php echo esc_html(get_post_meta(get_the_ID(),'staff_email',true)); ?> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
            <div class="mb4">                        
                <div class="staff-content"><?php the_content(); ?></div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
