<?php
/**
 * DPSG Stamm Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// 1. STYLES
// ---------------------------------------------------------------------------

function dpsg_stamm_enqueue_styles() {
	wp_enqueue_style(
		'dpsg-stamm-style',
		get_stylesheet_directory_uri() . '/style.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'dpsg_stamm_enqueue_styles' );

function dpsg_stamm_inject_asset_vars() {
	// Das Header-Logo wird hier bewusst NICHT per CSS gesetzt (bis v1.1.2 per
	// "content: url(...)"), denn das hat jedes eigene Logo überdeckt.
	// Siehe dpsg_stamm_logo_home_link().
	//
	// Das Footer-Hintergrundbild kommt seit v1.1.4 aus dem Cover-Block in
	// patterns/footer.php. Die Klasse .dpsg-footer-cover gibt es nur noch in
	// Footern, die vor v1.1.4 im Website-Editor gespeichert wurden.
	$footer_bg = esc_url( get_stylesheet_directory_uri() . '/assets/images/footer_background.jpg' );
	$css = "
		:root {
			--dpsg-footer-bg-url: url('{$footer_bg}');
		}
		.dpsg-footer-cover {
			background-image: var(--dpsg-footer-bg-url) !important;
			background-size: cover;
			background-position: center;
		}
	";
	wp_add_inline_style( 'dpsg-stamm-style', $css );
}
add_action( 'wp_enqueue_scripts', 'dpsg_stamm_inject_asset_vars', 20 );

// ---------------------------------------------------------------------------
// 2. PRIVACY / PERFORMANCE
// ---------------------------------------------------------------------------

function dpsg_stamm_disable_emojis() {
	remove_action( 'wp_head',             'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles',     'print_emoji_styles' );
	remove_action( 'admin_print_styles',  'print_emoji_styles' );
	remove_filter( 'the_content_feed',    'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss',    'wp_staticize_emoji' );
	remove_filter( 'wp_mail',             'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'dpsg_stamm_disable_emojis' );

// ---------------------------------------------------------------------------
// 3. FALLBACK THUMBNAIL
// ---------------------------------------------------------------------------

function dpsg_stamm_fallback_thumbnail( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
	if ( empty( $html ) ) {
		$fallback_url = get_stylesheet_directory_uri() . '/assets/images/hero-forest.jpg';
		$html = '<img src="' . esc_url( $fallback_url ) . '" alt="" width="1200" height="675" style="aspect-ratio:16/9;object-fit:cover;" />';
	}
	return $html;
}
add_filter( 'post_thumbnail_html', 'dpsg_stamm_fallback_thumbnail', 10, 5 );

// ---------------------------------------------------------------------------
// 4. NAVIGATIONEN IN HEADER UND FOOTER
// ---------------------------------------------------------------------------

/**
 * ID eines beim Setup angelegten Menüs, sofern es noch veröffentlicht ist.
 *
 * @param  string $option  Name der Option (dpsg_stamm_header_nav_id / _footer_nav_id).
 * @return int             Menü-ID oder 0.
 */
