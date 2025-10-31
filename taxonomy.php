<?php
/**
 * Taxonomy (generic fallback e.g., taxonomy-topic.php can be added)
 */
get_header(); ?>

<div class="l-container">
  <h1 class="c-heading"><?php single_term_title(); ?></h1>
  <?php get_template_part( 'template-parts/loop/loop', 'archive' ); ?>
</div>

<?php get_footer();
