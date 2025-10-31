<?php
/**
 * Footer
 * @package flocssstarter
 */
?>
</main>
<footer class="l-footer">
  <div class="l-footer__inner">
    <p class="c-copy">&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?></p>
    <?php wp_nav_menu( ['theme_location' => 'footer', 'container' => false, 'menu_class' => 'c-menu c-menu--footer'] ); ?>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
