<?php 
get_header(); 
?> 

<main class="main">

  <!-- 🟦 404 Content Section -->
  <section class="error-404-section py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-3" style="font-size: 2rem;">We can’t seem to find the page you’re looking for.</h2>
      <p class="text-muted mb-4">It might have been removed, renamed, or maybe it never existed.</p>

      <!-- 🔍 Search Form -->
      <div class="search-box mx-auto mb-4" style="max-width: 400px;">
        <?php get_search_form(); ?>
      </div>

      <!-- 🏠 Back to Home Button -->
      <a href="<?php echo site_url(); ?>" class="btn btn-success px-4 py-2">
        <i class="bi bi-house-door me-1"></i> Back to Home
      </a>
    </div>
  </section>

</main>

<?php get_footer(); ?> 
