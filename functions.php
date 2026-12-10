<?php
/**
 * DPSG Stamm Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Einrichtungs-Assistent (seit v1.2.0): Angaben, Seiteninhalte, Admin-Seite.
require_once __DIR__ . '/inc/settings.php';
require_once __DIR__ . '/inc/setup-content.php';
require_once __DIR__ . '/inc/setup-wizard.php';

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

/**
 * style.css auch im Website- und Block-Editor laden, damit Logo-Größe und
 * Navigation dort genauso aussehen wie im Frontend.
 */
function dpsg_stamm_editor_styles() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'dpsg_stamm_editor_styles' );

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

/**
 * Platzhalterbild für Beiträge ohne Beitragsbild (z. B. „Aktuelles“ auf der
 * Startseite).
 *
 * Übernimmt die Attribute, die WordPress übergibt. Ist das Bild verlinkt,
 * setzt der Beitragsbild-Block den Beitragstitel als Alt-Text; ohne ihn hätte
 * der Link keinen zugänglichen Namen (bis v1.1.4 war alt immer leer).
 * Gilt nur für Beiträge, nicht für Seiten oder andere Inhaltstypen.
 *
 * @param  string       $html               Bisheriges HTML (leer ohne Beitragsbild).
 * @param  int          $post_id            Beitrags-ID.
 * @param  int          $post_thumbnail_id  Bild-ID.
 * @param  string|int[] $size               Bildgröße.
 * @param  string|array $attr               Attribute von WordPress.
 * @return string
 */
function dpsg_stamm_fallback_thumbnail( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
	if ( ! empty( $html ) || 'post' !== get_post_type( $post_id ) ) {
		return $html;
	}

	$attr = wp_parse_args(
		$attr,
		array(
			'alt'   => '',
			'style' => 'aspect-ratio:16/9;object-fit:cover;',
		)
	);
	// Diese Werte bestimmt das Platzhalterbild selbst.
	unset( $attr['src'], $attr['srcset'], $attr['sizes'], $attr['width'], $attr['height'] );

	$html = '<img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-forest.jpg' ) . '" width="1200" height="675"';
	foreach ( $attr as $name => $value ) {
		if ( is_scalar( $value ) && preg_match( '/^[a-z][a-z0-9_-]*$/i', (string) $name ) ) {
			$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}
	}
	return $html . ' />';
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

/**
 * Setup-Assistent: Beispielseiten, Demo-Beiträge und Menüs anlegen.
 *
 * Seit v1.1.5 schonend und wiederholbar:
 *  - Vorhandene Seiten, Beiträge und Menüs (gleicher Slug bzw. Titel) bleiben
 *    unverändert. Bis v1.1.4 wurden vorhandene Menüs überschrieben.
 *  - Eine bereits eingestellte, veröffentlichte Startseite bleibt Startseite.
 *  - Angelegte Inhalte bekommen das Post-Meta _dpsg_stamm_demo.
 *  - Fehler werden gesammelt und im Backend angezeigt.
 *
 * Seit v1.2.0 übernehmen Impressum, Kontakt und Gruppenstunden die Angaben aus
 * dem Einrichtungs-Assistenten. Vorhandene Seiten werden nur aktualisiert,
 * solange sie unverändert sind (siehe inc/setup-content.php).
 *
 * @return array{created: string[], existing: string[], updated: string[], kept_modified: string[], errors: string[], front_kept: string, front_skipped: bool}
 */
