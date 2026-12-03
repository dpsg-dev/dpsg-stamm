<?php
/**
 * Title: DPSG Footer
 * Slug: dpsg-stamm/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * Wird über parts/footer.html eingebunden. Als PHP-Pattern, damit
 *  - das Hintergrundbild als gültiger Cover-Block mit absoluter URL vorliegt,
 *  - die Navigation mit dem beim Setup angelegten Menü verknüpft wird und
 *  - Impressum und Datenschutz auch mobil ohne Burger-Menü sichtbar sind.
 *
 * @package DPSG_Stamm
 * @since   1.1.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dpsg_stamm_footer_bg = get_theme_file_uri( 'assets/images/footer_background.jpg' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $dpsg_stamm_footer_bg ); ?>","dimRatio":0,"minHeight":350,"minHeightUnit":"px","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:350px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $dpsg_stamm_footer_bg ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"></div></div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"color":{"background":"#003056","text":"#ffffff"},"spacing":{"padding":{"top":"var(--wp--preset--spacing--30)","bottom":"var(--wp--preset--spacing--30)","left":"var(--wp--preset--spacing--40)","right":"var(--wp--preset--spacing--40)"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-text-color has-background" style="background-color:#003056;color:#ffffff;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">

<!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph -->
<p>©</p>
<!-- /wp:paragraph -->
<!-- wp:site-title {"level":0,"isLink":false,"style":{"typography":{"fontSize":"inherit","fontWeight":"400"}}} /-->
</div>
<!-- /wp:group -->

<?php
// E-Mail-Adresse aus dem Einrichtungs-Assistenten (Schritt „Kontakt & Impressum“).
$dpsg_stamm_footer_mail = dpsg_stamm_step_saved( 'kontakt' ) ? dpsg_stamm_setting( 'email' ) : '';
if ( is_email( $dpsg_stamm_footer_mail ) ) :
	?>
<!-- wp:paragraph -->
<?php // Nur HTML-Entities (dpsg_stamm_encode_email), daher kein erneutes Maskieren. ?>
<p><a href="mailto:<?php echo dpsg_stamm_encode_email( $dpsg_stamm_footer_mail ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" style="color:inherit"><?php echo dpsg_stamm_encode_email( $dpsg_stamm_footer_mail ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?>

<?php
// Block-Markup aus festen Werten und einer geprüften Menü-ID, daher ohne Escaping ausgegeben.
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo dpsg_stamm_navigation_block(
	'dpsg_stamm_footer_nav_id',
	array(
		'overlayMenu' => 'never',
		'layout'      => array(
			'type'                   => 'flex',
			'setCascadingProperties' => true,
			'justifyContent'         => 'right',
		),
		'style'       => array( 'color' => array( 'text' => '#ffffff' ) ),
	)
);
?>

</div>
<!-- /wp:group -->
