<?php defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post(); ?>
	<article class="wrap page">
		<header class="page-head"><h1><?php the_title(); ?></h1></header>
		<div class="prose"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;
get_footer();
