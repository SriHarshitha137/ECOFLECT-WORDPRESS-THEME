<?php
/**
 * Default fallback template.
 *
 * @package Ecoflect
 */

get_header();
?>
<main id="primary" class="site-main section">
	<div class="container content-layout">
		<header class="page-heading">
			<h1><?php esc_html_e( 'Latest Stories', 'ecoflect' ); ?></h1>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></a>
						<?php endif; ?>
						<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing has been published yet.', 'ecoflect' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
