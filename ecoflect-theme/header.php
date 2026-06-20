<?php
/** Site header. @package Ecoflect */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'ecoflect' ); ?></a>
<header class="site-header" id="site-header">
	<div class="container nav-wrap">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
				<a class="wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php esc_attr_e( 'Ecoflect home', 'ecoflect' ); ?>"><span class="brand-leaf" aria-hidden="true">◆</span>ECOFLECT</a>
			<?php endif; ?>
		</div>
		<nav class="primary-navigation" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'ecoflect' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_id' => 'primary-menu', 'menu_class' => 'nav-menu', 'fallback_cb' => 'ecoflect_fallback_menu' ) ); ?>
		</nav>
		<a class="btn btn-primary nav-cta" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Shop Eco', 'ecoflect' ); ?></a>
		<button class="menu-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'ecoflect' ); ?>">
			<span></span><span></span><span></span>
		</button>
	</div>
</header>
