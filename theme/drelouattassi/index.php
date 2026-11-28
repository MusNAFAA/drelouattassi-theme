<?php defined( 'ABSPATH' ) || exit;
get_header(); ?>
<section class="wrap page">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="page-head">
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="prose"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p><?php te( 'not_found' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
