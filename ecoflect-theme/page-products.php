<?php
/** Template Name: Ecoflect Products @package Ecoflect */
get_header();
$products = new WP_Query( array( 'post_type' => 'eco_product', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order date', 'order' => 'DESC' ) );
?>
<main id="primary">
	<section class="page-hero page-hero-products"><div class="container"><p class="eyebrow eyebrow-light"><?php esc_html_e( 'Consciously crafted', 'ecoflect' ); ?></p><h1><?php esc_html_e( 'The Collection', 'ecoflect' ); ?></h1><p><?php esc_html_e( 'Everyday essentials engineered to tread lightly.', 'ecoflect' ); ?></p></div></section>
	<section class="section products-section"><div class="container">
		<div class="filter-bar" role="group" aria-label="<?php esc_attr_e( 'Filter products by category', 'ecoflect' ); ?>">
			<button class="filter-button is-active" type="button" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'ecoflect' ); ?></button>
			<button class="filter-button" type="button" data-filter="biodegradable" aria-pressed="false"><?php esc_html_e( 'Biodegradable', 'ecoflect' ); ?></button>
			<button class="filter-button" type="button" data-filter="uv-protective" aria-pressed="false"><?php esc_html_e( 'UV-Protective', 'ecoflect' ); ?></button>
			<button class="filter-button" type="button" data-filter="stain-resistant" aria-pressed="false"><?php esc_html_e( 'Stain-Resistant', 'ecoflect' ); ?></button>
		</div>
		<div class="product-grid" id="product-grid">
		<?php if ( $products->have_posts() ) : while ( $products->have_posts() ) : $products->the_post(); $terms = get_the_terms( get_the_ID(), 'product_category' ); $term = $terms && ! is_wp_error( $terms ) ? $terms[0] : null; ?>
			<article class="product-card filterable-product" data-category="<?php echo esc_attr( $term ? $term->slug : 'uncategorized' ); ?>">
				<a class="product-image" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'eco-product', array( 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); else : ?><span class="product-placeholder" aria-hidden="true"><span>♻</span></span><?php endif; ?><span class="category-badge"><?php echo esc_html( $term ? $term->name : __( 'Sustainable', 'ecoflect' ) ); ?></span></a>
				<div class="product-card-content"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><div class="product-card-meta"><span class="price"><?php echo esc_html( get_post_meta( get_the_ID(), '_ecoflect_price', true ) ); ?></span><a class="card-arrow" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View %s details', 'ecoflect' ), get_the_title() ) ); ?>">→</a></div></div>
			</article>
		<?php endwhile; wp_reset_postdata(); else : ?><p class="empty-state"><?php esc_html_e( 'Our first collection is being prepared. Please check back soon.', 'ecoflect' ); ?></p><?php endif; ?>
		</div><p class="filter-empty" hidden><?php esc_html_e( 'No products match this filter yet.', 'ecoflect' ); ?></p>
	</div></section>
</main>
<?php get_footer(); ?>
