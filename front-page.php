<?php
/**
 * Front Page
 */
get_header(); ?>

<section class="p-hero">
  <div class="p-hero__inner">
    <h2 class="p-hero__title"><?php bloginfo('description'); ?></h2>
  </div>
</section>

<section class="p-latest">
  <h3 class="c-heading">News</h3>
  <?php
  $latest = new WP_Query([ 'post_type' => 'post', 'posts_per_page' => 3 ]);
  if ( $latest->have_posts() ) :
    echo '<ul class="c-post-list">';
    while ( $latest->have_posts() ) : $latest->the_post();
      get_template_part( 'template-parts/content/content', get_post_type() );
    endwhile;
    echo '</ul>';
    wp_reset_postdata();
  endif; ?>
</section>

<?php get_footer();