function dpsg_stamm_valid_nav_id( $option ) {
	$id = (int) get_option( $option, 0 );
	if ( $id && 'wp_navigation' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	return 0;
}

/**
 * Block-Markup eines Navigationsblocks für patterns/header.php und footer.php.
 *
 * Bis v1.1.3 wurde die Menü-ID per admin_init in parts/header.html und
 * parts/footer.html geschrieben. Jedes Theme-Update hat das überschrieben, und
 * bis zum nächsten Backend-Aufruf zeigte der Header das Footer-Menü. Seit
 * v1.1.4 setzen die Patterns die ID bei jedem Aufruf aus der Option.
 * Ohne gültiges Menü bleibt "ref" weg und WordPress nutzt sein Fallback-Menü.
 *
 * @param  string $option  Option mit der Menü-ID.
 * @param  array  $attrs   Weitere Block-Attribute.
 * @return string          Block-Kommentar <!-- wp:navigation {...} /-->.
 */
function dpsg_stamm_navigation_block( $option, array $attrs ) {
	$ref = dpsg_stamm_valid_nav_id( $option );
	if ( $ref ) {
		$attrs = array( 'ref' => $ref ) + $attrs;
	}
	return '<!-- wp:navigation ' . serialize_block_attributes( $attrs ) . ' /-->';
}

/**
 * Menüpunkte, die auf eine Seite verweisen, immer mit der aktuellen Adresse
 * dieser Seite ausgeben.
 *
 * WordPress speichert im Menüpunkt die URL zum Zeitpunkt des Anlegens und gibt
 * genau diese aus. Nach einem Umzug von einer Test- auf die Live-Domain oder
 * nach einer Slug-Änderung zeigen die Links sonst ins Leere. Gilt für alle
 * Menüpunkte mit Seiten- oder Beitragsbezug (kind "post-type"), auch für
 * selbst angelegte. Nicht veröffentlichte Ziele bleiben unverändert.
 *
 * @param  string $content  Gerendertes HTML des Menüpunkts.
 * @param  array  $block    Geparster Block.
 * @return string
 */
function dpsg_stamm_nav_link_current_url( $content, $block ) {
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$id    = isset( $attrs['id'] ) ? (int) $attrs['id'] : 0;
	if ( ! $id || ! isset( $attrs['kind'] ) || 'post-type' !== $attrs['kind'] || 'publish' !== get_post_status( $id ) ) {
		return $content;
	}

	$url = get_permalink( $id );
	if ( ! $url ) {
		return $content;
	}

	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( 'a' ) && null !== $tags->get_attribute( 'href' ) ) {
		$tags->set_attribute( 'href', $url );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'dpsg_stamm_nav_link_current_url', 10, 2 );
add_filter( 'render_block_core/navigation-submenu', 'dpsg_stamm_nav_link_current_url', 10, 2 );

// ---------------------------------------------------------------------------
// 5. SETUP: PAGES, POSTS, NAVIGATIONS
// ---------------------------------------------------------------------------

function dpsg_stamm_setup_default_pages() {

	$author = get_current_user_id();

	$pages = array(
		'impressum' => array(
			'title'  => 'Impressum',
			'status' => 'draft',
			'content' =>
				'<!-- wp:paragraph {"style":{"color":{"background":"#ffcccc"}},"fontSize":"large"} -->'
				. '<p class="has-background has-large-font-size" style="background-color:#ffcccc">'
				. '<strong>ACHTUNG: Dies ist ein Platzhalter-Impressum. Bitte tragen Sie hier unverzüglich die korrekten Daten Ihres DPSG Stammes, Diözese oder e.V. ein.</strong>'
				. '</p><!-- /wp:paragraph -->'
				. '<!-- wp:paragraph --><p>DPSG Stamm Musterstadt<br>Musterstraße 1<br>12345 Musterstadt</p><!-- /wp:paragraph -->'
				. '<!-- wp:paragraph --><p><strong>Vertreten durch:</strong><br>Vorstand: Max Mustermann, Maria Musterfrau</p><!-- /wp:paragraph -->'
				. '<!-- wp:paragraph --><p><strong>Kontakt:</strong><br>Telefon: +49 (0) 123 44 55 66<br>E-Mail: info@dpsg-musterstadt.de</p><!-- /wp:paragraph -->'
				. '<!-- wp:paragraph --><p><strong>Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV:</strong><br>Max Mustermann<br>Musterstraße 1<br>12345 Musterstadt</p><!-- /wp:paragraph -->',
		),
		'datenschutz' => array(
			'title'  => 'Datenschutzerklärung',
			'status' => 'draft',
			'content' =>
				'<!-- wp:paragraph {"style":{"color":{"background":"#ffcccc"}},"fontSize":"large"} -->'
				. '<p class="has-background has-large-font-size" style="background-color:#ffcccc">'
				. '<strong>ACHTUNG: Diese Datenschutzerklärung ist ein Muster und muss individuell angepasst werden.</strong>'
				. '</p><!-- /wp:paragraph -->'
				. '<!-- wp:paragraph --><p>Die Nutzung unserer Webseite ist in der Regel ohne Angabe personenbezogener Daten möglich.</p><!-- /wp:paragraph -->',
		),
		'startseite' => array(
			'title'    => 'Startseite',
			'status'   => 'publish',
			'template' => 'dpsg-startseite',
			'content'  => '<!-- wp:pattern {"slug":"dpsg-stamm/front-page"} /-->',
		),
		'unser-stamm' => array(
			'title'  => 'Unser Stamm',
			'status' => 'publish',
			'content' =>
				'<!-- wp:paragraph --><p>Wir sind der DPSG Stamm Musterstadt.</p><!-- /wp:paragraph -->'
				. '<!-- wp:spacer {"height":"40px"} --><div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
				. '<!-- wp:pattern {"slug":"dpsg-stamm/leitungsteam"} /-->'
				. '<!-- wp:spacer {"height":"40px"} --><div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
				. '<!-- wp:pattern {"slug":"dpsg-stamm/termine"} /-->'
				. '<!-- wp:spacer {"height":"40px"} --><div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
				. '<!-- wp:pattern {"slug":"dpsg-stamm/faq"} /-->'
				. '<!-- wp:spacer {"height":"40px"} --><div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
				. '<!-- wp:pattern {"slug":"dpsg-stamm/downloads"} /-->'
				. '<!-- wp:spacer {"height":"40px"} --><div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
				. '<!-- wp:pattern {"slug":"dpsg-stamm/praevention"} /-->',
		),
		'stufen' => array(
			'title'  => 'Die Stufen',
			'status' => 'publish',
			'content' => '<!-- wp:paragraph --><p>Die DPSG teilt sich in verschiedene Altersstufen auf.</p><!-- /wp:paragraph -->',
		),
		'gruppenstunden' => array(
			'title'  => 'Gruppenstunden',
			'status' => 'publish',
			'content' => '<!-- wp:paragraph --><p>Übersicht aller wöchentlichen Gruppenstunden.</p><!-- /wp:paragraph -->',
		),
		'kontakt' => array(
			'title'  => 'Kontakt & Mitmachen',
			'status' => 'publish',
			'content' => '<!-- wp:paragraph --><p>Du hast Lust Pfadfinder zu werden? Melde dich bei uns!</p><!-- /wp:paragraph -->',
		),
	);

	$page_ids = array();

	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
		} else {
			$id = wp_insert_post( array(
				'post_type'    => 'page',
				'post_name'    => $slug,
				'post_title'   => $data['title'],
				'post_content' => wp_slash( $data['content'] ),
				'post_status'  => $data['status'],
				'post_author'  => $author,
			) );
			if ( $id && ! is_wp_error( $id ) ) {
				$page_ids[ $slug ] = $id;
				if ( ! empty( $data['template'] ) ) {
					update_post_meta( $id, '_wp_page_template', $data['template'] );
				}
			}
		}
	}

	$startseite_id = $page_ids['startseite'] ?? 0;
	if ( $startseite_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $startseite_id );
	}

	// Demo Posts.
	$posts = array(
		'sommerlager-anmeldung'   => 'Anmeldung fürs Sommerlager gestartet!',
		'stammesversammlung-2026' => 'Ergebnisse der Stammesversammlung',
	);
	foreach ( $posts as $slug => $title ) {
		if ( ! get_page_by_path( $slug, OBJECT, 'post' ) ) {
			wp_insert_post( array(
				'post_type'      => 'post',
				'post_name'      => $slug,
				'post_title'     => $title,
				'post_content'   => '<!-- wp:paragraph --><p>Beispielinhalt – bitte ersetzen.</p><!-- /wp:paragraph -->',
				'post_status'    => 'publish',
				'post_author'    => $author,
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			) );
		}
	}

	// Navigationen anlegen und ihre IDs speichern (siehe patterns/header.php).
	dpsg_stamm_create_navigations( $page_ids );
}

