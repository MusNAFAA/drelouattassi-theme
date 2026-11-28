<?php defined( 'ABSPATH' ) || exit;
get_header(); ?>
<section class="wrap page-head page-404">
	<h1 class="chart chart--404"><span class="chart__line chart__line--1">404</span></h1>
	<p class="lead"><?php te( 'not_found' ); ?></p>
	<a class="btn btn--ink" href="<?php echo esc_url( dro_home() ); ?>"><?php te( 'home' ); ?></a>
</section>
<?php
get_footer();
