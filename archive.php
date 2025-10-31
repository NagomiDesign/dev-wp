<?php
/**
 * Archive
 */
get_header(); ?>

<div class="l-container">
  <h1 class="c-heading"><?php the_archive_title(); ?></h1>
  <?php the_archive_description( '<div class="c-archive-desc">', '</div>' ); ?>
  <?php get_template_part( 'template-parts/loop/loop', 'archive' ); ?>
</div>

<?php get_footer();
