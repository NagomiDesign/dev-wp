<?php
/**
 * Blog posts index
 */
get_header(); ?>

<div class="l-container">
  <h2 class="c-heading">Latest Posts</h2>
  <?php get_template_part( 'template-parts/loop/loop', 'index' ); ?>
</div>

<?php get_footer();
