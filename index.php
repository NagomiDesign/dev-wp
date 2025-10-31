<?php
/**
 * Index (fallback)
 * @package flocssstarter
 */
get_header(); ?>

<div class="l-container">
  <?php get_template_part( 'template-parts/loop/loop', 'index' ); ?>
  <?php get_sidebar(); ?>
</div>

<?php get_footer();
