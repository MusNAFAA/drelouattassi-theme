<?php defined( 'ABSPATH' ) || exit;
$dro_home = dro_home();
$dro_base = is_front_page() ? '' : $dro_home;
$dro_sw   = dro_switch_lang();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#contenu"><?php te( 'skip' ); ?></a>
<header class="site-header">
	<div class="wrap site-header__in">
		<a class="brand" href="<?php echo esc_url( $dro_home ); ?>">
			<?php echo dro_logo_svg( 48 ); // phpcs:ignore ?>
			<span class="brand__txt"><span class="brand__name"><?php te( 'doctor' ); ?></span><span class="brand__tag"><?php te( 'tagline' ); ?></span></span>
		</a>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?php echo esc_attr( t( 'menu' ) ); ?>"><?php echo dro_icon( 'menu' ); // phpcs:ignore ?></button>
		<nav id="site-nav" class="site-nav" aria-label="<?php echo esc_attr( t( 'main_nav' ) ); ?>">
			<a href="<?php echo esc_url( $dro_base . '#soins' ); ?>"><?php te( 'nav_soins' ); ?></a>
			<a href="<?php echo esc_url( $dro_base . '#enfants' ); ?>"><?php te( 'nav_enfants' ); ?></a>
			<a href="<?php echo esc_url( $dro_base . '#consultation' ); ?>"><?php te( 'nav_consult' ); ?></a>
			<a href="<?php echo esc_url( $dro_base . '#cabinet' ); ?>"><?php te( 'nav_cabinet' ); ?></a>
			<a href="<?php echo esc_url( $dro_base . '#contact' ); ?>"><?php te( 'nav_contact' ); ?></a>
			<a class="site-nav__lang" href="<?php echo esc_url( $dro_sw['url'] ); ?>" lang="<?php echo esc_attr( $dro_sw['lang'] ); ?>" hreflang="<?php echo esc_attr( $dro_sw['lang'] ); ?>"><?php echo esc_html( $dro_sw['short'] ); ?></a>
		</nav>
	</div>
</header>
<main id="contenu">
