<?php
/** Single Eco Product template. @package Ecoflect */
get_header();
?>
<main id="primary" class="single-product-main">
	<?php while ( have_posts() ) : the_post(); $terms = get_the_terms( get_the_ID(), 'product_category' ); $category = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : __( 'Sustainable', 'ecoflect' ); ?>
	<section class="section product-detail"><div class="container">
		<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ecoflect' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ecoflect' ); ?></a><span>/</span><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Products', 'ecoflect' ); ?></a><span>/</span><span aria-current="page"><?php the_title(); ?></span></nav>
		<div class="product-detail-grid">
			<div class="product-detail-image"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); else : ?><span class="product-placeholder" aria-hidden="true"><span>♻</span></span><?php endif; ?></div>
			<div class="product-detail-content"><span class="category-badge category-badge-static"><?php echo esc_html( $category ); ?></span><h1><?php the_title(); ?></h1><p class="detail-price"><?php echo esc_html( get_post_meta( get_the_ID(), '_ecoflect_price', true ) ); ?></p><p class="short-description"><?php echo esc_html( get_post_meta( get_the_ID(), '_ecoflect_short_description', true ) ); ?></p><div class="product-benefits"><span>✓ <?php esc_html_e( 'Ethically made', 'ecoflect' ); ?></span><span>✓ <?php esc_html_e( 'Low-impact materials', 'ecoflect' ); ?></span><span>✓ <?php esc_html_e( 'Zero-waste packaging', 'ecoflect' ); ?></span></div><a class="btn btn-primary btn-wide" href="<?php echo esc_url( home_url( '/contact/?subject=order' ) ); ?>"><?php esc_html_e( 'Enquire About This Product', 'ecoflect' ); ?> →</a></div>
		</div>
		<div class="product-description"><p class="eyebrow"><?php esc_html_e( 'The details', 'ecoflect' ); ?></p><h2><?php esc_html_e( 'Designed With Intention', 'ecoflect' ); ?></h2><?php the_content(); ?></div>
	</div></section>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
