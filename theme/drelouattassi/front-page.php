<?php defined( 'ABSPATH' ) || exit;
get_header();
$dro_status = dro_open_status();
$dro_tel    = dro_opt( 'dro_tel' );
$dro_soins  = dro_get_soins();
$dro_chart  = array(
	array( 'chart_1', '1/10' ),
	array( 'chart_2', '2/10' ),
	array( 'chart_3', '4/10' ),
	array( 'chart_4', '6/10' ),
	array( 'chart_5', '8/10' ),
	array( 'chart_6', '10/10' ),
);
?>
<section class="hero wrap" aria-labelledby="hero-title">
	<h1 id="hero-title" class="chart">
		<?php foreach ( $dro_chart as $i => $line ) : ?>
			<span class="chart__line chart__line--<?php echo (int) $i + 1; ?>"><?php te( $line[0] ); ?></span><span class="chart__va" aria-hidden="true"><?php echo dro_ltr( $line[1] ); // phpcs:ignore ?></span>
		<?php endforeach; ?>
	</h1>
	<div class="hero__cta">
		<a class="btn btn--ink" href="<?php echo esc_attr( dro_tel_href() ); ?>"><?php echo dro_icon( 'phone' ); // phpcs:ignore ?><span><?php printf( esc_html( t( 'call_number' ) ), dro_ltr( $dro_tel ) ); // phpcs:ignore ?></span></a>
		<a class="btn btn--line" href="<?php echo esc_url( dro_wa_href() ); ?>" rel="noopener"><?php echo dro_icon( 'wa' ); // phpcs:ignore ?><span><?php te( 'whatsapp_write' ); ?></span></a>
	</div>
	<div class="hero__meta">
		<span class="status<?php echo $dro_status['open'] ? ' status--open' : ''; ?>"><?php echo $dro_status['text']; // phpcs:ignore -- échappé dans dro_open_status ?></span>
		<a href="<?php echo esc_url( dro_opt( 'dro_maps_url' ) ); ?>" rel="noopener"><?php printf( esc_html( t( 'rating' ) ), dro_ltr( dro_opt( 'dro_rating' ) ), dro_ltr( dro_opt( 'dro_reviews' ) ) ); // phpcs:ignore ?></a>
	</div>
	<?php if ( dro_opt( 'dro_urgence', true ) ) : ?>
		<p class="hero__urgent"><?php echo esc_html( dro_opt( 'dro_urgence', true ) ); ?></p>
	<?php endif; ?>
</section>

