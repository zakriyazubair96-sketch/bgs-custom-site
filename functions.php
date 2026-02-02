<?php
// ------------------ Theme Setup ------------------ //
function bgs_setup_theme() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-header');
}
add_action('after_setup_theme','bgs_setup_theme');
// ------------------ Theme Setup ------------------ //

// ------------------ Disable admin ------------------ //
add_filter('show_admin_bar', '__return_false');
// ------------------ Disable admin ------------------ //

// ------------------ Menus ------------------ //
function bgs_register_menus() {
        register_nav_menus(array(
            'main-menu'   => 'Main Menu',
            'footer-menu' => 'Footer Menu'
        ));
    }
    add_action('init', 'bgs_register_menus');
// ------------------ Menus ------------------ //

// ------------------ Sidebar ------------------ //
function bgs_register_sidebar() {
    register_sidebar(array(
        'name' => 'Sidebar Posts',
        'id'   => 'sidebar',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>'
    ));
}
add_action('widgets_init', 'bgs_register_sidebar');
// ------------------ Sidebar ------------------ //

// ------------------ Pagination  ------------------ //
function my_custom_pagination($query = null) {
    if (!$query) {
        global $wp_query;
        $query = $wp_query;
    }
    $current_page = max(1, get_query_var('paged'));
    $total_pages = $query->max_num_pages;
    if ($total_pages <= 1) return;
    $pages = paginate_links(array(
        'current'   => $current_page,
        'total'     => $total_pages,
        'type'      => 'array',
        'prev_text' => '&laquo; Prev',
        'next_text' => 'Next &raquo;',
    ));
    if (is_array($pages)) {
        echo '<div class="simple-pagination"><ul class="pagination-list">';
        foreach ($pages as $page) {
            echo '<li class="pagination-item">' . $page . '</li>';
        }
        echo '</ul></div>';
    }
}
// ------------------ Pagination  ------------------ //
// ------------------ page_custom_meta_box  ------------------ //
add_action('add_meta_boxes', 'add_page_custom_meta_box');
function add_page_custom_meta_box() {
    add_meta_box(
        'page_custom_meta_box',      
        'Page Banner & Info',        
        'render_page_meta_box',      
        'page',                      
        'normal',                    
        'high'                      
    );
}
function render_page_meta_box($post) {

    // Nonce for security
    wp_nonce_field('save_page_custom_meta', 'page_custom_meta_nonce');

    // Get current values
    $banner_url       = get_post_meta($post->ID, 'banner_image_url', true);
    $main_title       = get_post_meta($post->ID, 'main_title', true);
    $main_description = get_post_meta($post->ID, 'main_description', true);
    ?>

    <!-- Banner Image Upload -->
    <p>
        <strong>Banner Image</strong><br>
        <?php if ($banner_url): ?>
            <img src="<?php echo esc_url($banner_url); ?>" style="max-width:200px;"><br>
        <?php endif; ?>
        <input type="file" name="banner_image_file" accept="image/*">
    </p>

    <!-- Main Title -->
    <p>
        <label for="main_title"><strong>Main Title</strong></label><br>
        <input type="text" name="main_title" id="main_title" value="<?php echo esc_attr($main_title); ?>" style="width:100%;">
    </p>

    <!-- Main Description -->
    <p>
        <label for="main_description"><strong>Main Description</strong></label><br>
        <textarea name="main_description" id="main_description" rows="5" style="width:100%;"><?php echo esc_textarea($main_description); ?></textarea>
    </p>

    <?php
}
add_action('save_post', 'save_page_custom_meta');
function save_page_custom_meta($post_id) {
    if (!isset($_POST['page_custom_meta_nonce']) || !wp_verify_nonce($_POST['page_custom_meta_nonce'], 'save_page_custom_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (!empty($_FILES['banner_image_file']['name'])) {
        $uploaded = wp_upload_bits(
            $_FILES['banner_image_file']['name'],
            null,
            file_get_contents($_FILES['banner_image_file']['tmp_name'])
        );
        if (!$uploaded['error']) {
            update_post_meta($post_id, 'banner_image_url', esc_url_raw($uploaded['url']));
        }
    }
    if (isset($_POST['main_title'])) {
        update_post_meta($post_id, 'main_title', sanitize_text_field($_POST['main_title']));
    }
    if (isset($_POST['main_description'])) {
        update_post_meta($post_id, 'main_description', sanitize_textarea_field($_POST['main_description']));
    }
}

// ------------------ Custom Post Type: Gallery ------------------ //
if( !function_exists('register_gallery') ) {
    function register_gallery() {
        $gallery = array(
            'name'                  => 'Gallery',
            'singular_name'         => 'Gallery Item',      
            'add_new'               => 'Add New Image',
            'add_new_item'          => 'Add Gallery Image',
            'edit_item'             => 'Edit Gallery Image',
            'view_item'             => 'View Gallery Image',
            'all_items'             => 'All Gallery Images',
            'search_items'          => 'Search Gallery',
            'not_found'             => 'No gallery images found',
            'not_found_in_trash'    => 'No images found in Trash',
            'featured_image'        => 'Gallery Featured Image',
            'set_featured_image'    => 'Set Gallery Featured Image',
            'remove_featured_image' => 'Remove Featured Image',
            'use_featured_image'    => 'Use as Featured Image',
        );

        $settings = array(
            'labels'             => $gallery,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,       
            'capability_type'    => 'post',
            'has_archive' => true,
            'rewrite' => array('slug' => 'gallery'),
            'hierarchical'       => false,
            'menu_position'      => null,
            'menu_icon'          => 'dashicons-format-gallery',
            'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt'),
        );

        register_post_type( 'gallery', $settings );
    }

    register_gallery();
}
// ------------------ Custom Post Type: Gallery ------------------ //