/**
 * Menüpunkt als Block-Markup. Existiert die Seite, wird sie als Seitenlink
 * (id + kind "post-type") angelegt, sonst als einfacher Link.
 *
 * @param  string $label     Beschriftung.
 * @param  string $slug      Slug der Zielseite.
 * @param  array  $page_ids  Slug => Seiten-ID.
 * @return string
 */
function dpsg_stamm_nav_link( $label, $slug, array $page_ids ) {
	$attrs = array( 'label' => $label );
	if ( ! empty( $page_ids[ $slug ] ) ) {
		$attrs['type'] = 'page';
		$attrs['id']   = (int) $page_ids[ $slug ];
		$attrs['url']  = get_permalink( $page_ids[ $slug ] );
		$attrs['kind'] = 'post-type';
	} else {
		$attrs['url']  = 'startseite' === $slug ? home_url( '/' ) : home_url( '/' . $slug . '/' );
		$attrs['kind'] = 'custom';
	}
	return '<!-- wp:navigation-link ' . serialize_block_attributes( $attrs ) . ' /-->';
}

function dpsg_stamm_create_navigations( array $page_ids ) {
	$header_content =
		dpsg_stamm_nav_link( 'Startseite', 'startseite', $page_ids )
		. dpsg_stamm_nav_link( 'Unser Stamm', 'unser-stamm', $page_ids )
		. dpsg_stamm_nav_link( 'Die Stufen', 'stufen', $page_ids )
		. dpsg_stamm_nav_link( 'Gruppenstunden', 'gruppenstunden', $page_ids )
		. dpsg_stamm_nav_link( 'Kontakt', 'kontakt', $page_ids );

	$footer_content =
		dpsg_stamm_nav_link( 'Impressum', 'impressum', $page_ids )
		. dpsg_stamm_nav_link( 'Datenschutz', 'datenschutz', $page_ids );

	$header_id = dpsg_stamm_upsert_navigation( 'DPSG Hauptnavigation',   $header_content );
	$footer_id = dpsg_stamm_upsert_navigation( 'DPSG Footer Navigation', $footer_content );

	// Die Patterns in patterns/header.php und footer.php lesen diese IDs.
	if ( $header_id ) {
		update_option( 'dpsg_stamm_header_nav_id', $header_id );
	}
	if ( $footer_id ) {
		update_option( 'dpsg_stamm_footer_nav_id', $footer_id );
	}
}

