<?php
/** Template Name: Contact Ecoflect @package Ecoflect */
get_header();
?>
<main id="primary">
	<section class="page-hero"><div class="container"><p class="eyebrow eyebrow-light"><?php esc_html_e( 'Say hello', 'ecoflect' ); ?></p><h1><?php esc_html_e( 'Let’s Talk', 'ecoflect' ); ?></h1><p><?php esc_html_e( 'Questions, ideas, or feedback? We would love to hear from you.', 'ecoflect' ); ?></p></div></section>
	<section class="section contact-section"><div class="container contact-grid">
		<aside class="contact-details"><p class="eyebrow"><?php esc_html_e( 'Contact information', 'ecoflect' ); ?></p><h2><?php esc_html_e( 'We’re Here to Help', 'ecoflect' ); ?></h2><p><?php esc_html_e( 'Our small team usually replies within two business days.', 'ecoflect' ); ?></p>
			<ul class="contact-list"><li><span aria-hidden="true">✉</span><div><strong><?php esc_html_e( 'Email', 'ecoflect' ); ?></strong><a href="mailto:hello@ecoflect.com">hello@ecoflect.com</a></div></li><li><span aria-hidden="true">☎</span><div><strong><?php esc_html_e( 'Phone', 'ecoflect' ); ?></strong><a href="tel:+15551234567">+1 (555) 123-4567</a></div></li><li><span aria-hidden="true">⌖</span><div><strong><?php esc_html_e( 'Address', 'ecoflect' ); ?></strong><address>123 Green Street,<br>Eco City,<br>Earth</address></div></li></ul>
			<div class="map-placeholder" role="img" aria-label="<?php esc_attr_e( 'Map placeholder showing Ecoflect at 123 Green Street', 'ecoflect' ); ?>"><span class="map-road road-one"></span><span class="map-road road-two"></span><span class="map-pin">●</span><strong>ECOFLECT</strong></div>
		</aside>
		<div class="contact-form-card">
			<?php if ( isset( $_GET['success'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['success'] ) ) ) : ?><div class="form-notice form-notice-success" role="status" data-auto-dismiss><strong><?php esc_html_e( 'Message received!', 'ecoflect' ); ?></strong> <?php esc_html_e( 'We’ll be in touch soon.', 'ecoflect' ); ?></div><?php elseif ( isset( $_GET['form_error'] ) ) : ?><div class="form-notice form-notice-error" role="alert"><?php esc_html_e( 'We could not send your message. Please review the form and try again.', 'ecoflect' ); ?></div><?php endif; ?>
			<h2><?php esc_html_e( 'Send a Message', 'ecoflect' ); ?></h2>
			<form id="ecoflect-contact-form" class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
				<input type="hidden" name="action" value="ecoflect_contact"><?php wp_nonce_field( 'ecoflect_contact_submit', 'ecoflect_contact_nonce' ); ?>
				<div class="form-row"><div class="field"><label for="contact-name"><?php esc_html_e( 'Name', 'ecoflect' ); ?> <span>*</span></label><input id="contact-name" name="name" type="text" autocomplete="name" required><small class="field-error"></small></div><div class="field"><label for="contact-email"><?php esc_html_e( 'Email', 'ecoflect' ); ?> <span>*</span></label><input id="contact-email" name="email" type="email" autocomplete="email" required><small class="field-error"></small></div></div>
				<div class="form-row"><div class="field"><label for="contact-phone"><?php esc_html_e( 'Phone', 'ecoflect' ); ?></label><input id="contact-phone" name="phone" type="tel" autocomplete="tel"></div><div class="field"><label for="contact-subject"><?php esc_html_e( 'Subject', 'ecoflect' ); ?></label><select id="contact-subject" name="subject"><option value="general"><?php esc_html_e( 'General', 'ecoflect' ); ?></option><option value="order"><?php esc_html_e( 'Order', 'ecoflect' ); ?></option><option value="sustainability"><?php esc_html_e( 'Sustainability', 'ecoflect' ); ?></option><option value="other"><?php esc_html_e( 'Other', 'ecoflect' ); ?></option></select></div></div>
				<div class="field"><label for="contact-message"><?php esc_html_e( 'Message', 'ecoflect' ); ?> <span>*</span></label><textarea id="contact-message" name="message" rows="6" required></textarea><small class="field-error"></small></div>
				<button class="btn btn-primary btn-wide" type="submit"><?php esc_html_e( 'Send Message', 'ecoflect' ); ?> <span aria-hidden="true">→</span></button>
			</form>
		</div>
	</div></section>
</main>
<?php get_footer(); ?>
