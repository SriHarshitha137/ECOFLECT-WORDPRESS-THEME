<?php
/**
 * Ecoflect theme functions.
 *
 * @package Ecoflect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ECOFLECT_VERSION', '1.0.0' );

/** Theme setup. */
function ecoflect_setup() {
	load_theme_textdomain( 'ecoflect', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 72, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	register_nav_menus( array( 'primary' => __( 'Primary Navigation', 'ecoflect' ) ) );
	add_image_size( 'eco-product', 600, 600, true );
}
add_action( 'after_setup_theme', 'ecoflect_setup' );

/** Load frontend assets. */
function ecoflect_enqueue_assets() {
	wp_enqueue_style( 'ecoflect-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap', array(), null );
	wp_enqueue_style( 'ecoflect-style', get_stylesheet_uri(), array(), ECOFLECT_VERSION );
	wp_enqueue_style( 'ecoflect-custom', get_template_directory_uri() . '/css/custom.css', array( 'ecoflect-style', 'ecoflect-fonts' ), ECOFLECT_VERSION );
	wp_enqueue_script( 'ecoflect-main', get_template_directory_uri() . '/js/main.js', array(), ECOFLECT_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ecoflect_enqueue_assets' );

/** Register products and their categories. */
function ecoflect_register_content_types() {
	register_post_type(
		'eco_product',
		array(
			'labels' => array(
				'name' => __( 'Eco Products', 'ecoflect' ),
				'singular_name' => __( 'Eco Product', 'ecoflect' ),
				'add_new_item' => __( 'Add New Eco Product', 'ecoflect' ),
				'edit_item' => __( 'Edit Eco Product', 'ecoflect' ),
			),
			'public' => true,
			'has_archive' => true,
			'rewrite' => array( 'slug' => 'collection' ),
			'menu_icon' => 'dashicons-leaf',
			'show_in_rest' => true,
			'supports' => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
		)
	);

	register_taxonomy(
		'product_category',
		array( 'eco_product' ),
		array(
			'labels' => array(
				'name' => __( 'Product Categories', 'ecoflect' ),
				'singular_name' => __( 'Product Category', 'ecoflect' ),
			),
			'public' => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite' => array( 'slug' => 'product-category' ),
		)
	);
}
add_action( 'init', 'ecoflect_register_content_types' );

/** Product details meta box. */
function ecoflect_add_product_meta_box() {
	add_meta_box( 'ecoflect_product_details', __( 'Product Details', 'ecoflect' ), 'ecoflect_render_product_meta_box', 'eco_product', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'ecoflect_add_product_meta_box' );

function ecoflect_render_product_meta_box( $post ) {
	wp_nonce_field( 'ecoflect_save_product_meta', 'ecoflect_product_nonce' );
	$price = get_post_meta( $post->ID, '_ecoflect_price', true );
	$short = get_post_meta( $post->ID, '_ecoflect_short_description', true );
	?>
	<p>
		<label for="ecoflect_price"><strong><?php esc_html_e( 'Price', 'ecoflect' ); ?></strong></label><br>
		<input class="widefat" id="ecoflect_price" name="ecoflect_price" type="text" value="<?php echo esc_attr( $price ); ?>" placeholder="$49">
	</p>
	<p>
		<label for="ecoflect_short_description"><strong><?php esc_html_e( 'Short Description', 'ecoflect' ); ?></strong></label><br>
		<textarea class="widefat" id="ecoflect_short_description" name="ecoflect_short_description" rows="4"><?php echo esc_textarea( $short ); ?></textarea>
	</p>
	<?php
}

function ecoflect_save_product_meta( $post_id ) {
	if ( ! isset( $_POST['ecoflect_product_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ecoflect_product_nonce'] ) ), 'ecoflect_save_product_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['ecoflect_price'] ) ) {
		update_post_meta( $post_id, '_ecoflect_price', sanitize_text_field( wp_unslash( $_POST['ecoflect_price'] ) ) );
	}
	if ( isset( $_POST['ecoflect_short_description'] ) ) {
		update_post_meta( $post_id, '_ecoflect_short_description', sanitize_textarea_field( wp_unslash( $_POST['ecoflect_short_description'] ) ) );
	}
}
add_action( 'save_post_eco_product', 'ecoflect_save_product_meta' );

/** Create the contacts table when the theme is activated. */
function ecoflect_create_contacts_table() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table = $wpdb->prefix . 'ecoflect_contacts';
	$charset_collate = $wpdb->get_charset_collate();
	$sql = "CREATE TABLE {$table} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		name varchar(150) NOT NULL,
		email varchar(190) NOT NULL,
		phone varchar(40) NOT NULL DEFAULT '',
		subject varchar(50) NOT NULL,
		message text NOT NULL,
		submitted_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY submitted_at (submitted_at)
	) {$charset_collate};";
	dbDelta( $sql );
}

/** Handle contact submissions. */
function ecoflect_handle_contact_submission() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
	if ( ! isset( $_POST['ecoflect_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ecoflect_contact_nonce'] ) ), 'ecoflect_contact_submit' ) ) {
		wp_safe_redirect( add_query_arg( 'form_error', 'security', $redirect ) );
		exit;
	}

	$name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_key( wp_unslash( $_POST['subject'] ) ) : 'general';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$allowed_subjects = array( 'general', 'order', 'sustainability', 'other' );

	if ( '' === $name || ! is_email( $email ) || '' === $message || ! in_array( $subject, $allowed_subjects, true ) ) {
		wp_safe_redirect( add_query_arg( 'form_error', 'validation', $redirect ) );
		exit;
	}

	global $wpdb;
	$inserted = $wpdb->insert(
		$wpdb->prefix . 'ecoflect_contacts',
		array(
			'name' => $name,
			'email' => $email,
			'phone' => $phone,
			'subject' => ucfirst( $subject ),
			'message' => $message,
			'submitted_at' => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	wp_safe_redirect( add_query_arg( $inserted ? 'success' : 'form_error', $inserted ? '1' : 'database', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_ecoflect_contact', 'ecoflect_handle_contact_submission' );
add_action( 'admin_post_ecoflect_contact', 'ecoflect_handle_contact_submission' );

/** Store newsletter subscribers in a non-autoloaded option. */
function ecoflect_handle_newsletter_submission() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	if ( ! isset( $_POST['ecoflect_newsletter_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ecoflect_newsletter_nonce'] ) ), 'ecoflect_newsletter_submit' ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'security-error', $redirect ) . '#newsletter' );
		exit;
	}
	$email = isset( $_POST['newsletter_email'] ) ? sanitize_email( wp_unslash( $_POST['newsletter_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'invalid', $redirect ) . '#newsletter' );
		exit;
	}
	$subscribers = get_option( 'ecoflect_newsletter_subscribers', array() );
	$subscribers = is_array( $subscribers ) ? $subscribers : array();
	$normalized = strtolower( $email );
	$status = in_array( $normalized, $subscribers, true ) ? 'exists' : 'subscribed';
	if ( 'subscribed' === $status ) {
		$subscribers[] = $normalized;
		update_option( 'ecoflect_newsletter_subscribers', array_values( array_unique( $subscribers ) ), false );
	}
	wp_safe_redirect( add_query_arg( 'newsletter', $status, $redirect ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_ecoflect_newsletter', 'ecoflect_handle_newsletter_submission' );
add_action( 'admin_post_ecoflect_newsletter', 'ecoflect_handle_newsletter_submission' );

/** Admin contacts screen. */
function ecoflect_register_contacts_menu() {
	add_menu_page( __( 'Ecoflect Contacts', 'ecoflect' ), __( 'Ecoflect Contacts', 'ecoflect' ), 'manage_options', 'ecoflect-contacts', 'ecoflect_render_contacts_page', 'dashicons-email-alt', 26 );
}
add_action( 'admin_menu', 'ecoflect_register_contacts_menu' );

function ecoflect_render_contacts_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$contacts = $wpdb->get_results( "SELECT name, email, subject, message, submitted_at FROM {$wpdb->prefix}ecoflect_contacts ORDER BY submitted_at DESC" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Ecoflect Contacts', 'ecoflect' ); ?></h1>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Name', 'ecoflect' ); ?></th><th><?php esc_html_e( 'Email', 'ecoflect' ); ?></th><th><?php esc_html_e( 'Subject', 'ecoflect' ); ?></th><th><?php esc_html_e( 'Message', 'ecoflect' ); ?></th><th><?php esc_html_e( 'Date', 'ecoflect' ); ?></th></tr></thead>
			<tbody>
			<?php if ( $contacts ) : foreach ( $contacts as $contact ) : ?>
				<tr><td><?php echo esc_html( $contact->name ); ?></td><td><a href="mailto:<?php echo esc_attr( $contact->email ); ?>"><?php echo esc_html( $contact->email ); ?></a></td><td><?php echo esc_html( $contact->subject ); ?></td><td><?php echo esc_html( $contact->message ); ?></td><td><?php echo esc_html( $contact->submitted_at ); ?></td></tr>
			<?php endforeach; else : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No contact submissions yet.', 'ecoflect' ); ?></td></tr>
			<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/** Dashboard widget showing the five newest messages. */
function ecoflect_register_dashboard_widget() {
	wp_add_dashboard_widget( 'ecoflect_recent_contacts', __( 'Recent Ecoflect Contacts', 'ecoflect' ), 'ecoflect_render_dashboard_widget' );
}
add_action( 'wp_dashboard_setup', 'ecoflect_register_dashboard_widget' );

function ecoflect_render_dashboard_widget() {
	global $wpdb;
	$contacts = $wpdb->get_results( "SELECT name, email, subject, submitted_at FROM {$wpdb->prefix}ecoflect_contacts ORDER BY submitted_at DESC LIMIT 5" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( ! $contacts ) {
		echo '<p>' . esc_html__( 'No submissions yet.', 'ecoflect' ) . '</p>';
		return;
	}
	echo '<ul>';
	foreach ( $contacts as $contact ) {
		printf( '<li><strong>%1$s</strong> — %2$s<br><small>%3$s · %4$s</small></li>', esc_html( $contact->name ), esc_html( $contact->subject ), esc_html( $contact->email ), esc_html( $contact->submitted_at ) );
	}
	echo '</ul><p><a href="' . esc_url( admin_url( 'admin.php?page=ecoflect-contacts' ) ) . '">' . esc_html__( 'View all contacts', 'ecoflect' ) . '</a></p>';
}

/** Fallback navigation for fresh installations. */
function ecoflect_fallback_menu() {
	$links = array(
		__( 'Home', 'ecoflect' ) => home_url( '/' ),
		__( 'About Us', 'ecoflect' ) => home_url( '/about/' ),
		__( 'Products', 'ecoflect' ) => home_url( '/products/' ),
		__( 'Contact', 'ecoflect' ) => home_url( '/contact/' ),
	);
	echo '<ul id="primary-menu" class="nav-menu">';
	foreach ( $links as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/** Contextual meta descriptions; SEO plugins can replace these via wp_head. */
function ecoflect_meta_description() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$descriptions = array(
		'home' => __( 'Ecoflect creates premium sustainable fashion for a greener, zero-waste future.', 'ecoflect' ),
		'about' => __( 'Learn about Ecoflect’s mission, values, team, and commitment to ethical sustainable fashion.', 'ecoflect' ),
		'products' => __( 'Explore Ecoflect’s biodegradable, UV-protective, and stain-resistant sustainable collection.', 'ecoflect' ),
		'contact' => __( 'Contact Ecoflect for product, order, or sustainability questions.', 'ecoflect' ),
	);
	$key = is_front_page() ? 'home' : ( is_page( 'about' ) ? 'about' : ( is_page( 'products' ) ? 'products' : ( is_page( 'contact' ) ? 'contact' : '' ) ) );
	if ( $key ) {
		echo '<meta name="description" content="' . esc_attr( $descriptions[ $key ] ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'ecoflect_meta_description', 1 );

/** Seed categories, pages, and six demo products on theme activation. */
function ecoflect_activate_theme() {
	ecoflect_register_content_types();
	ecoflect_create_contacts_table();
	$term_ids = array();
	foreach ( array( 'Biodegradable', 'UV-Protective', 'Stain-Resistant' ) as $term_name ) {
		$term = term_exists( $term_name, 'product_category' );
		if ( ! $term ) {
			$term = wp_insert_term( $term_name, 'product_category' );
		}
		if ( ! is_wp_error( $term ) ) {
			$term_ids[ $term_name ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
		}
	}

	$pages = array( 'Home' => '', 'About' => 'page-about.php', 'Products' => 'page-products.php', 'Contact' => 'page-contact.php' );
	$page_ids = array();
	foreach ( $pages as $title => $template ) {
		$slug = sanitize_title( $title );
		$page = get_page_by_path( $slug );
		$page_id = $page ? $page->ID : wp_insert_post( array( 'post_title' => $title, 'post_name' => $slug, 'post_status' => 'publish', 'post_type' => 'page' ) );
		if ( ! is_wp_error( $page_id ) ) {
			$page_ids[ $title ] = (int) $page_id;
			if ( $template ) {
				update_post_meta( $page_id, '_wp_page_template', $template );
			}
		}
	}
	if ( isset( $page_ids['Home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['Home'] );
	}

	if ( 0 === (int) wp_count_posts( 'eco_product' )->publish ) {
		$products = array(
			array( 'Organic Cotton T-Shirt', '$29', 'Biodegradable' ),
			array( 'Bamboo Active Wear', '$45', 'UV-Protective' ),
			array( 'Recycled Denim Jacket', '$79', 'Stain-Resistant' ),
			array( 'Hemp Summer Shirt', '$39', 'Biodegradable' ),
			array( 'Eco Yoga Pants', '$49', 'UV-Protective' ),
			array( 'Sustainable Hoodie', '$59', 'Stain-Resistant' ),
		);
		foreach ( $products as $product ) {
			$id = wp_insert_post( array(
				'post_type' => 'eco_product',
				'post_status' => 'publish',
				'post_title' => $product[0],
				'post_content' => sprintf( __( '%s combines responsible materials, thoughtful construction, and effortless everyday comfort. It is made in small batches by ethical production partners and designed to stay in your wardrobe for years.', 'ecoflect' ), $product[0] ),
			) );
			if ( ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_ecoflect_price', $product[1] );
				update_post_meta( $id, '_ecoflect_short_description', __( 'A versatile sustainable essential made with planet-friendly materials.', 'ecoflect' ) );
				if ( isset( $term_ids[ $product[2] ] ) ) {
					wp_set_object_terms( $id, array( $term_ids[ $product[2] ] ), 'product_category' );
				}
			}
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ecoflect_activate_theme' );
