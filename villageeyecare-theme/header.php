<?php
/**
 * Header template: document head, navbar and mobile menu.
 *
 * @package Village_Eyecare
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Village Eyecare Home', 'villageeyecare' ); ?>">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/img-01.jpg' ); ?>" alt="<?php esc_attr_e( 'Village Eyecare', 'villageeyecare' ); ?>" class="nav-logo" style="height:56px;width:auto;" />
	</a>

	<ul class="nav-links">
		<li><a href="#about"><?php esc_html_e( 'About', 'villageeyecare' ); ?></a></li>
		<li><a href="#services"><?php esc_html_e( 'Services', 'villageeyecare' ); ?></a></li>
		<li><a href="#eyewear"><?php esc_html_e( 'Eyewear', 'villageeyecare' ); ?></a></li>
		<li><a href="#doctors"><?php esc_html_e( 'Doctors', 'villageeyecare' ); ?></a></li>
		<li><a href="#locations"><?php esc_html_e( 'Locations', 'villageeyecare' ); ?></a></li>
	</ul>

	<a href="#cta" class="btn-primary nav-cta"><?php esc_html_e( 'Book Appointment', 'villageeyecare' ); ?></a>

	<button class="nav-hamburger" id="hamburger" aria-label="<?php esc_attr_e( 'Open menu', 'villageeyecare' ); ?>">
		<span></span>
		<span></span>
		<span></span>
	</button>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
	<a href="#about"><?php esc_html_e( 'About', 'villageeyecare' ); ?></a>
	<a href="#services"><?php esc_html_e( 'Services', 'villageeyecare' ); ?></a>
	<a href="#eyewear"><?php esc_html_e( 'Eyewear', 'villageeyecare' ); ?></a>
	<a href="#doctors"><?php esc_html_e( 'Doctors', 'villageeyecare' ); ?></a>
	<a href="#locations"><?php esc_html_e( 'Locations', 'villageeyecare' ); ?></a>
	<a href="#cta" class="btn-primary"><?php esc_html_e( 'Book Appointment', 'villageeyecare' ); ?></a>
</div>