// ------------------ Gallery Categories Taxonomy ------------------ //
if ( ! function_exists( 'register_album_taxonomy' ) ) {
    function register_album_taxonomy() {

        $labels = array(
            'name'              => 'Gallery Albums',
            'singular_name'     => 'Gallery Album',
            'search_items'      => 'Search Albums',
            'all_items'         => 'All Albums',
            'parent_item'       => 'Parent Album',
            'parent_item_colon' => 'Parent Album:',
            'edit_item'         => 'Edit Album',
            'update_item'       => 'Update Album',
            'add_new_item'      => 'Add New Album',
            'new_item_name'     => 'New Album Name',
            'menu_name'         => 'Gallery Albums',
        );

        $args = array(
            'hierarchical'      => true, // like categories
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'gallery-album' ),
            'show_in_rest'      => true,
        );

        register_taxonomy( 'gallery_album', array( 'gallery' ), $args );
    }
    register_album_taxonomy();
}
// ------------------ Gallery Categories Taxonomy ------------------ //

// ------------------ Custom Post Type: Staff ------------------ //
if( !function_exists('register_staff') ) {
    function register_staff() {
        $staff_labels = array(
            'name'                  => 'Staff',
            'singular_name'         => 'Staff Member',      
            'add_new'               => 'Add New Staff',
            'add_new_item'          => 'Add Staff Member',
            'edit_item'             => 'Edit Staff Member',
            'view_item'             => 'View Staff Member',
            'all_items'             => 'All Staff Members',
            'search_items'          => 'Search Staff',
            'not_found'             => 'No staff members found',
            'not_found_in_trash'    => 'No staff found in Trash',
            'featured_image'        => 'Staff Profile Image',
            'set_featured_image'    => 'Set Profile Image',
            'remove_featured_image' => 'Remove Profile Image',
            'use_featured_image'    => 'Use as Profile Image',
        );

        $staff_settings = array(
            'labels'             => $staff_labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,       
            'capability_type'    => 'post',
            'has_archive'        => true,
            'rewrite'            => array('slug' => 'staff'),
            'hierarchical'       => false,
            'menu_position'      => null,
            'menu_icon'          => 'dashicons-businessperson',
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt'),
        );

        register_post_type( 'staff', $staff_settings );
    }
    register_staff();
}
// ------------------ Custom Post Type: Staff ------------------ //

// ------------------ Staff Departments Taxonomy ------------------ //
if ( ! function_exists( 'staff_department_taxonomy' ) ) {
    function staff_department_taxonomy() {
        $labels = array(
            'name'              => 'Departments',
            'singular_name'     => 'Department',
            'search_items'      => 'Search Departments',
            'all_items'         => 'All Departments',
            'parent_item'       => 'Parent Department',
            'parent_item_colon' => 'Parent Department:',
            'edit_item'         => 'Edit Department',
            'update_item'       => 'Update Department',
            'add_new_item'      => 'Add New Department',
            'new_item_name'     => 'New Department Name',
            'menu_name'         => 'Departments',
        );

        $settings = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'department'),
            'show_in_rest'      => true, 
        );
        register_taxonomy( 'department', array( 'staff' ), $settings );
    }
    staff_department_taxonomy();
}
// ------------------ Staff Departments Taxonomy ------------------ //

