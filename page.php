<?php
/**
 * Page
 */
get_header(); ?>

<div class="l-container">
  <?php
  if ( have_posts() ) :
    while ( have_posts() ) : the_post();
      get_template_part( 'template-parts/content/content', 'page' );
      comments_template();
    endwhile;
  endif;
  ?>
  <?php get_sidebar(); ?>
</div>

<?php get_footer();
