<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  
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

  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- ✅ Favicon and App Icons -->
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_template_directory_uri(); ?>/assets/img/logo/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo get_template_directory_uri(); ?>/assets/img/logo/favicon.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo get_template_directory_uri(); ?>/assets/img/logo/favicon16.png">
  <link rel="manifest" href="<?php echo get_template_directory_uri(); ?>/assets/img/logo/site.webmanifest">
  <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/img/logo/favicon.ico" type="image/x-icon">
  <link rel="icon" type="image/png" sizes="192x192" href="<?php echo get_template_directory_uri(); ?>/assets/img/logo/android-chrome-192x192.png">
  <link rel="icon" type="image/png" sizes="512x512" href="<?php echo get_template_directory_uri(); ?>/assets/img/logo/android-chrome-512x512.png">

  <!-- ✅ Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <!-- ✅ Vendor CSS -->
  <link href="<?php echo get_template_directory_uri(); ?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo get_template_directory_uri(); ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo get_template_directory_uri(); ?>/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?php echo get_template_directory_uri(); ?>/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="<?php echo get_template_directory_uri(); ?>/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- ✅ Theme CSS -->
  <link href="<?php echo get_template_directory_uri(); ?>/assets/css/main.css" rel="stylesheet">
  <link href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css" rel="stylesheet">

  <?php wp_head(); ?>
</head>


<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top" style="background-color:#08915e;">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
      <a href="<?php echo site_url(); ?>" class="logo d-flex align-items-center">
        <?php 
        $logoget = get_header_image(); 
        ?>
          <img src="<?php echo $logoget  ?>" alt="Beacon Grammar school Icon" class="me-2" style="height:60px;">
          <h1 class="sitename mb-0">Beacon Grammar school</h1>
      </a>
    <div id="navmenu" class="navmenu">
    <?php
    wp_nav_menu(array(
        'theme_location' => 'main-menu',
         'menu_class'     => 'header-menu',
        
    ));
    ?>
</div>

      </div>
    </div>
  </header>