function dpsg_stamm_upsert_navigation( $title, $content ) {
	$existing = get_posts( array(
		'post_type'      => 'wp_navigation',
		'post_status'    => 'publish',
		'title'          => $title,
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );

	if ( ! empty( $existing ) ) {
		wp_update_post( array( 'ID' => $existing[0], 'post_content' => wp_slash( $content ) ) );
		return $existing[0];
	}

	$id = wp_insert_post( array(
		'post_type'    => 'wp_navigation',
		'post_title'   => $title,
		'post_content' => wp_slash( $content ),
		'post_status'  => 'publish',
	) );

	return ( $id && ! is_wp_error( $id ) ) ? $id : false;
}

// ---------------------------------------------------------------------------
// 6. SETUP FLOW
// ---------------------------------------------------------------------------

function dpsg_stamm_on_activation() {
	update_option( 'dpsg_stamm_needs_setup', true );
}
add_action( 'after_switch_theme', 'dpsg_stamm_on_activation' );

function dpsg_stamm_capture_setup_action() {
	if ( ! current_user_can( 'manage_options' ) || ! isset( $_GET['dpsg_setup'] ) ) {
		return;
	}
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( $_GET['_wpnonce'], 'dpsg_setup_action' ) ) {
		wp_die( esc_html__( 'Sicherheitsprüfung fehlgeschlagen. Bitte lade die Seite neu und versuche es erneut.', 'dpsg-stamm' ) );
	}
	if ( $_GET['dpsg_setup'] === 'install' ) {
		dpsg_stamm_setup_default_pages();
		delete_option( 'dpsg_stamm_needs_setup' );
		wp_redirect( admin_url( 'index.php?dpsg_setup_complete=1' ) );
		exit;
	} elseif ( $_GET['dpsg_setup'] === 'skip' ) {
		delete_option( 'dpsg_stamm_needs_setup' );
		wp_redirect( admin_url( 'index.php' ) );
		exit;
	}
}
add_action( 'admin_init', 'dpsg_stamm_capture_setup_action' );

function dpsg_stamm_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( get_option( 'dpsg_stamm_needs_setup' ) ) {
		$install_url = esc_url( wp_nonce_url( admin_url( '?dpsg_setup=install' ), 'dpsg_setup_action' ) );
		$skip_url    = esc_url( wp_nonce_url( admin_url( '?dpsg_setup=skip' ),    'dpsg_setup_action' ) );
		?>
		<div class="notice notice-info" style="border-left-color:#003056;">
			<p><strong>DPSG Stamm Theme aktiviert! ⚜️</strong></p>
			<p>Möchtest du, dass das Theme automatisch Seiten, Navigationen und Demo-Beiträge anlegt?</p>
			<p>
				<a href="<?php echo $install_url; ?>" class="button button-primary" style="background:#810a1a;border-color:#5e0713;color:white;">Ja, Beispielinhalte &amp; Navigationen generieren</a>
				<a href="<?php echo $skip_url; ?>" class="button button-secondary">Nein danke, ich starte leer</a>
			</p>
		</div>
		<?php
	}
	if ( isset( $_GET['dpsg_setup_complete'] ) ) {
		?>
		<div class="notice notice-success is-dismissible">
			<p><strong>Beispielinhalte &amp; Navigationen wurden erfolgreich generiert!</strong> Bitte befülle Impressum und Datenschutzerklärung mit echten Daten, bevor du live gehst.</p>
		</div>
		<?php
	}
}
add_action( 'admin_notices', 'dpsg_stamm_admin_notice' );

