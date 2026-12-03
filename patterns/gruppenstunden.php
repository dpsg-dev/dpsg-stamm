<?php
/**
 * Title: Gruppenstunden-Übersicht
 * Slug: dpsg-stamm/gruppenstunden
 * Categories: text
 *
 * Tabelle der Gruppenstunden aus dem Einrichtungs-Assistenten (Design →
 * DPSG-Einrichtung, Schritt „Stufen & Gruppenstunden“). Ohne Angaben dort
 * erscheinen Beispielzeiten.
 *
 * @package DPSG_Stamm
 * @since   1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dpsg_stamm_gs_saved = dpsg_stamm_step_saved( 'stufen' );
$dpsg_stamm_gs_rows  = array();
if ( $dpsg_stamm_gs_saved ) {
	foreach ( dpsg_stamm_active_stufen() as $dpsg_stamm_stufe ) {
		$dpsg_stamm_gs_rows[] = array(
			$dpsg_stamm_stufe['name'] . ' (' . $dpsg_stamm_stufe['alter'] . ')',
			'' !== $dpsg_stamm_stufe['zeit'] ? $dpsg_stamm_stufe['zeit'] : 'Bitte bei uns erfragen',
		);
	}
} else {
	$dpsg_stamm_gs_rows = array(
		array( 'Biber (unter 6 Jahre)', 'Samstag, 10:00–11:30 Uhr (alle zwei Wochen)' ),
		array( 'Wölflinge (ab 6 Jahren)', 'Montag, 17:00–18:30 Uhr' ),
		array( 'Jungpfadfinder*innen (ab 9 Jahren)', 'Dienstag, 17:30–19:00 Uhr' ),
		array( 'Pfadfinder*innen (ab 12 Jahren)', 'Mittwoch, 18:00–19:30 Uhr' ),
		array( 'Rover*innen (ab 15 Jahren)', 'Donnerstag, 19:00–21:00 Uhr' ),
	);
}
$dpsg_stamm_gs_ort = $dpsg_stamm_gs_saved ? dpsg_stamm_setting( 'gs_ort' ) : "Pfarrheim St. Georg\nMusterstraße 1\n12345 Musterstadt";
?>
<!-- wp:paragraph -->
<p>Jede Stufe trifft sich einmal pro Woche zur Gruppenstunde. Komm einfach vorbei und mach mit – in den ersten Wochen ganz unverbindlich.</p>
<!-- /wp:paragraph -->

<?php if ( $dpsg_stamm_gs_rows ) : ?>
<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>Stufe</th><th>Gruppenstunde</th></tr></thead><tbody>
<?php foreach ( $dpsg_stamm_gs_rows as $dpsg_stamm_gs_row ) : ?>
<tr><td><?php echo esc_html( $dpsg_stamm_gs_row[0] ); ?></td><td><?php echo esc_html( $dpsg_stamm_gs_row[1] ); ?></td></tr>
<?php endforeach; ?>
</tbody></table></figure>
<!-- /wp:table -->
<?php endif; ?>

<?php if ( '' !== trim( $dpsg_stamm_gs_ort ) ) : ?>
<!-- wp:paragraph -->
<p><strong>Wo?</strong><br><?php echo dpsg_stamm_lines_html( $dpsg_stamm_gs_ort ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Zeilen einzeln mit esc_html() maskiert. ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>

<!-- wp:paragraph -->
<p>In den Ferien finden meist keine Gruppenstunden statt. Fragen? <a href="<?php echo esc_url( dpsg_stamm_page_url( 'kontakt' ) ); ?>">Schreib uns</a>.</p>
<!-- /wp:paragraph -->
