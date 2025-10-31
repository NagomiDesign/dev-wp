<?php
/**
 * Search results
 */
get_header(); ?>

<div class="l-container">
  <h1 class="c-heading"><?php printf( esc_html__( 'Search: %s', 'flocssstarter' ), get_search_query() ); ?></h1>
  <?php get_template_part( 'template-parts/loop/loop', 'archive' ); ?>
</div>

<?php get_footer();
