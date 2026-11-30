<?php
/**
 * Title: DPSG Header
 * Slug: dpsg-stamm/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * Wird über parts/header.html eingebunden. Als PHP-Pattern, damit
 *  - die Navigation beim Anzeigen mit dem beim Setup angelegten Menü
 *    verknüpft wird (statt die Theme-Datei zu überschreiben) und
 *  - das Logo im Website-Editor korrekt angezeigt wird.
 *
 * @package DPSG_Stamm
 * @since   1.1.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">

<!-- wp:group {"style":{"color":{"background":"#003056","text":"#ffffff"},"spacing":{"padding":{"top":"var(--wp--preset--spacing--10)","bottom":"var(--wp--preset--spacing--10)","left":"var(--wp--preset--spacing--40)","right":"var(--wp--preset--spacing--40)"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-text-color has-background" style="background-color:#003056;color:#ffffff;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem">Deutsche Pfadfinder*innenschaft Sankt Georg (DPSG)</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"color":{"background":"#ffffff"},"spacing":{"padding":{"top":"var(--wp--preset--spacing--30)","bottom":"var(--wp--preset--spacing--30)","left":"var(--wp--preset--spacing--40)","right":"var(--wp--preset--spacing--40)"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-background" style="background-color:#ffffff;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">

<!-- wp:site-logo {"width":160,"className":"dpsg-header-logo"} /-->

<?php
// Block-Markup aus festen Werten und einer geprüften Menü-ID, daher ohne Escaping ausgegeben.
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo dpsg_stamm_navigation_block(
	'dpsg_stamm_header_nav_id',
	array(
		'layout'    => array(
			'type'                   => 'flex',
			'setCascadingProperties' => true,
			'justifyContent'         => 'right',
		),
		'style'     => array( 'typography' => array( 'fontWeight' => '700' ) ),
		'textColor' => 'dpsg-blau',
	)
);
?>

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
