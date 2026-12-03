<?php
/**
 * Title: Startseite DPSG
 * Slug: dpsg-stamm/front-page
 * Categories: featured
 *
 * Seit v1.2.0 kommen Stufen, Gruppenstunden, „Wir gehören dazu“ und Social
 * Media aus dem Einrichtungs-Assistenten (inc/settings.php).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-forest.jpg' ); ?>","minHeight":75,"minHeightUnit":"vh","dimRatio":30,"overlayColor":"dpsg-blau","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:75vh"><span aria-hidden="true" class="wp-block-cover__background has-dpsg-blau-background-color has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-forest.jpg' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:heading {"textAlign":"center","level":1,"style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"5rem","fontWeight":"900"}}} -->
<h1 class="wp-block-heading has-text-align-center has-text-color" style="color:#ffffff;font-size:5rem;font-weight:900">Finde deinen Weg!</h1>
<!-- /wp:heading -->
</div></div>
<!-- /wp:cover -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">

<!-- wp:spacer {"height":"60px"} -->
<div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:heading {"textAlign":"center","className":"is-style-default","style":{"typography":{"fontWeight":"900","fontSize":"2.5rem"}},"textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center is-style-default has-dpsg-blau-color has-text-color" style="font-size:2.5rem;font-weight:900">Pfadfinden bei der DPSG</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.2rem","fontWeight":"700"}},"textColor":"dpsg-blau"} -->
<p class="has-text-align-center has-dpsg-blau-color has-text-color" style="font-size:1.2rem;font-weight:700">Gemeinsam unterwegs für morgen!</p>
<!-- /wp:paragraph -->

<!-- wp:spacer {"height":"80px"} -->
<div style="height:80px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<?php
// Kacheln: die Stufen, die es im Stamm gibt (Einrichtungs-Assistent, Schritt
// „Stufen & Gruppenstunden“), mit Gruppenstunde, dazu immer „Leiter*innen“.
// Ohne Angaben im Assistenten erscheinen alle Stufen wie bis v1.1.5.
$dpsg_stamm_kacheln = array();
foreach ( dpsg_stamm_active_stufen() as $dpsg_stamm_stufe ) {
	$dpsg_stamm_kacheln[] = array(
		'bild'  => $dpsg_stamm_stufe['bild'],
		'titel' => $dpsg_stamm_stufe['titel'],
		'alter' => $dpsg_stamm_stufe['alter'],
		'text'  => $dpsg_stamm_stufe['text'],
		'zeit'  => $dpsg_stamm_stufe['zeit'],
		'link'  => $dpsg_stamm_stufe['link'],
		'url'   => dpsg_stamm_page_url( 'stufen' ),
	);
}
$dpsg_stamm_kacheln[] = array(
	'bild'  => 'placeholder-6.jpg',
	'titel' => 'Leiter*innen',
	'alter' => 'ab 18 Jahren',
	'text'  => 'Ab 18 Jahren kann man Leiter*in in der DPSG werden. Die Leitenden bereiten das Pfadfinden altersgerecht vor.',
	'zeit'  => '',
	'link'  => 'Leiter*in werden',
	'url'   => dpsg_stamm_page_url( 'kontakt' ),
);
// Abstand als ein Wert: Mit getrennten Werten für Zeilen und Spalten rechnet
// WordPress das responsive Raster falsch (nur noch eine Spalte).
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"2em"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide">
<?php foreach ( $dpsg_stamm_kacheln as $dpsg_stamm_kachel ) : ?>
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1.5em"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-bottom:1.5em">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/' . $dpsg_stamm_kachel['bild'] ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h3 class="wp-block-heading has-dpsg-blau-color has-text-color" style="font-size:1.5rem"><?php echo esc_html( $dpsg_stamm_kachel['titel'] ); ?><br><span style="font-size: 1.1rem; font-weight: normal;">(<?php echo esc_html( $dpsg_stamm_kachel['alter'] ); ?>)</span></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem"><?php echo esc_html( $dpsg_stamm_kachel['text'] ); ?></p>
<!-- /wp:paragraph -->
<?php if ( '' !== $dpsg_stamm_kachel['zeit'] ) : ?>
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem"><strong>Gruppenstunde:</strong> <?php echo esc_html( $dpsg_stamm_kachel['zeit'] ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"700"},"color":{"text":"#810a1a"}}} -->
<p style="color:#810a1a;font-size:0.9rem;font-weight:700"><a href="<?php echo esc_url( $dpsg_stamm_kachel['url'] ); ?>" style="color:inherit"><?php echo esc_html( $dpsg_stamm_kachel['link'] ); ?> ➔</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"80px"} -->
<div style="height:80px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var(--wp--preset--spacing--60)","bottom":"var(--wp--preset--spacing--60)"}},"color":{"background":"#f1f1f1"}}} -->
<div class="wp-block-group alignfull has-background" style="background-color:#f1f1f1;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center has-dpsg-blau-color has-text-color">Aktuelle Meldungen</h2>
<!-- /wp:heading -->
<!-- wp:spacer {"height":"20px"} -->
<div style="height:20px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontSize":"1.5rem"}}} /-->
<!-- wp:post-date /-->
<!-- wp:post-excerpt {"moreText":"Weiterlesen ➔"} /-->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
<?php if ( dpsg_stamm_posts_page_url() ) : ?>
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( dpsg_stamm_posts_page_url() ); ?>">Alle Meldungen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<?php endif; ?>
</div>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/footer_background.jpg' ); ?>","minHeight":350,"minHeightUnit":"px","dimRatio":60,"overlayColor":"dpsg-blau","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:350px"><span aria-hidden="true" class="wp-block-cover__background has-dpsg-blau-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/footer_background.jpg' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">

<!-- wp:group {"layout":{"type":"constrained"},"style":{"color":{"text":"#ffffff"},"spacing":{"padding":{"top":"var(--wp--preset--spacing--60)","bottom":"var(--wp--preset--spacing--60)"}}}} -->
<div class="wp-block-group has-text-color" style="color:#ffffff;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","style":{"color":{"text":"#ffffff"}}} -->
<h2 class="wp-block-heading has-text-align-center has-text-color" style="color:#ffffff">Bereits Pfadi und allzeit bereit?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Du willst einfach nur schnell wissen, was bei uns gerade los ist, oder Mitglied werden?</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"style":{"color":{"background":"#810a1a","text":"#ffffff"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-text-color has-background wp-element-button" href="<?php echo esc_url( dpsg_stamm_page_url( 'kontakt' ) ); ?>" style="color:#ffffff;background-color:#810a1a">Mitglied werden</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->

<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var(--wp--preset--spacing--60)","bottom":"var(--wp--preset--spacing--60)"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center has-dpsg-blau-color has-text-color">Komm vorbei!</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Du willst vor Ort in der DPSG aktiv werden? Schreib uns oder besuche unsere Gruppenstunden.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( dpsg_stamm_page_url( 'kontakt' ) ); ?>">Kontakt aufnehmen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"color":{"background":"#f1f1f1"},"spacing":{"padding":{"top":"var(--wp--preset--spacing--60)","bottom":"var(--wp--preset--spacing--60)"}}}} -->
<div class="wp-block-group alignfull has-background" style="background-color:#f1f1f1;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center has-dpsg-blau-color has-text-color" style="font-size:1.5rem">Wir gehören dazu</h2>
<!-- /wp:heading -->
<!-- wp:spacer {"height":"20px"} -->
<div style="height:20px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<?php
foreach ( dpsg_stamm_verbaende() as $dpsg_stamm_verband ) :
	$dpsg_stamm_verband_html = '' !== $dpsg_stamm_verband['url']
		? '<a href="' . esc_url( $dpsg_stamm_verband['url'] ) . '">' . esc_html( $dpsg_stamm_verband['name'] ) . '</a>'
		: esc_html( $dpsg_stamm_verband['name'] );
	?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong><?php echo esc_html( $dpsg_stamm_verband['label'] ); ?></strong><br><?php echo $dpsg_stamm_verband_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oben mit esc_url()/esc_html() gebaut. ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<?php
// Social Media aus dem Einrichtungs-Assistenten; ohne Angaben dort drei
// Beispiel-Links (#) wie bis v1.1.5.
$dpsg_stamm_social = dpsg_stamm_social_links();
if ( $dpsg_stamm_social ) :
	?>
<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var(--wp--preset--spacing--40)","bottom":"var(--wp--preset--spacing--40)"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","iconBackgroundColor":"dpsg-blau","iconBackgroundColorValue":"#003056","layout":{"type":"flex","justifyContent":"center"}} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color">
	<?php
	foreach ( $dpsg_stamm_social as $dpsg_stamm_service => $dpsg_stamm_url ) :
		$dpsg_stamm_link_attrs = array(
			'url'     => '#' === $dpsg_stamm_url ? '#' : esc_url_raw( $dpsg_stamm_url ),
			'service' => $dpsg_stamm_service,
		);
		?>
<!-- wp:social-link <?php echo serialize_block_attributes( $dpsg_stamm_link_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON der Blockattribute, von serialize_block_attributes() maskiert. ?> /-->
	<?php endforeach; ?>
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
<?php endif; ?>
