<?php
/**
 * Search form
 */
?>
<form role="search" method="get" class="c-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
  <label class="c-search-form__label">
    <span class="screen-reader-text"><?php _e( 'Search for:', 'flocssstarter' ); ?></span>
    <input type="search" class="c-search-form__field" placeholder="<?php esc_attr_e( 'Search …', 'flocssstarter' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
  </label>
  <button type="submit" class="c-btn"><?php echo esc_html_x( 'Search', 'submit button', 'flocssstarter' ); ?></button>
</form>
