<?php defined( 'ABSPATH' ) || exit;
$dro_legal = get_page_by_path( 'mentions-legales' );
if ( $dro_legal && function_exists( 'pll_get_post' ) ) {
	$dro_legal_tr = pll_get_post( $dro_legal->ID );
	$dro_legal    = $dro_legal_tr ? get_post( $dro_legal_tr ) : $dro_legal;
}
if ( $dro_legal && 'publish' !== $dro_legal->post_status ) {
	$dro_legal = null;
}
$dro_privacy = get_privacy_policy_url();
if ( function_exists( 'pll_get_post' ) && get_option( 'wp_page_for_privacy_policy' ) ) {
	$dro_pp_tr = pll_get_post( (int) get_option( 'wp_page_for_privacy_policy' ) );
	if ( $dro_pp_tr && 'publish' === get_post_status( $dro_pp_tr ) ) {
		$dro_privacy = get_permalink( $dro_pp_tr );
	}
}
?>
</main>
<footer class="site-footer">
	<div class="wrap site-footer__in">
		<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php te( 'doctor' ); ?>, <?php te( 'centre' ); ?></span>
		<span class="site-footer__links">
			<?php if ( $dro_legal ) : ?><a href="<?php echo esc_url( get_permalink( $dro_legal ) ); ?>"><?php te( 'legal' ); ?></a><?php endif; ?>
			<?php if ( $dro_privacy ) : ?><a href="<?php echo esc_url( $dro_privacy ); ?>"><?php te( 'privacy' ); ?></a><?php endif; ?>
			<?php if ( dro_opt( 'dro_facebook' ) ) : ?><a href="<?php echo esc_url( dro_opt( 'dro_facebook' ) ); ?>" rel="noopener">Facebook</a><?php endif; ?>
		</span>
	</div>
</footer>
<div class="callbar" role="group" aria-label="<?php echo esc_attr( t( 'rdv_title' ) ); ?>">
	<a class="callbar__tel" href="<?php echo esc_attr( dro_tel_href() ); ?>"><?php echo dro_icon( 'phone' ); // phpcs:ignore ?><?php te( 'call' ); ?></a>
	<a class="callbar__wa" href="<?php echo esc_url( dro_wa_href() ); ?>" rel="noopener"><?php echo dro_icon( 'wa' ); // phpcs:ignore ?><?php te( 'whatsapp' ); ?></a>
</div>
<?php wp_footer(); ?>
</body>
</html>