<?php $dro_facade = dro_img( 'dro_img_facade', 'dro-wide', 'facade_alt', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
<?php if ( $dro_facade ) : ?>
<div class="wrap"><figure class="banner"><?php echo $dro_facade; // phpcs:ignore ?></figure></div>
<?php endif; ?>

<section id="soins" class="soins wrap" aria-labelledby="soins-title">
	<div class="soins__intro">
		<h2 id="soins-title"><?php te( 'soins_title' ); ?></h2>
		<p><?php te( 'soins_intro' ); ?></p>
	</div>
	<?php if ( $dro_soins ) : ?>
	<ul class="index">
		<?php foreach ( $dro_soins as $soin ) : ?>
			<li><a href="<?php echo esc_url( get_permalink( $soin ) ); ?>"><span class="index__t"><?php echo esc_html( get_the_title( $soin ) ); ?></span><?php $r = get_post_meta( $soin->ID, '_dro_resume', true ); if ( $r ) : ?><span class="index__d"><?php echo esc_html( $r ); ?></span><?php endif; ?></a></li>
		<?php endforeach; ?>
	</ul>
	<?php endif; ?>
</section>

<section id="enfants" class="kids" aria-labelledby="kids-title">
	<div class="wrap kids__in">
		<div class="kids__txt">
			<h2 id="kids-title"><?php te( 'kids_title' ); ?></h2>
			<p class="lead"><?php te( 'kids_text' ); ?></p>
			<p><?php te( 'kids_signs' ); ?></p>
			<?php
			$dro_kids = get_page_by_path( 'ophtalmologie-pediatrique', OBJECT, 'dro_soin' );
			if ( $dro_kids && function_exists( 'pll_get_post' ) ) {
				$dro_kids_tr = pll_get_post( $dro_kids->ID );
				$dro_kids    = $dro_kids_tr ? get_post( $dro_kids_tr ) : null;
			}
			if ( $dro_kids ) :
				?>
				<a class="link-strong" href="<?php echo esc_url( get_permalink( $dro_kids ) ); ?>"><?php te( 'kids_link' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="tumbling" aria-hidden="true">
			<?php
			$dro_rot = array( 0, 90, 180, 270, 180, 0, 270, 90, 90, 270, 0, 180 );
			foreach ( $dro_rot as $k => $deg ) {
				$size = $k < 4 ? 'l' : ( $k < 8 ? 'm' : 's' );
				$hot  = in_array( $k, array( 1, 6 ), true ) ? ' is-hot' : '';
				printf( '<span class="tumbling__e tumbling__e--%s%s" style="--r:%ddeg">E</span>', esc_attr( $size ), esc_attr( $hot ), (int) $deg );
			}
			?>
		</div>
	</div>
</section>

<section id="consultation" class="consult wrap" aria-labelledby="consult-title">
	<div class="consult__intro">
		<h2 id="consult-title"><?php te( 'consult_title' ); ?></h2>
		<p><?php te( 'consult_intro' ); ?></p>
		<?php echo dro_img( 'dro_img_equip', 'dro-card', 'equip_alt', array( 'class' => 'consult__img' ) ); // phpcs:ignore ?>
	</div>
	<ol class="steps">
		<?php for ( $s = 1; $s <= 4; $s++ ) : ?>
			<li><span class="steps__n"><?php echo dro_ltr( (string) $s ); // phpcs:ignore ?></span><span><span class="steps__t"><?php te( 'step' . $s . '_t' ); ?></span><span class="steps__d"><?php te( 'step' . $s . '_d' ); ?></span></span></li>
		<?php endfor; ?>
	</ol>
</section>

<section id="cabinet" class="cabinet wrap" aria-labelledby="doc-title">
	<div id="docteure" class="cabinet__portrait">
		<?php
		// Pas de portrait (choix de la Dr) : la signalétique du centre, à son nom.
		$dro_sign = dro_img( 'dro_img_enseigne', 'dro-portrait', 'enseigne_alt' );
		echo $dro_sign ? $dro_sign : dro_logo_svg( 120 ); // phpcs:ignore
		?>
	</div>
	<div class="cabinet__txt">
		<h2 id="doc-title"><?php te( 'doctor' ); ?></h2>
		<p><?php te( 'doctor_bio' ); ?></p>
	</div>
	<?php echo dro_img( 'dro_img_accueil', 'dro-wide', 'accueil_alt', array( 'class' => 'cabinet__wide' ) ); // phpcs:ignore ?>
	<?php echo dro_img( 'dro_img_attente', 'dro-card', 'attente_alt', array( 'class' => 'cabinet__small' ) ); // phpcs:ignore ?>
</section>

<section id="contact" class="contact" aria-labelledby="rdv-title">
	<div class="wrap contact__in">
		<div class="contact__main">
			<h2 id="rdv-title"><?php te( 'rdv_title' ); ?></h2>
			<a class="contact__tel" href="<?php echo esc_attr( dro_tel_href() ); ?>"><?php echo dro_ltr( $dro_tel ); // phpcs:ignore ?></a>
			<a class="contact__wa" href="<?php echo esc_url( dro_wa_href() ); ?>" rel="noopener"><?php te( 'whatsapp' ); ?> : <?php echo dro_ltr( dro_opt( 'dro_whatsapp' ) ); // phpcs:ignore ?></a>
			<p><?php echo esc_html( dro_opt( 'dro_rdv', true ) ); ?></p>
			<address><?php echo esc_html( dro_opt( 'dro_adresse', true ) ); ?><br><?php echo esc_html( dro_opt( 'dro_reperes', true ) ); ?></address>
			<a class="contact__dir" href="<?php echo esc_url( dro_opt( 'dro_maps_url' ) ); ?>" rel="noopener"><?php echo dro_icon( 'pin' ); // phpcs:ignore ?><?php te( 'directions' ); ?></a>
		</div>
		<div class="contact__side">
			<table class="hours">
				<caption><?php te( 'hours' ); ?></caption>
				<?php foreach ( dro_hours_rows() as $row ) : ?>
					<tr<?php echo $row['open'] ? '' : ' class="is-closed"'; ?>><th scope="row"><?php echo esc_html( $row['label'] ); ?></th><td><?php echo $row['html']; // phpcs:ignore ?></td></tr>
				<?php endforeach; ?>
			</table>
			<div class="map" data-map="<?php echo esc_url( dro_opt( 'dro_map_embed' ) ); ?>">
				<button type="button" class="map__btn"><?php echo dro_icon( 'pin' ); // phpcs:ignore ?><?php te( 'map_load' ); ?></button>
				<small><?php te( 'map_note' ); ?></small>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
