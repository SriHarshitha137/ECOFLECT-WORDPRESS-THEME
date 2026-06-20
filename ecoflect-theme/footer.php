<?php /** Site footer. @package Ecoflect */ ?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div>
			<a class="wordmark wordmark-light" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="brand-leaf" aria-hidden="true">◆</span>ECOFLECT</a>
			<p><?php esc_html_e( 'Thoughtful clothing for people who care about tomorrow.', 'ecoflect' ); ?></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'Explore', 'ecoflect' ); ?></h2>
			<ul><li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Our Story', 'ecoflect' ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Collection', 'ecoflect' ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'ecoflect' ); ?></a></li></ul>
		</div>
		<div>
			<h2><?php esc_html_e( 'Get in touch', 'ecoflect' ); ?></h2>
			<p><a href="mailto:hello@ecoflect.com">hello@ecoflect.com</a><br><a href="tel:+15551234567">+1 (555) 123-4567</a></p>
		</div>
	</div>
	<div class="container footer-bottom"><p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Ecoflect. <?php esc_html_e( 'Made responsibly.', 'ecoflect' ); ?></p></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