function dpsg_stamm_setup_default_pages() {

	$author = get_current_user_id();
	$result = array(
		'created'       => array(),
		'existing'      => array(),
		'updated'       => array(),
		'kept_modified' => array(),
		'errors'        => array(),
		'front_kept'    => '',
		'front_skipped' => false,
	);

	$pages = array(
		// Inhalt aus den Angaben des Assistenten, siehe dpsg_stamm_page_content().
		'impressum' => array(
			'title'     => 'Impressum',
			'status'    => 'draft',
			'generated' => true,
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
			'title'     => 'Gruppenstunden',
			'status'    => 'publish',
			'generated' => true,
		),
		// Beitragsseite (Einstellungen → Lesen); der Inhalt bleibt leer, WordPress
		// zeigt hier die Beitragsliste aus templates/home.html.
		'aktuelles' => array(
			'title'   => 'Aktuelles',
			'status'  => 'publish',
			'content' => '',
		),
		// Kommt zuletzt: Das Kontaktformular verlinkt die Datenschutzerklärung.
		'kontakt' => array(
			'title'     => 'Kontakt & Mitmachen',
			'status'    => 'publish',
			'generated' => true,
		),
	);

	$page_ids = array();

	// Ist schon eine Beitragsseite eingestellt, wird sie verwendet und keine
	// Seite „Aktuelles“ angelegt.
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page && 'publish' === get_post_status( $posts_page ) ) {
		unset( $pages['aktuelles'] );
		$page_ids['aktuelles'] = $posts_page;
		$result['existing'][]  = 'Beitragsseite „' . get_the_title( $posts_page ) . '“';
	} else {
		$posts_page = 0;
	}

	foreach ( $pages as $slug => $data ) {
		$generated = ! empty( $data['generated'] );
		$existing  = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			// Unveränderte Beispielseiten bekommen die Angaben aus dem Assistenten.
			if ( ! $generated || ! dpsg_stamm_refresh_page( $existing->ID, $slug, $result ) ) {
				$result['existing'][] = 'Seite „' . $existing->post_title . '“';
			}
			continue;
		}

		$content = $generated ? dpsg_stamm_page_content( $slug, $result ) : $data['content'];
		$id      = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_name'    => $slug,
				'post_title'   => $data['title'],
				'post_content' => wp_slash( $content ),
				'post_status'  => $data['status'],
				'post_author'  => $author,
				'meta_input'   => array( '_dpsg_stamm_demo' => 1 ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$result['errors'][] = 'Seite „' . $data['title'] . '“: ' . $id->get_error_message();
			continue;
		}

		$page_ids[ $slug ]   = $id;
		$result['created'][] = 'Seite „' . $data['title'] . '“';
		if ( $generated ) {
			dpsg_stamm_store_content_hash( $id, $content );
		}
		if ( ! empty( $data['template'] ) ) {
			update_post_meta( $id, '_wp_page_template', $data['template'] );
		}
	}

	// Kontaktformular auch dann anlegen bzw. den Empfänger nachziehen, wenn die
	// Kontaktseite selbst bearbeitet wurde (sonst ginge Post an die alte Adresse).
	dpsg_stamm_contact_form( $result );

	// Startseite nur setzen, wenn noch keine veröffentlichte Seite als
	// Startseite eingestellt ist (z. B. bei einer bestehenden Website).
	$startseite_id = $page_ids['startseite'] ?? 0;
	$current_front = (int) get_option( 'page_on_front' );
	$has_front     = 'page' === get_option( 'show_on_front' ) && $current_front && 'publish' === get_post_status( $current_front );
	if ( $has_front && $current_front !== $startseite_id ) {
		$result['front_kept'] = get_the_title( $current_front );
	} elseif ( $startseite_id && 'publish' === get_post_status( $startseite_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $startseite_id );
	} elseif ( $startseite_id ) {
		// Eine vorhandene, nicht veröffentlichte Seite „startseite“ (z. B. Entwurf)
		// wird nicht als öffentliche Startseite eingestellt.
		$result['front_skipped'] = true;
	}

	// Beitragsseite nur setzen, wenn noch keine eingestellt ist und die Seite
	// „Aktuelles“ vom Setup stammt. Eine eigene Seite mit diesem Slug zeigt
	// sonst plötzlich Beiträge statt ihres Inhalts.
	$aktuelles_id = $page_ids['aktuelles'] ?? 0;
	if (
		! $posts_page
		&& $aktuelles_id
		&& 'publish' === get_post_status( $aktuelles_id )
		&& (int) get_option( 'page_on_front' ) !== $aktuelles_id
		&& get_post_meta( $aktuelles_id, '_dpsg_stamm_demo', true )
	) {
		update_option( 'page_for_posts', $aktuelles_id );
	}

	// Demo Posts.
	$posts = array(
		'sommerlager-anmeldung'   => 'Anmeldung fürs Sommerlager gestartet!',
		'stammesversammlung-2026' => 'Ergebnisse der Stammesversammlung',
	);
	foreach ( $posts as $slug => $title ) {
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			$result['existing'][] = 'Beitrag „' . $title . '“';
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'      => 'post',
				'post_name'      => $slug,
				'post_title'     => $title,
				'post_content'   => '<!-- wp:paragraph --><p>Beispielinhalt – bitte ersetzen.</p><!-- /wp:paragraph -->',
				'post_status'    => 'publish',
				'post_author'    => $author,
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
				'meta_input'     => array( '_dpsg_stamm_demo' => 1 ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$result['errors'][] = 'Beitrag „' . $title . '“: ' . $id->get_error_message();
		} else {
			$result['created'][] = 'Beitrag „' . $title . '“';
		}
	}

	// Navigationen anlegen und ihre IDs speichern (siehe patterns/header.php).
	dpsg_stamm_create_navigations( $page_ids, $result );

	if ( empty( $result['errors'] ) ) {
		update_option( 'dpsg_stamm_setup_done', wp_get_theme()->get( 'Version' ) );
	}
	return $result;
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

