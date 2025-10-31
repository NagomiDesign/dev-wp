<?php
/**
 * Header
 * @package flocssstarter
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="l-header">
  <div class="l-header__inner">
    <h1 class="c-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo('name'); ?></a></h1>
    <nav class="l-global-nav" aria-label="<?php esc_attr_e('Primary Menu','flocssstarter'); ?>">
      <?php wp_nav_menu( ['theme_location' => 'primary', 'container' => false, 'menu_class' => 'c-menu'] ); ?>
    </nav>
  </div>
</header>
<main class="l-main">