// ------------------ Staff Grades Taxonomy ------------------ //
if ( ! function_exists( 'staff_grade_taxonomy' ) ) {
    function staff_grade_taxonomy() {
        $labels = array(
            'name'              => 'Grades',
            'singular_name'     => 'Grade',
            'search_items'      => 'Search Grades',
            'all_items'         => 'All Grades',
            'parent_item'       => 'Parent Grade',
            'parent_item_colon' => 'Parent Grade:',
            'edit_item'         => 'Edit Grade',
            'update_item'       => 'Update Grade',
            'add_new_item'      => 'Add New Grade',
            'new_item_name'     => 'New Grade Name',
            'menu_name'         => 'Grades',
        );
        $settings = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'staff-grade'),
            'show_in_rest'      => true, 
            'sort'              => true,
            'args'              => array('orderby' => 'term_order'),
        );
        register_taxonomy( 'staff_grade', array( 'staff' ), $settings );
    }
    staff_grade_taxonomy();
}
// ------------------ Staff Grades Taxonomy ------------------ //

// ------------------ Staff Custom Meta Box ------------------ //
add_action('add_meta_boxes', 'staff_meta_box');
function staff_meta_box(){
    global $post;
        if( $post->post_type == 'staff' ) {    
            add_meta_box(
                'staff_meta_id',
                'staff contact info',
                'staff_frontend',
                'staff',
                'normal',
                'default'
            );
        }
}
function staff_frontend($post) {
    $mobile  = get_post_meta($post->ID, 'staff_mobile', true);
    $email   = get_post_meta($post->ID, 'staff_email', true);
    ?>
    <p>
        <label><strong>Mobile Number</strong></label><br>
        <input type="text" name="staff_mobile" value="<?php echo esc_attr($mobile); ?>" style="width:100%;">
    </p>
    <p>
        <label><strong>Email Address</strong></label><br>
        <input type="email" name="staff_email" value="<?php echo esc_attr($email); ?>" style="width:100%;">
    </p>
    <?php
}
add_action('save_post', 'save_staff');
function save_staff($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (get_post_type($post_id) !== 'staff') {
        return;
    }
    if (isset($_POST['staff_mobile'])) {
        update_post_meta(
            $post_id,
            'staff_mobile',
            sanitize_text_field($_POST['staff_mobile'])
        );
    }
    if (isset($_POST['staff_email'])) {
        update_post_meta(
            $post_id,
            'staff_email',
            sanitize_email($_POST['staff_email'])
        );
    }
}
// ------------------ Staff Custom Meta Box ------------------ //
// ------------------ PROGRAMS CUSTOM POST TYPE ------------------ //
if ( ! function_exists( 'register_programs' ) ) {
function register_programs() {
    $labels = array(
        'name'               => 'Programs',
        'singular_name'      => 'Program',
        'add_new'            => 'Add New Program',
        'add_new_item'       => 'Add New Program',
        'edit_item'          => 'Edit Program',
        'view_item'          => 'View Program',
        'all_items'          => 'All Programs',
        'search_items'       => 'Search Programs',
        'not_found'          => 'No Programs Found',
        'not_found_in_trash'    => 'No Program found in Trash',
        'featured_image'        => 'Program Profile Image',
        'set_featured_image'    => 'Set Profile Image',
        'remove_featured_image' => 'Remove Profile Image',
        'use_featured_image'    => 'Use as Profile Image',
    );
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,       
        'capability_type'    => 'post',
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'programs' ),
        'hierarchical'       => false,
        'menu_position'      => null,
        'show_in_rest'       => false,
    );

    register_post_type( 'programs', $args );
}
register_programs();
}
function attach_grade_to_programs() {
    register_taxonomy_for_object_type( 'staff_grade', 'programs' );
}
add_action( 'init', 'attach_grade_to_programs' );
// ------------------ PROGRAM META BOXES ------------------ //
function program_meta_boxe() {
    add_meta_box(
        'program_details',
        'Program Details',
        'program_frontend',
        'programs',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'program_meta_boxe' );


function program_frontend( $post ) {

    $badge     = get_post_meta( $post->ID, '_program_badge', true );
    $age_min   = get_post_meta( $post->ID, '_program_age_min', true );
    $age_max   = get_post_meta( $post->ID, '_program_age_max', true );
    $years     = get_post_meta( $post->ID, '_program_years', true );
    $features  = get_post_meta( $post->ID, '_program_features', true );

    wp_nonce_field( 'program_meta_nonce', 'program_meta_nonce_field' );
    ?>

    <p>
        <label><strong>Badge Title</strong></label><br>
        <input type="text" name="program_badge" value="<?php echo esc_attr( $badge ); ?>" style="width:100%;">
    </p>

    <p>
        <label><strong>Age Range</strong></label><br>
        <input type="number" name="program_age_min" value="<?php echo esc_attr( $age_min ); ?>" placeholder="Min Age" style="width:48%;">
        <input type="number" name="program_age_max" value="<?php echo esc_attr( $age_max ); ?>" placeholder="Max Age" style="width:48%; float:right;">
    </p>

    <p>
        <label><strong>Program Duration (Years)</strong></label><br>
        <input type="text" name="program_years" value="<?php echo esc_attr($years); ?>" style="width:100%;">
        <small>Example: Year-round / 2 Years / 3 Years</small>
    </p>

    <p>
        <label><strong>Highlights</strong></label><br>
        <textarea name="program_features" rows="5" style="width:100%;"><?php echo esc_textarea( $features ); ?></textarea>
        <small>One highlight per line</small>
    </p>

    <?php
}

/* ======================================================
   SAVE PROGRAM META DATA
====================================================== */
function save_program_meta( $post_id ) {

    if ( ! isset( $_POST['program_meta_nonce_field'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['program_meta_nonce_field'], 'program_meta_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    if ( isset( $_POST['program_badge'] ) ) {
        update_post_meta( $post_id, '_program_badge', sanitize_text_field( $_POST['program_badge'] ) );
    }

    if ( isset( $_POST['program_age_min'] ) ) {
        update_post_meta( $post_id, '_program_age_min', intval( $_POST['program_age_min'] ) );
    }

    if ( isset( $_POST['program_age_max'] ) ) {
        update_post_meta( $post_id, '_program_age_max', intval( $_POST['program_age_max'] ) );
    }
    if ( isset( $_POST['program_years'] ) ) {
        update_post_meta( $post_id, '_program_years', sanitize_text_field( $_POST['program_years'] ) );
    }


    if ( isset( $_POST['program_features'] ) ) {
        update_post_meta( $post_id, '_program_features', sanitize_textarea_field( $_POST['program_features'] ) );
    }
}
add_action( 'save_post_programs', 'save_program_meta' );


// ------------------ About Us Meta Box ------------------ //
add_action('add_meta_boxes', 'about_meta_box');
function about_meta_box() {
    global $post;
    if( $post->ID == 256 ) {
        add_meta_box(
            'about_meta_id',      
            'About Timeline',       
            'about_frontend',       
            'page',                 
            'normal',              
            'default'               
        );
    }
}
function about_frontend($post) {
    wp_nonce_field('about_meta_box_nonce', 'about_meta_box_nonce_field');
    $about_main_title = get_post_meta($post->ID,'about_main_title', true);
    $history_heading  = get_post_meta($post->ID,'history_heading', true);
    $history_paragraf = get_post_meta($post->ID,'history_paragraf', true);
    $history_content  = get_post_meta($post->ID,'history_content', true);

    $mission_heading  = get_post_meta($post->ID,'mission_heading', true);
    $mission_text     = get_post_meta($post->ID,'mission_text', true);
    $vision_heading   = get_post_meta($post->ID,'vision_heading', true);
    $vision_text      = get_post_meta($post->ID,'vision_text', true);

    $core_heading     = get_post_meta($post->ID,'core_heading', true);

    $core_title_1 = get_post_meta($post->ID,'core_title_1', true);
    $core_text_1  = get_post_meta($post->ID,'core_text_1', true);
    $core_icon_1  = get_post_meta($post->ID,'core_icon_1', true);

    $core_title_2 = get_post_meta($post->ID,'core_title_2', true);
    $core_text_2  = get_post_meta($post->ID,'core_text_2', true);
    $core_icon_2  = get_post_meta($post->ID,'core_icon_2', true);

    $core_title_3 = get_post_meta($post->ID,'core_title_3', true);
    $core_text_3  = get_post_meta($post->ID,'core_text_3', true);
    $core_icon_3  = get_post_meta($post->ID,'core_icon_3', true);

    $core_title_4 = get_post_meta($post->ID,'core_title_4', true);
    $core_text_4  = get_post_meta($post->ID,'core_text_4', true);
    $core_icon_4  = get_post_meta($post->ID,'core_icon_4', true);

    $leader_small_heading = get_post_meta($post->ID,'leader_small_heading', true);
    $leader_main_heading  = get_post_meta($post->ID,'leader_main_heading', true);
    $leader_description   = get_post_meta($post->ID,'leader_description', true);
    $leader_image_2       = get_post_meta($post->ID,'leader_image_2', true);

    $stat_1_number = get_post_meta($post->ID,'stat_1_number', true);
    $stat_1_label  = get_post_meta($post->ID,'stat_1_label', true);
    $stat_2_number = get_post_meta($post->ID,'stat_2_number', true);
    $stat_2_label  = get_post_meta($post->ID,'stat_2_label', true);
    $stat_3_number = get_post_meta($post->ID,'stat_3_number', true);
    $stat_3_label  = get_post_meta($post->ID,'stat_3_label', true);
    ?>
    <p><strong>About Main Title</strong><br>
        <input type="text" name="about_main_title" value="<?php echo esc_attr($about_main_title); ?>" style="width:100%;">
    </p>

    <p><strong>History Heading</strong><br>
        <input type="text" name="history_heading" value="<?php echo esc_attr($history_heading); ?>" style="width:100%;">
    </p>

    <p><strong>History Paragraph</strong><br>
        <input type="text" name="history_paragraf" value="<?php echo esc_attr($history_paragraf); ?>" style="width:100%;">
    </p>

    <p><strong>History Content</strong></p>
    <?php wp_editor($history_content,'history_content',['textarea_name'=>'history_content']); ?>

    <p><strong>About Image</strong><br>
        <?php if ($img = get_post_meta($post->ID,'about_image_url',true)): ?>
            <img src="<?php echo esc_url($img); ?>" style="max-width:200px;"><br>
        <?php endif; ?>
        <input type="file" name="about_image_file">
    </p>
    <hr>
    <div style="display:flex;gap:20px">
        <div style="flex:1">
            <strong>Mission Heading</strong>
            <input type="text" name="mission_heading" value="<?php echo esc_attr($mission_heading); ?>" style="width:100%;">
            <textarea name="mission_text" style="width:100%;"><?php echo esc_textarea($mission_text); ?></textarea>
        </div>
        <div style="flex:1">
            <strong>Vision Heading</strong>
            <input type="text" name="vision_heading" value="<?php echo esc_attr($vision_heading); ?>" style="width:100%;">
            <textarea name="vision_text" style="width:100%;"><?php echo esc_textarea($vision_text); ?></textarea>
        </div>
    </div>
    <hr>
    <!-- CORE VALUES -->
    <h3>Core Values</h3>
    <input type="text" name="core_heading" value="<?php echo esc_attr($core_heading); ?>" style="width:100%;">

    <p><strong>Icon 1</strong></p>
    <input type="text" name="core_icon_1" 
       placeholder="fa-solid fa-star OR bi bi-star" 
       value="<?php echo esc_attr(get_post_meta($post->ID, 'core_icon_1', true)); ?>" style="width:100%;">
    <p><strong>Title 1</strong></p>
    <input type="text" name="core_title_1" value="<?php echo esc_attr($core_title_1); ?>" style="width:100%;">
    <p><strong>Description 1</strong></p>
    <textarea name="core_text_1" style="width:100%;"><?php echo esc_textarea($core_text_1); ?></textarea>
    <hr>
    <p><strong>Icon 2</strong></p>
    <input type="text" name="core_icon_2" 
       placeholder="fa-solid fa-star OR bi bi-star" 
       value="<?php echo esc_attr(get_post_meta($post->ID, 'core_icon_2', true)); ?>" style="width:100%;">
    <p><strong>Title 2</strong></p>
    <input type="text" name="core_title_2" value="<?php echo esc_attr($core_title_2); ?>" style="width:100%;">
    <p><strong>Description 2</strong></p>
    <textarea name="core_text_2" style="width:100%;"><?php echo esc_textarea($core_text_2); ?></textarea>
    <hr>
    <p><strong>Icon 3</strong></p>
    <input type="text" name="core_icon_3" 
       placeholder="fa-solid fa-star OR bi bi-star" 
       value="<?php echo esc_attr(get_post_meta($post->ID, 'core_icon_3', true)); ?>" style="width:100%;">
    <p><strong>Title 3</strong></p>
    <input type="text" name="core_title_3" value="<?php echo esc_attr($core_title_3); ?>" style="width:100%;">
    <p><strong>Description 3</strong></p>
    <textarea name="core_text_3" style="width:100%;"><?php echo esc_textarea($core_text_3); ?></textarea>
    <hr>
    <p><strong>Icon 4</strong></p>
    <input type="text" name="core_icon_4" 
       placeholder="fa-solid fa-star OR bi bi-star" 
       value="<?php echo esc_attr(get_post_meta($post->ID, 'core_icon_4', true)); ?>" style="width:100%;">
    <p><strong>Title 4</strong></p>
    <input type="text" name="core_title_4" value="<?php echo esc_attr($core_title_4); ?>" style="width:100%;">
    <p><strong>Description 4</strong></p>
    <textarea name="core_text_4" style="width:100%;"><?php echo esc_textarea($core_text_4); ?></textarea>
    <hr>
    <h3>Leadership Section</h3>
    <input type="text" name="leader_small_heading" placeholder="Small Heading" value="<?php echo esc_attr($leader_small_heading); ?>" style="width:100%;">
    <input type="text" name="leader_main_heading" placeholder="Main Heading" value="<?php echo esc_attr($leader_main_heading); ?>" style="width:100%;">
    <textarea name="leader_description" style="width:100%;"><?php echo esc_textarea($leader_description); ?></textarea>
    <p><strong>Leadership Image 2</strong><br>
        <?php if ($leader_image_2): ?>
            <img src="<?php echo esc_url($leader_image_2); ?>" style="max-width:200px;"><br>
        <?php endif; ?>
        <input type="file" name="leader_image_2">
    </p>

    <?php
}
add_action('save_post', 'save_about_fields');
function save_about_fields($post_id) {

    if (!isset($_POST['about_meta_box_nonce_field']) || 
        !wp_verify_nonce($_POST['about_meta_box_nonce_field'], 'about_meta_box_nonce')) return;

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (!empty($_FILES['about_image_file']['name'])) {
        $upload = wp_handle_upload($_FILES['about_image_file'], ['test_form' => false]);
        if (isset($upload['url'])) update_post_meta($post_id, 'about_image_url', esc_url_raw($upload['url']));
    }

    if (!empty($_FILES['leader_image_2']['name'])) {
        $upload = wp_handle_upload($_FILES['leader_image_2'], ['test_form' => false]);
        if (isset($upload['url'])) update_post_meta($post_id, 'leader_image_2', esc_url_raw($upload['url']));
    }

    if (isset($_POST['about_main_title'])) update_post_meta($post_id, 'about_main_title', sanitize_text_field($_POST['about_main_title']));
    if (isset($_POST['history_heading'])) update_post_meta($post_id, 'history_heading', sanitize_text_field($_POST['history_heading']));
    if (isset($_POST['history_paragraf'])) update_post_meta($post_id, 'history_paragraf', sanitize_text_field($_POST['history_paragraf']));
    if (isset($_POST['mission_heading'])) update_post_meta($post_id, 'mission_heading', sanitize_text_field($_POST['mission_heading']));
    if (isset($_POST['vision_heading'])) update_post_meta($post_id, 'vision_heading', sanitize_text_field($_POST['vision_heading']));
    if (isset($_POST['core_heading'])) update_post_meta($post_id, 'core_heading', sanitize_text_field($_POST['core_heading']));
    if (isset($_POST['leader_small_heading'])) update_post_meta($post_id, 'leader_small_heading', sanitize_text_field($_POST['leader_small_heading']));
    if (isset($_POST['leader_main_heading'])) update_post_meta($post_id, 'leader_main_heading', sanitize_text_field($_POST['leader_main_heading']));
    if (isset($_POST['stat_1_number'])) update_post_meta($post_id, 'stat_1_number', sanitize_text_field($_POST['stat_1_number']));
    if (isset($_POST['stat_1_label'])) update_post_meta($post_id, 'stat_1_label', sanitize_text_field($_POST['stat_1_label']));
    if (isset($_POST['stat_2_number'])) update_post_meta($post_id, 'stat_2_number', sanitize_text_field($_POST['stat_2_number']));
    if (isset($_POST['stat_2_label'])) update_post_meta($post_id, 'stat_2_label', sanitize_text_field($_POST['stat_2_label']));
    if (isset($_POST['stat_3_number'])) update_post_meta($post_id, 'stat_3_number', sanitize_text_field($_POST['stat_3_number']));
    if (isset($_POST['stat_3_label'])) update_post_meta($post_id, 'stat_3_label', sanitize_text_field($_POST['stat_3_label']));

    if (isset($_POST['history_content'])) update_post_meta($post_id, 'history_content', wp_kses_post($_POST['history_content']));
    if (isset($_POST['mission_text'])) update_post_meta($post_id, 'mission_text', sanitize_textarea_field($_POST['mission_text']));
    if (isset($_POST['vision_text'])) update_post_meta($post_id, 'vision_text', sanitize_textarea_field($_POST['vision_text']));
    if (isset($_POST['leader_description'])) update_post_meta($post_id, 'leader_description', sanitize_textarea_field($_POST['leader_description']));

    if (isset($_POST['core_icon_1'])) update_post_meta($post_id, 'core_icon_1', sanitize_text_field($_POST['core_icon_1']));
    if (isset($_POST['core_title_1'])) update_post_meta($post_id, 'core_title_1', sanitize_text_field($_POST['core_title_1']));
    if (isset($_POST['core_text_1'])) update_post_meta($post_id, 'core_text_1', wp_kses_post($_POST['core_text_1']));

    if (isset($_POST['core_icon_2'])) update_post_meta($post_id, 'core_icon_2', sanitize_text_field($_POST['core_icon_2']));
    if (isset($_POST['core_title_2'])) update_post_meta($post_id, 'core_title_2', sanitize_text_field($_POST['core_title_2']));
    if (isset($_POST['core_text_2'])) update_post_meta($post_id, 'core_text_2', wp_kses_post($_POST['core_text_2']));

    if (isset($_POST['core_icon_3'])) update_post_meta($post_id, 'core_icon_3', sanitize_text_field($_POST['core_icon_3']));
    if (isset($_POST['core_title_3'])) update_post_meta($post_id, 'core_title_3', sanitize_text_field($_POST['core_title_3']));
    if (isset($_POST['core_text_3'])) update_post_meta($post_id, 'core_text_3', wp_kses_post($_POST['core_text_3']));

    if (isset($_POST['core_icon_4'])) update_post_meta($post_id, 'core_icon_4', sanitize_text_field($_POST['core_icon_4']));
    if (isset($_POST['core_title_4'])) update_post_meta($post_id, 'core_title_4', sanitize_text_field($_POST['core_title_4']));
    if (isset($_POST['core_text_4'])) update_post_meta($post_id, 'core_text_4', wp_kses_post($_POST['core_text_4']));
}
// ------------------ About Us Meta Box End ------------------ //
// ------------------ Custom Post Type: Event ------------------ //
if( !function_exists('register_event') ) {
    function register_event() {
        $event_labels = array(
            'name'                  => 'Events',
            'singular_name'         => 'Event',
            'add_new'               => 'Add New Event',
            'add_new_item'          => 'Add Event',
            'edit_item'             => 'Edit Event',
            'view_item'             => 'View Event',
            'all_items'             => 'All Events',
            'search_items'          => 'Search Events',
            'not_found'             => 'No events found',
            'not_found_in_trash'    => 'No events found in Trash',
            'featured_image'        => 'Event Image',
            'set_featured_image'    => 'Set Event Image',
            'remove_featured_image' => 'Remove Event Image',
            'use_featured_image'    => 'Use as Event Image',
        );
        $event_settings = array(
            'labels'             => $event_labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'capability_type'    => 'post',
            'has_archive'        => true,
            'rewrite'            => array('slug' => 'events'),
            'hierarchical'       => false,
            'menu_position'      => null,
            'menu_icon'          => 'dashicons-calendar-alt',
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        );
        register_post_type( 'event', $event_settings );
    }

    register_event();
}
// ------------------ Custom Taxonomy: Event ------------------ //
if ( ! function_exists( 'event_category_taxonomy' ) ) {
    function event_category_taxonomy() {
        $labels = array(
            'name'              => 'Event Categories',
            'singular_name'     => 'Event Category',
            'search_items'      => 'Search Event Categories',
            'all_items'         => 'All Event Categories',
            'parent_item'       => 'Parent Event Category',
            'parent_item_colon' => 'Parent Event Category:',
            'edit_item'         => 'Edit Event Category',
            'update_item'       => 'Update Event Category',
            'add_new_item'      => 'Add New Event Category',
            'new_item_name'     => 'New Event Category Name',
            'menu_name'         => 'Event Categories',
        );
        $settings = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'event-category' ),
            'show_in_rest'      => true,
        );
        register_taxonomy( 'event_category', array( 'event' ), $settings );
    }
    event_category_taxonomy();
}
// ------------------ Custom meta felids: Event ------------------ //

// ================= Add Event Meta Boxes =================
add_action('add_meta_boxes', 'event_meta_boxes');
function event_meta_boxes() {
    add_meta_box(
        'event_details',
        'Event Details',
        'frontend_event',
        'event',
        'normal',
        'high'
    );

    add_meta_box(
        'event_featured_sidebar',
        'Featured Event',
        'event_featured_sidebar_callback',
        'event',
        'side',
        'high'
    );
}

// ================= Event Details Metabox =================
function frontend_event($post) {
    wp_nonce_field('save_event','event_meta_nonce');

    $event_date     = get_post_meta($post->ID,'_event_date',true);
    $event_start    = get_post_meta($post->ID,'_event_start_time',true);
    $event_end      = get_post_meta($post->ID,'_event_end_time',true);
    $event_location = get_post_meta($post->ID,'_event_location',true);
    $organizer_id   = get_post_meta($post->ID,'_event_organizer',true);
    ?>

    <!-- Organizer, Date, Time -->
    <div style="display:flex;gap:20px;flex-wrap:wrap;">
        <div style="flex:1;min-width:150px;border:2px solid #000;padding:5px;text-align:center;">
            <label><strong>Event Organizer</strong></label><br>
            <select name="event_organizer" style="width:100%;">
                <option value="">Select Organizer</option>
                <?php
                $staff = get_posts(['post_type'=>'staff','numberposts'=>-1]);
                foreach($staff as $person){
                    $departments = get_the_terms($person->ID,'department');
                    $dept_names = $departments ? wp_list_pluck($departments,'name') : [];
                    $dept_string = $dept_names ? implode(', ',$dept_names) : 'No Department';
                    echo '<option value="'.$person->ID.'" '.selected($organizer_id,$person->ID,false).'>'.
                         esc_html($person->post_title).' — '.esc_html($dept_string).'</option>';
                }
                ?>
            </select>
        </div>

        <div style="flex:1;min-width:120px;border:2px solid #000;padding:5px;text-align:center;">
            <label><strong>Event Date</strong></label><br>
            <input type="date" name="event_date" value="<?php echo esc_attr($event_date); ?>" style="width:100%;">
        </div>

        <div style="flex:1;min-width:180px;border:2px solid #000;padding:5px;text-align:center;">
            <label><strong>Event Time</strong></label><br>
            <input type="time" name="event_start_time" value="<?php echo esc_attr($event_start); ?>" style="width:45%;"> 
            <strong>to</strong> 
            <input type="time" name="event_end_time" value="<?php echo esc_attr($event_end); ?>" style="width:45%;">
        </div>
    </div>

    <p>
        <label><strong>Location</strong></label><br>
        <input type="text" name="event_location" value="<?php echo esc_attr($event_location); ?>" style="width:100%;">
    </p>
    <?php
}



// ================= Save Event Meta =================
add_action('save_post','save_event_meta');
function save_event_meta($post_id){
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!isset($_POST['event_meta_nonce']) || !wp_verify_nonce($_POST['event_meta_nonce'],'save_event')) return;
    if(!current_user_can('edit_post',$post_id)) return;

    update_post_meta($post_id,'_event_date', sanitize_text_field($_POST['event_date'] ?? ''));
    update_post_meta($post_id,'_event_start_time', sanitize_text_field($_POST['event_start_time'] ?? ''));
    update_post_meta($post_id,'_event_end_time', sanitize_text_field($_POST['event_end_time'] ?? ''));
    update_post_meta($post_id,'_event_location', sanitize_text_field($_POST['event_location'] ?? ''));
    update_post_meta($post_id,'_event_organizer', intval($_POST['event_organizer'] ?? 0));
    update_post_meta($post_id,'_event_featured', isset($_POST['event_featured']) ? '1' : '0');
}

// ================= Featured Event Sidebar =================
function event_featured_sidebar_callback($post){
    $is_featured = get_post_meta($post->ID,'_event_featured',true);
    ?>
    <label>
        <input type="checkbox" name="event_featured" value="1" <?php checked($is_featured,'1'); ?>>
        Featured Event
    </label>
    <?php
}