/**
 * Menüs „DPSG Hauptnavigation“ und „DPSG Footer Navigation“ anlegen, falls es
 * sie noch nicht gibt, und ihre IDs für die Header-/Footer-Patterns speichern.
 *
 * Der Menüpunkt „Startseite“ ist ein Startseiten-Link (core/home-link): Er
 * zeigt immer auf die aktuelle Startseite, auch wenn die Seite „Startseite“
 * gelöscht und neu angelegt wird.
 *
 * @param array $page_ids  Slug => Seiten-ID.
 * @param array $result    Ergebnis des Setups (wird ergänzt).
 */
function dpsg_stamm_create_navigations( array $page_ids, array &$result ) {
	$header_content =
		'<!-- wp:home-link {"label":"Startseite"} /-->'
		. dpsg_stamm_nav_link( 'Unser Stamm', 'unser-stamm', $page_ids )
		. dpsg_stamm_nav_link( 'Die Stufen', 'stufen', $page_ids )
		. dpsg_stamm_nav_link( 'Gruppenstunden', 'gruppenstunden', $page_ids )
		. dpsg_stamm_nav_link( 'Aktuelles', 'aktuelles', $page_ids )
		. dpsg_stamm_nav_link( 'Kontakt', 'kontakt', $page_ids );

	$footer_content =
		dpsg_stamm_nav_link( 'Impressum', 'impressum', $page_ids )
		. dpsg_stamm_nav_link( 'Datenschutz', 'datenschutz', $page_ids );

	$header_id = dpsg_stamm_ensure_navigation( 'DPSG Hauptnavigation', $header_content, $result );
	$footer_id = dpsg_stamm_ensure_navigation( 'DPSG Footer Navigation', $footer_content, $result );

	// Die Patterns in patterns/header.php und footer.php lesen diese IDs.
	if ( $header_id ) {
		update_option( 'dpsg_stamm_header_nav_id', $header_id );
	}
	if ( $footer_id ) {
		update_option( 'dpsg_stamm_footer_nav_id', $footer_id );
	}
}

/**
 * Menü mit diesem Titel zurückgeben oder neu anlegen. Ein vorhandenes Menü
 * bleibt unverändert (bis v1.1.4 wurde es überschrieben).
 *
 * @param  string $title    Titel des Menüs.
 * @param  string $content  Block-Markup der Menüpunkte.
 * @param  array  $result   Ergebnis des Setups (wird ergänzt).
 * @return int|false        Menü-ID.
 */
function dpsg_stamm_ensure_navigation( $title, $content, array &$result ) {
	$existing = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'post_status'    => 'publish',
			'title'          => $title,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		$result['existing'][] = 'Menü „' . $title . '“';
		return (int) $existing[0];
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_title'   => $title,
			'post_content' => wp_slash( $content ),
			'post_status'  => 'publish',
			'meta_input'   => array( '_dpsg_stamm_demo' => 1 ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		$result['errors'][] = 'Menü „' . $title . '“: ' . $id->get_error_message();
		return false;
	}

	$result['created'][] = 'Menü „' . $title . '“';
	return $id;
}

// ---------------------------------------------------------------------------
// 6. SETUP FLOW
// ---------------------------------------------------------------------------

/**
 * Nach der Aktivierung den Setup-Hinweis anzeigen – aber nur, solange das
 * Setup noch nie erfolgreich gelaufen ist. Danach lässt es sich jederzeit
 * unter Design → DPSG-Einrichtung erneut ausführen.
 */
function dpsg_stamm_on_activation() {
	if ( ! get_option( 'dpsg_stamm_setup_done' ) ) {
		update_option( 'dpsg_stamm_needs_setup', true );
	}
}
add_action( 'after_switch_theme', 'dpsg_stamm_on_activation' );

