<?php
/**
 * Title: Termin-Übersicht
 * Slug: dpsg-stamm/termine
 * Categories: text
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Beispieltermine immer in der Zukunft, damit keine vergangenen Termine erscheinen.
$dpsg_stamm_georg    = dpsg_stamm_next_date( 4, 23 );
$dpsg_stamm_pfingst  = dpsg_stamm_next_date( 6, 13 ); // spätestmöglicher Pfingstsonntag
$dpsg_stamm_sommer   = dpsg_stamm_next_date( 8, 1 );
$dpsg_stamm_rows     = array(
	$dpsg_stamm_georg   => array( wp_date( 'd.m.Y', $dpsg_stamm_georg, new DateTimeZone( 'UTC' ) ), 'Georgslauf & Stammesfest', 'Alle' ),
	$dpsg_stamm_pfingst => array( 'Pfingsten ' . gmdate( 'Y', $dpsg_stamm_pfingst ), 'Pfingstlager in Westernohe', 'Juffis, Pfadis, Rover' ),
	$dpsg_stamm_sommer  => array( wp_date( 'd.m.', $dpsg_stamm_sommer, new DateTimeZone( 'UTC' ) ) . ' - ' . wp_date( 'd.m.Y', $dpsg_stamm_sommer + 13 * DAY_IN_SECONDS, new DateTimeZone( 'UTC' ) ), 'Sommerlager', 'Alle' ),
);
ksort( $dpsg_stamm_rows );
$dpsg_stamm_termine = '';
foreach ( $dpsg_stamm_rows as $dpsg_stamm_row ) {
	$dpsg_stamm_termine .= '<tr><td>' . esc_html( $dpsg_stamm_row[0] ) . '</td><td>' . esc_html( $dpsg_stamm_row[1] ) . '</td><td>' . esc_html( $dpsg_stamm_row[2] ) . '</td></tr>';
}
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
<!-- wp:heading {"textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-dpsg-blau-color has-text-color">Nächste Termine</h2>
<!-- /wp:heading -->
<!-- wp:table {"className":"is-style-stripes"} -->
<figure class="wp-block-table is-style-stripes"><table><thead><tr><th>Datum</th><th>Aktion</th><th>Stufe</th></tr></thead><tbody><?php echo $dpsg_stamm_termine; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oben escaped. ?></tbody></table></figure>
<!-- /wp:table -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem"><em>Alle Angaben ohne Gewähr. Die Anmeldung für Fahrten erfolgt über die Gruppenleitungen.</em></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
