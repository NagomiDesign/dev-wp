<?php
/**
 * Comments template
 */
if ( post_password_required() ) { return; }
if ( have_comments() ) :
  echo '<h2 class="c-heading">';
  printf( _nx( 'One comment', '%1$s comments', get_comments_number(), 'comments title', 'flocssstarter' ), number_format_i18n( get_comments_number() ) );
  echo '</h2>';
  echo '<ol class="c-comment-list">';
  wp_list_comments();
  echo '</ol>';
endif;
comment_form();