function dpsg_stamm_capture_setup_action() {
	if ( ! current_user_can( 'manage_options' ) || ! isset( $_GET['dpsg_setup'] ) ) {
		return;
	}
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_GET['_wpnonce'] ) ), 'dpsg_setup_action' ) ) {
		wp_die( esc_html__( 'Sicherheitsprüfung fehlgeschlagen. Bitte lade die Seite neu und versuche es erneut.', 'dpsg-stamm' ), '', array( 'response' => 403 ) );
	}
	if ( 'install' === $_GET['dpsg_setup'] ) {
		$result = dpsg_stamm_setup_default_pages();
		set_transient( 'dpsg_stamm_setup_result_' . get_current_user_id(), $result, 10 * MINUTE_IN_SECONDS );
		delete_option( 'dpsg_stamm_needs_setup' );
		wp_safe_redirect( dpsg_stamm_wizard_url( 'fertig', array( 'dpsg_setup_complete' => 1 ) ) );
		exit;
	} elseif ( 'skip' === $_GET['dpsg_setup'] ) {
		delete_option( 'dpsg_stamm_needs_setup' );
		wp_safe_redirect( admin_url( 'index.php' ) );
		exit;
	}
}
add_action( 'admin_init', 'dpsg_stamm_capture_setup_action' );

function dpsg_stamm_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen    = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$on_wizard = $screen && 'appearance_page_dpsg-stamm-setup' === $screen->id;
	if ( get_option( 'dpsg_stamm_needs_setup' ) && ! $on_wizard ) {
		$skip_url = wp_nonce_url( admin_url( '?dpsg_setup=skip' ), 'dpsg_setup_action' );
		?>
		<div class="notice notice-info" style="border-left-color:#003056;">
			<p><strong>DPSG Stamm Theme aktiviert! ⚜️</strong></p>
			<p>Der Einrichtungs-Assistent fragt in wenigen Schritten die wichtigsten Angaben ab: Name und Logo, Kontakt und Impressum, Stufen und Gruppenstunden, Social Media. Auf Wunsch installiert er empfohlene Plugins und legt Beispielseiten und Menüs an. Vorhandene Inhalte bleiben unverändert.</p>
			<p>
				<a href="<?php echo esc_url( dpsg_stamm_wizard_url( 'stamm' ) ); ?>" class="button button-primary" style="background:#810a1a;border-color:#5e0713;color:white;">Einrichtungs-Assistent starten</a>
				<a href="<?php echo esc_url( $skip_url ); ?>" class="button button-secondary">Nein danke, ich starte leer</a>
			</p>
			<p>Später findest du den Assistenten unter Design → DPSG-Einrichtung.</p>
		</div>
		<?php
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Anzeige.
	if ( isset( $_GET['dpsg_setup_complete'] ) ) {
		dpsg_stamm_setup_result_notice();
	}
}
add_action( 'admin_notices', 'dpsg_stamm_admin_notice' );

/**
 * Ergebnis des Setups anzeigen: angelegte und unveränderte Inhalte, Fehler.
 */
function dpsg_stamm_setup_result_notice() {
	$key    = 'dpsg_stamm_setup_result_' . get_current_user_id();
	$result = get_transient( $key );
	delete_transient( $key );
	if ( ! is_array( $result ) ) {
		return;
	}

	$list = function ( array $items ) {
		return '<ul style="list-style:disc;margin-left:1.5em;"><li>' . implode( '</li><li>', array_map( 'esc_html', $items ) ) . '</li></ul>';
	};

	if ( ! empty( $result['errors'] ) ) {
		echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'Beim Anlegen der Beispielinhalte sind Fehler aufgetreten:', 'dpsg-stamm' ) . '</strong></p>';
		echo wp_kses_post( $list( $result['errors'] ) );
		echo '<p>' . esc_html__( 'Du kannst den Setup-Assistenten unter Design → DPSG-Einrichtung erneut ausführen. Bereits angelegte Inhalte bleiben dabei unverändert.', 'dpsg-stamm' ) . '</p></div>';
	}

	echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__( 'Setup abgeschlossen.', 'dpsg-stamm' ) . '</strong> ';
	echo esc_html__( 'Bitte prüfe Impressum und Datenschutzerklärung und veröffentliche sie, bevor du live gehst.', 'dpsg-stamm' ) . '</p>';
	if ( ! empty( $result['created'] ) ) {
		echo '<p>' . esc_html__( 'Neu angelegt:', 'dpsg-stamm' ) . '</p>' . wp_kses_post( $list( $result['created'] ) );
	}
	if ( ! empty( $result['updated'] ) ) {
		echo '<p>' . esc_html__( 'Mit deinen Angaben aktualisiert:', 'dpsg-stamm' ) . '</p>' . wp_kses_post( $list( $result['updated'] ) );
	}
	if ( ! empty( $result['kept_modified'] ) ) {
		echo '<p>' . esc_html__( 'Diese Seiten hast du schon selbst bearbeitet. Der Assistent hat sie nicht verändert; trage deine Angaben dort bei Bedarf selbst ein:', 'dpsg-stamm' ) . '</p>' . wp_kses_post( $list( $result['kept_modified'] ) );
	}
	if ( ! empty( $result['existing'] ) ) {
		echo '<p>' . esc_html__( 'Schon vorhanden und nicht verändert:', 'dpsg-stamm' ) . '</p>' . wp_kses_post( $list( $result['existing'] ) );
	}
	if ( ! empty( $result['front_skipped'] ) ) {
		echo '<p>' . esc_html__( 'Die Seite „Startseite“ ist nicht veröffentlicht und wurde deshalb nicht als Startseite eingestellt. Veröffentliche sie und wähle sie unter Einstellungen → Lesen aus.', 'dpsg-stamm' ) . '</p>';
	}
	if ( '' !== $result['front_kept'] ) {
		/* translators: %s: Titel der bisherigen Startseite. */
		echo '<p>' . esc_html( sprintf( __( 'Deine bisherige Startseite „%s“ bleibt Startseite. Die Beispiel-Startseite findest du unter Seiten.', 'dpsg-stamm' ), $result['front_kept'] ) ) . '</p>';
	}
	echo '</div>';
}

