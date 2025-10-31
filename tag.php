<?php
/**
 * Tag archive
 */
get_header(); ?>

<div class="l-container">
  <h1 class="c-heading"><?php single_tag_title(); ?></h1>
  <?php get_template_part( 'template-parts/loop/loop', 'archive' ); ?>
</div>

<?php get_footer();