// ---------------------------------------------------------------------------
// 7. MIGRATION (v1.1.2): STARTSEITE ZEIGT DEN SEITENINHALT
// ---------------------------------------------------------------------------

/**
 * Bis v1.1.1 hat templates/front-page.html immer das Beispiel-Pattern
 * ausgegeben, sodass Änderungen an der Startseite nie sichtbar wurden.
 * Seit v1.1.2 zeigt die Startseite den Inhalt der Seite, die unter
 * „Einstellungen → Lesen“ gewählt ist.
 *
 * Damit bestehende Installationen optisch gleich bleiben (volle Breite,
 * kein Seitentitel), bekommt die aktuelle Startseite einmalig das Template
 * „dpsg-startseite“ – aber nur die vom Setup angelegte Seite „startseite“ und
 * nur, wenn dort noch kein Template gewählt ist. (Bis v1.1.3 traf das jede
 * Startseite, auch eine eigene auf einer bestehenden Website.)
 */
function dpsg_stamm_migrate_front_page_template() {
	if ( (int) get_option( 'dpsg_stamm_migration_version', 0 ) >= 1 ) {
		return;
	}

	if ( 'page' === get_option( 'show_on_front' ) ) {
		$front_id = (int) get_option( 'page_on_front' );
		if ( $front_id && 'page' === get_post_type( $front_id ) && 'startseite' === get_post_field( 'post_name', $front_id ) ) {
			$template = get_post_meta( $front_id, '_wp_page_template', true );
			if ( empty( $template ) || 'default' === $template ) {
				update_post_meta( $front_id, '_wp_page_template', 'dpsg-startseite' );
			}
		}
	}

	update_option( 'dpsg_stamm_migration_version', 1 );
}
add_action( 'init', 'dpsg_stamm_migrate_front_page_template' );

/**
 * URL des mitgelieferten DPSG-Logos.
 *
 * @return string
 */
function dpsg_stamm_default_logo_url() {
	return get_stylesheet_directory_uri() . '/assets/images/logo.svg';
}

/**
 * Prüft, ob ein src auf das mitgelieferte Platzhalter-Logo zeigt: den
 * relativen Pfad aus parts/header.html oder die Datei im Theme-Ordner.
 * Ein im Editor ausgewähltes Bild aus der Mediathek ist kein Platzhalter.
 *
 * @param  string $src  Wert des src-Attributs.
 * @return bool
 */
function dpsg_stamm_is_default_logo_src( $src ) {
	$path = (string) wp_parse_url( html_entity_decode( $src, ENT_QUOTES | ENT_HTML5 ), PHP_URL_PATH );
	return (bool) preg_match( '#(^|/themes/[^/]+/)assets/images/logo\.svg$#', $path );
}

/**
 * ID des Website-Logos, das im Website-Editor (Titel, Untertitel, Logo, Icon)
 * oder per Website-Logo-Block gesetzt wurde. 0, wenn keins gesetzt ist.
 *
 * @return int
 */