/**
 * Nächster Termin an einem festen Kalendertag (heute oder später), für die
 * Beispieltermine in patterns/termine.php.
 *
 * @param  int $month  Monat.
 * @param  int $day    Tag.
 * @return int         Zeitstempel.
 */
function dpsg_stamm_next_date( $month, $day ) {
	$now  = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- Kalenderdatum in Ortszeit.
	$year = (int) gmdate( 'Y', $now );
	$date = gmmktime( 0, 0, 0, $month, $day, $year );
	if ( $date < gmmktime( 0, 0, 0, (int) gmdate( 'n', $now ), (int) gmdate( 'j', $now ), $year ) ) {
		$date = gmmktime( 0, 0, 0, $month, $day, $year + 1 );
	}
	return $date;
}

/**
 * URL der Beitragsseite (Einstellungen → Lesen), falls eine veröffentlichte
 * eingestellt ist – für den Button „Alle Meldungen“ auf der Startseite.
 *
 * @return string  Leer, wenn es keine Beitragsseite gibt.
 */
function dpsg_stamm_posts_page_url() {
	$id = (int) get_option( 'page_for_posts' );
	return ( $id && 'publish' === get_post_status( $id ) ) ? get_permalink( $id ) : '';
}

/**
 * URL einer veröffentlichten Seite für die Beispielinhalte in patterns/.
 * Gibt es die Seite nicht (z. B. Setup übersprungen), wird es ein #-Link.
 *
 * @param  string $slug  Slug der Seite.
 * @return string
 */
function dpsg_stamm_page_url( $slug ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '#';
}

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
 * „dpsg-startseite“ – aber nur, wenn sie eindeutig vom Setup stammt
 * (Post-Meta _dpsg_stamm_demo ab v1.1.5, bei älteren Installationen das
 * Startseiten-Pattern im Inhalt) und dort noch kein Template gewählt ist.
 * Eine eigene Startseite einer bestehenden Website bleibt unverändert.
 */
function dpsg_stamm_migrate_front_page_template() {
	if ( (int) get_option( 'dpsg_stamm_migration_version', 0 ) >= 1 ) {
		return;
	}

	if ( 'page' === get_option( 'show_on_front' ) ) {
		$front_id = (int) get_option( 'page_on_front' );
		if ( $front_id && 'page' === get_post_type( $front_id ) && dpsg_stamm_is_setup_front_page( $front_id ) ) {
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
 * Stammt diese Seite vom Setup-Assistenten des Themes?
 *
 * @param  int $page_id  Seiten-ID.
 * @return bool
 */
function dpsg_stamm_is_setup_front_page( $page_id ) {
	if ( get_post_meta( $page_id, '_dpsg_stamm_demo', true ) ) {
		return true;
	}
	return false !== strpos( (string) get_post_field( 'post_content', $page_id ), '"slug":"dpsg-stamm/front-page"' );
}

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
add_filter( 'render_block_core/image', 'dpsg_stamm_logo_home_link', 10, 2 );

/**
 * Favicon: DPSG-Lilie (assets/images/favicon.png) als Site-Icon verwenden,
 * solange kein individuelles Favicon unter Einstellungen → Allgemein gesetzt ist.
 */
function dpsg_stamm_favicon_fallback() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( get_stylesheet_directory_uri() . '/assets/images/favicon.png' ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'dpsg_stamm_favicon_fallback' );

// ---------------------------------------------------------------------------
// UPDATE-CHECKER (v1.1.0+)
// ---------------------------------------------------------------------------
require_once __DIR__ . '/inc/class-dpsg-stamm-update-checker.php';
