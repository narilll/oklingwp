<?php
/**
 * The template for displaying the footer (child theme override).
 *
 * Kopie parent footer.php (minimalistblogger) BEZ kreditu
 * "| Powered by Minimalist Blog WordPress Theme". Copyright zůstává.
 * Pokud parent footer.php v budoucnu dostane novou funkci, srovnej tento
 * soubor s parent verzí.
 *
 * @package minimalistblogger
 */

?>

	<?php // CHILD: widget na celou šířku pod textem, ještě uvnitř #content. ?>
	<?php if ( is_active_sidebar( 'content-bottom-fullwidth' ) ) : ?>
	<div class="content-bottom-fullwidth">
		<?php dynamic_sidebar( 'content-bottom-fullwidth' ); ?>
	</div>
	<?php endif; ?>

</div>
</div><!-- #content -->

<footer id="colophon" class="site-footer clearfix">

	<div class="content-wrap">

		<?php if ( is_active_sidebar( 'footer-fullwidth-top' ) ) : ?>
		<div class="footer-fullwidth footer-fullwidth-top">
			<?php dynamic_sidebar( 'footer-fullwidth-top' ); ?>
		</div>
		<?php endif; ?>

		<?php if ( is_active_sidebar( 'footerwidget-1' ) ) : ?>
		<div class="footer-column-wrapper">
			<div class="footer-column-three footer-column-left">
				<?php dynamic_sidebar( 'footerwidget-1' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( is_active_sidebar( 'footerwidget-2' ) ) : ?>
		<div class="footer-column-three footer-column-middle">
			<?php dynamic_sidebar( 'footerwidget-2' ); ?>
		</div>
	<?php endif; ?>

	<?php if ( is_active_sidebar( 'footerwidget-3' ) ) : ?>
	<div class="footer-column-three footer-column-right">
		<?php dynamic_sidebar( 'footerwidget-3' ); ?>
	</div>
<?php endif; ?>

</div>

	<?php if ( is_active_sidebar( 'footer-fullwidth-bottom' ) ) : ?>
	<div class="footer-fullwidth footer-fullwidth-bottom">
		<?php dynamic_sidebar( 'footer-fullwidth-bottom' ); ?>
	</div>
	<?php endif; ?>

<div class="site-info">
	<?php echo esc_html('&copy;', 'minimalistblogger') ?> <?php echo esc_html(date('Y')); ?> <?php bloginfo( 'name' ); ?>
</div><!-- .site-info -->
</div>



</footer>
</div>
<!-- Off canvas menu overlay, delete to remove dark shadow -->
<div id="smobile-menu" class="mobile-only"></div>
<div id="mobile-menu-overlay"></div>

<?php wp_footer(); ?>
</body>
</html>
