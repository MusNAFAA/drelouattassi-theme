<?php defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$dro_id     = get_the_ID();
	$dro_blocks = array(
		'before' => dro_meta_lines( $dro_id, '_dro_avant' ),
		'day_of' => dro_meta_lines( $dro_id, '_dro_jour_j' ),
		'after'  => dro_meta_lines( $dro_id, '_dro_apres' ),
	);
	$dro_has_steps = (bool) array_filter( $dro_blocks );
	$dro_archive   = get_post_type_archive_link( 'dro_soin' );
	?>
	<article class="soin wrap">
		<a class="back" href="<?php echo esc_url( $dro_archive ); ?>"><?php te( 'back_soins' ); ?></a>
		<header class="soin__head">
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="soin__img"><?php the_post_thumbnail( 'dro-wide' ); ?></figure>
		<?php endif; ?>
		<div class="prose"><?php the_content(); ?></div>
		<?php if ( $dro_has_steps ) : ?>
			<div class="timeline">
				<?php foreach ( $dro_blocks as $label => $lines ) : if ( ! $lines ) { continue; } ?>
					<section class="timeline__col">
						<h2><?php te( $label ); ?></h2>
						<ul><?php foreach ( $lines as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
					</section>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<p class="note"><?php te( 'info_note' ); ?></p>
		<div class="soin__cta">
			<a class="btn btn--ink" href="<?php echo esc_attr( dro_tel_href() ); ?>"><?php echo dro_icon( 'phone' ); // phpcs:ignore ?><span><?php printf( esc_html( t( 'call_number' ) ), dro_ltr( dro_opt( 'dro_tel' ) ) ); // phpcs:ignore ?></span></a>
			<a class="btn btn--line" href="<?php echo esc_url( dro_wa_href() ); ?>" rel="noopener"><?php echo dro_icon( 'wa' ); // phpcs:ignore ?><span><?php te( 'whatsapp_write' ); ?></span></a>
		</div>
		<?php $dro_others = dro_get_soins( -1, $dro_id ); if ( $dro_others ) : ?>
			<nav class="others" aria-labelledby="others-title">
				<h2 id="others-title"><?php te( 'other_soins' ); ?></h2>
				<ul class="index index--compact">
					<?php foreach ( $dro_others as $o ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $o ) ); ?>"><span class="index__t"><?php echo esc_html( get_the_title( $o ) ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</article>
	<?php
endwhile;
get_footer();
