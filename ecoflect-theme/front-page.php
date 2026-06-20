<?php
/** Front page template. @package Ecoflect */
get_header();
?>
<main id="primary">
	<section class="hero-home">
		<div class="hero-orb hero-orb-one" aria-hidden="true"></div><div class="hero-orb hero-orb-two" aria-hidden="true"></div>
		<div class="container hero-content">
			<p class="eyebrow eyebrow-light"><?php esc_html_e( 'Conscious by design', 'ecoflect' ); ?></p>
			<h1><?php esc_html_e( 'Wear the Future.', 'ecoflect' ); ?><br><em><?php esc_html_e( 'Save the Planet.', 'ecoflect' ); ?></em></h1>
			<p class="hero-subtitle"><?php esc_html_e( 'Discover sustainable fashion designed for comfort, durability, and a greener tomorrow.', 'ecoflect' ); ?></p>
			<div class="hero-actions">
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Explore Collection', 'ecoflect' ); ?><span aria-hidden="true">→</span></a>
				<a class="btn btn-outline btn-outline-light" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Our Story', 'ecoflect' ); ?></a>
			</div>
		</div>
		<div class="scroll-cue" aria-hidden="true"><span></span></div>
	</section>

	<section class="stats-bar" aria-label="<?php esc_attr_e( 'Ecoflect impact', 'ecoflect' ); ?>">
		<div class="container stats-grid">
			<div><strong>500+</strong><span><?php esc_html_e( 'Products', 'ecoflect' ); ?></span></div>
			<div><strong>10K+</strong><span><?php esc_html_e( 'Customers', 'ecoflect' ); ?></span></div>
			<div><strong>100%</strong><span><?php esc_html_e( 'Sustainable', 'ecoflect' ); ?></span></div>
			<div><strong>0</strong><span><?php esc_html_e( 'Waste Packaging', 'ecoflect' ); ?></span></div>
		</div>
	</section>

	<section class="section featured-products">
		<div class="container">
			<div class="section-heading split-heading"><div><p class="eyebrow"><?php esc_html_e( 'Naturally better', 'ecoflect' ); ?></p><h2><?php esc_html_e( 'Our Featured Collection', 'ecoflect' ); ?></h2></div><a class="text-link" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'View all products', 'ecoflect' ); ?> →</a></div>
			<div class="product-grid product-grid-featured">
			<?php
			$featured = new WP_Query( array( 'post_type' => 'eco_product', 'posts_per_page' => 3, 'post_status' => 'publish', 'no_found_rows' => true ) );
			if ( $featured->have_posts() ) : while ( $featured->have_posts() ) : $featured->the_post();
				$terms = get_the_terms( get_the_ID(), 'product_category' );
				$category = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : __( 'Sustainable', 'ecoflect' );
				?>
				<article class="product-card">
					<a class="product-image" href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'eco-product', array( 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); else : ?><span class="product-placeholder" aria-hidden="true"><span>♻</span></span><?php endif; ?>
						<span class="category-badge"><?php echo esc_html( $category ); ?></span>
					</a>
					<div class="product-card-content"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><div class="product-card-meta"><span class="price"><?php echo esc_html( get_post_meta( get_the_ID(), '_ecoflect_price', true ) ); ?></span><a class="card-arrow" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View %s details', 'ecoflect' ), get_the_title() ) ); ?>">→</a></div></div>
				</article>
			<?php endwhile; wp_reset_postdata(); else : ?><p><?php esc_html_e( 'Products are coming soon.', 'ecoflect' ); ?></p><?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section sustainability-section">
		<div class="container sustainability-grid">
			<div class="sustainability-copy">
				<p class="eyebrow"><?php esc_html_e( 'Made for tomorrow', 'ecoflect' ); ?></p><h2><?php esc_html_e( 'Why Choose Ecoflect?', 'ecoflect' ); ?></h2>
				<p><?php esc_html_e( 'Every piece begins with a simple question: can we make it kinder to the planet and better to wear?', 'ecoflect' ); ?></p>
				<ul class="benefit-list"><li><span>🍃</span><?php esc_html_e( 'Biodegradable Fabrics', 'ecoflect' ); ?></li><li><span>🍃</span><?php esc_html_e( 'UV Protection', 'ecoflect' ); ?></li><li><span>🍃</span><?php esc_html_e( 'Stain Resistance', 'ecoflect' ); ?></li></ul>
			</div>
			<div class="stat-bubbles" aria-label="<?php esc_attr_e( 'Product benefits', 'ecoflect' ); ?>"><div class="bubble bubble-large"><strong>100%</strong><span>Bio</span></div><div class="bubble bubble-medium"><strong>UV50+</strong><span>Protection</span></div><div class="bubble bubble-small"><strong>Stain</strong><span>Free</span></div></div>
		</div>
	</section>

	<section class="section testimonials-section">
		<div class="container"><div class="section-heading centered light"><p class="eyebrow eyebrow-light"><?php esc_html_e( 'Worn and loved', 'ecoflect' ); ?></p><h2><?php esc_html_e( 'Stories From Our Community', 'ecoflect' ); ?></h2></div>
			<div class="testimonial-grid">
				<figure class="testimonial-card"><div class="stars" aria-label="5 stars">★★★★★</div><blockquote>“The quality is remarkable. My organic tee still feels new after months of wear, and I love knowing its story.”</blockquote><figcaption><strong>Maya Patel</strong><span>Portland, OR</span></figcaption></figure>
				<figure class="testimonial-card"><div class="stars" aria-label="5 stars">★★★★★</div><blockquote>“Ecoflect proves sustainable clothing can feel genuinely premium. The fit and finish are just beautiful.”</blockquote><figcaption><strong>Jordan Lee</strong><span>Austin, TX</span></figcaption></figure>
				<figure class="testimonial-card"><div class="stars" aria-label="5 stars">★★★★★</div><blockquote>“Thoughtful packaging, excellent service, and clothes I reach for every week. This is fashion done right.”</blockquote><figcaption><strong>Sofia Martin</strong><span>Brooklyn, NY</span></figcaption></figure>
			</div>
		</div>
	</section>

	<section class="newsletter-section" id="newsletter">
		<div class="container newsletter-inner"><div><p class="eyebrow"><?php esc_html_e( 'Good news, naturally', 'ecoflect' ); ?></p><h2><?php esc_html_e( 'Join the Ecoflect Movement', 'ecoflect' ); ?></h2><p><?php esc_html_e( 'Get thoughtful stories, product drops, and planet-positive ideas in your inbox.', 'ecoflect' ); ?></p></div>
			<div>
				<?php if ( isset( $_GET['newsletter'] ) ) : $newsletter_status = sanitize_key( wp_unslash( $_GET['newsletter'] ) ); ?><p class="form-notice" data-auto-dismiss><?php echo 'subscribed' === $newsletter_status ? esc_html__( 'Welcome to the movement!', 'ecoflect' ) : ( 'exists' === $newsletter_status ? esc_html__( 'You’re already on the list.', 'ecoflect' ) : esc_html__( 'Please enter a valid email and try again.', 'ecoflect' ) ); ?></p><?php endif; ?>
				<form class="newsletter-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post"><input type="hidden" name="action" value="ecoflect_newsletter"><?php wp_nonce_field( 'ecoflect_newsletter_submit', 'ecoflect_newsletter_nonce' ); ?><label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email address', 'ecoflect' ); ?></label><input id="newsletter-email" name="newsletter_email" type="email" placeholder="you@example.com" autocomplete="email" required><button class="btn btn-dark" type="submit"><?php esc_html_e( 'Subscribe', 'ecoflect' ); ?> →</button></form>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
