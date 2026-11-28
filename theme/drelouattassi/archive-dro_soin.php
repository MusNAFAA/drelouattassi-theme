<?php defined( 'ABSPATH' ) || exit;
get_header(); ?>
<section class="wrap page-head">
	<h1><?php te( 'soins_title' ); ?></h1>
	<p class="lead"><?php te( 'soins_intro' ); ?></p>
</section>
<section class="wrap">
	<?php if ( have_posts() ) : ?>
		<ul class="index">
			<?php while ( have_posts() ) : the_post(); ?>
				<li><a href="<?php the_permalink(); ?>"><span class="index__t"><?php the_title(); ?></span><?php $r = get_post_meta( get_the_ID(), '_dro_resume', true ); if ( $r ) : ?><span class="index__d"><?php echo esc_html( $r ); ?></span><?php endif; ?></a></li>
			<?php endwhile; ?>
		</ul>
	<?php endif; ?>
</section>
<?php
get_footer();