function dpsg_stamm_custom_logo_id() {
	$id = (int) get_option( 'site_logo' );
	if ( ! $id ) {
		$id = (int) get_theme_mod( 'custom_logo' );
	}
	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/**
 * Header-Logo seit v1.1.4: Website-Logo-Block in patterns/header.php.
 *
 * Der Block zeigt das Website-Logo (Website-Editor → Informationen bzw.
 * „Ersetzen“ am Logo im Header). Ist keins gesetzt, gibt WordPress nichts aus;
 * dann erscheint hier das mitgelieferte DPSG-Logo.
 *
 * @param  string $content  Gerendertes HTML des Blocks.
 * @param  array  $block    Geparster Block.
 * @return string
 */
function dpsg_stamm_site_logo_fallback( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( '' !== trim( $content ) || false === strpos( $class, 'dpsg-header-logo' ) ) {
		return $content;
	}

	// Seitenverhältnis von assets/images/logo.svg (viewBox 363 × 144).
	$width  = ! empty( $block['attrs']['width'] ) ? (int) $block['attrs']['width'] : 160;
	$height = (int) round( $width * 144 / 363 );

	return sprintf(
		'<div class="wp-block-site-logo %1$s"><a href="%2$s" class="custom-logo-link" rel="home"><img src="%3$s" class="custom-logo" alt="%4$s" width="%5$d" height="%6$d" decoding="async" /></a></div>',
		esc_attr( $class ),
		esc_url( home_url( '/' ) ),
		esc_url( dpsg_stamm_default_logo_url() ),
		esc_attr( get_bloginfo( 'name' ) ),
		$width,
		$height
	);
}
add_filter( 'render_block_core/site-logo', 'dpsg_stamm_site_logo_fallback', 10, 2 );

/**
 * Header-Logo bis v1.1.3 (Bild-Block): richtige Bild-URL, Link und Alt-Text setzen.
 *
 * Gilt nur noch für Header, die vor v1.1.4 im Website-Editor gespeichert
 * wurden und deshalb noch den Bild-Block mit der Klasse dpsg-header-logo
 * enthalten.
 *
 * parts/header.html enthält src="assets/images/logo.svg" als Platzhalter. Ohne
 * Korrektur würde der relative Pfad zu einem 404 führen. Dieser Filter
 * ersetzt NUR diesen Platzhalter:
 *  - durch das Website-Logo, wenn eins gesetzt ist,
 *  - sonst durch das mitgelieferte DPSG-Logo.
 * Wurde im Header ein eigenes Bild ausgewählt, bleibt es unverändert.
 *
 * Eigene Logos gehören in die Mediathek, nicht in den Theme-Ordner: Der wird
 * bei jedem Update komplett ersetzt.
 */
function dpsg_stamm_logo_home_link( $content, $parsed_block ) {
	if (
		$parsed_block['blockName'] !== 'core/image' ||
		empty( $parsed_block['attrs']['className'] ) ||
		strpos( $parsed_block['attrs']['className'], 'dpsg-header-logo' ) === false
	) {
		return $content;
	}

	// src: nur den Platzhalter ersetzen.
	if ( preg_match( '/ src="([^"]*)"/', $content, $match ) && dpsg_stamm_is_default_logo_src( $match[1] ) ) {
		$logo_url = dpsg_stamm_default_logo_url();
		$logo_id  = dpsg_stamm_custom_logo_id();
		if ( $logo_id ) {
			$custom_url = wp_get_attachment_image_url( $logo_id, 'full' );
			if ( $custom_url ) {
				$logo_url = $custom_url;
			}
		}
		$content = str_replace( $match[0], ' src="' . esc_url( $logo_url ) . '"', $content );
	}

	// href: der Standard-Link "/" passt nicht bei Installationen in einem Unterordner.
	$content = str_replace( '<a href="/"', '<a href="' . esc_url( home_url( '/' ) ) . '"', $content );

	// alt: Standardtext oder leeren Alt-Text durch den Website-Namen ersetzen.
	// Ein selbst vergebener Alt-Text bleibt erhalten.
	$site_name = esc_attr( get_bloginfo( 'name' ) );
	$content   = preg_replace_callback(
		'/ alt="(DPSG Logo)?"/',
		function () use ( $site_name ) {
			return ' alt="' . $site_name . '"';
		},
		$content,
		1
	);

	return $content;
}
add_filter( 'render_block', 'dpsg_stamm_logo_home_link', 10, 2 );

/**
 * Favicon: DPSG-Lilie (assets/images/favicon.png) als Site-Icon verwenden,
 * solange kein individuelles Favicon unter Einstellungen → Allgemein gesetzt ist.
 */
function dpsg_stamm_favicon_fallback() {
	if ( ! has_site_icon() ) {
		$favicon_url = esc_url( get_stylesheet_directory_uri() . '/assets/images/favicon.png' );
		echo '<link rel="icon" type="image/png" href="' . $favicon_url . '">' . "\n";
	}
}
add_action( 'wp_head', 'dpsg_stamm_favicon_fallback' );

// ---------------------------------------------------------------------------
// UPDATE-CHECKER (v1.1.0+)
// ---------------------------------------------------------------------------
require_once get_stylesheet_directory() . '/inc/class-dpsg-stamm-update-checker.php';
