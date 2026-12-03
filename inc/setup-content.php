<?php
/**
 * Inhalte der Beispielseiten, die Angaben aus dem Einrichtungs-Assistenten
 * übernehmen: Impressum, Kontakt und Gruppenstunden.
 *
 * Eine vorhandene Seite wird nur aktualisiert, solange sie unverändert ist,
 * also noch genau den Inhalt hat, den das Theme angelegt hat (Prüfsumme im
 * Post-Meta _dpsg_stamm_hash, bei Seiten aus v1.0.0 bis v1.1.5 einer der
 * damaligen Standardinhalte). Was jemand selbst bearbeitet hat, bleibt
 * unangetastet.
 *
 * @package DPSG_Stamm
 * @since   1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seiten, deren Inhalt aus den Angaben entsteht.
 *
 * @return string[]  Slugs.
 */
function dpsg_stamm_generated_pages() {
	return array( 'impressum', 'kontakt', 'gruppenstunden' );
}

/**
 * Inhalte dieser Seiten, wie sie das Setup in v1.0.0 bis v1.1.5 angelegt hat.
 *
 * @return array  Slug => Liste möglicher Inhalte.
 */
function dpsg_stamm_legacy_page_contents() {
	return array(
		'impressum'      => array(
			dpsg_stamm_impressum_placeholder(),                                                   // v1.1.5.
			dpsg_stamm_impressum_placeholder( 'info@dpsg-musterstadt.de' ),                       // v1.1.4.
			dpsg_stamm_impressum_placeholder( 'info@dpsg-musterstadt.de', '§ 55 Abs. 2 RStV' ),   // v1.0.0 bis v1.1.3.
		),
		'kontakt'        => array( '<!-- wp:paragraph --><p>Du hast Lust Pfadfinder zu werden? Melde dich bei uns!</p><!-- /wp:paragraph -->' ),
		'gruppenstunden' => array(
			'<!-- wp:paragraph --><p>Übersicht aller wöchentlichen Gruppenstunden.</p><!-- /wp:paragraph -->',
			'<!-- wp:paragraph --><p>Übersicht aller wöchentlichen Gruppenstunden:</p><ul><li>Biber: Montags 16-17 Uhr</li><li>Wölflinge: Dienstags 17-18:30 Uhr</li><li>...</li></ul><!-- /wp:paragraph -->', // v1.0.0.
		),
	);
}

/**
 * Platzhalter-Impressum (ohne Angaben im Assistenten). Die Parameter bilden
 * die Fassungen früherer Versionen nach.
 *
 * @param  string $email  Beispiel-Adresse.
 * @param  string $law    Rechtsgrundlage der inhaltlich verantwortlichen Person.
 * @return string
 */
function dpsg_stamm_impressum_placeholder( $email = 'info@example.org', $law = '§ 18 Abs. 2 MStV' ) {
	return '<!-- wp:paragraph {"style":{"color":{"background":"#ffcccc"}},"fontSize":"large"} -->'
		. '<p class="has-background has-large-font-size" style="background-color:#ffcccc">'
		. '<strong>ACHTUNG: Dies ist ein Platzhalter-Impressum. Bitte tragen Sie hier unverzüglich die korrekten Daten Ihres DPSG Stammes, Diözese oder e.V. ein.</strong>'
		. '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p>DPSG Stamm Musterstadt<br>Musterstraße 1<br>12345 Musterstadt</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><strong>Vertreten durch:</strong><br>Vorstand: Max Mustermann, Maria Musterfrau</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><strong>Kontakt:</strong><br>Telefon: +49 (0) 123 44 55 66<br>E-Mail: ' . $email . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><strong>Verantwortlich für den Inhalt nach ' . $law . ':</strong><br>Max Mustermann<br>Musterstraße 1<br>12345 Musterstadt</p><!-- /wp:paragraph -->';
}

/**
 * Inhalt einer Seite aus den aktuellen Angaben.
 *
 * @param  string $slug    impressum, kontakt oder gruppenstunden.
 * @param  array  $result  Ergebnis des Setups (wird ergänzt, z. B. um das Kontaktformular).
 * @return string
 */
function dpsg_stamm_page_content( $slug, array &$result ) {
	switch ( $slug ) {
		case 'impressum':
			return dpsg_stamm_impressum_content();
		case 'kontakt':
			return dpsg_stamm_kontakt_content( $result );
		case 'gruppenstunden':
			return '<!-- wp:pattern {"slug":"dpsg-stamm/gruppenstunden"} /-->';
	}
	return '';
}

/**
 * Absatz-Block.
 *
 * @param  string $html  Inhalt (bereits maskiert).
 * @return string
 */
function dpsg_stamm_paragraph( $html ) {
	return '<!-- wp:paragraph --><p>' . $html . '</p><!-- /wp:paragraph -->';
}

/**
 * Überschrift-Block (h2).
 *
 * @param  string $text  Text.
 * @return string
 */
function dpsg_stamm_heading( $text ) {
	return '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $text ) . '</h2><!-- /wp:heading -->';
}

/**
 * E-Mail-Link, gegen einfache Adress-Sammler kodiert.
 *
 * @param  string $email  Geprüfte E-Mail-Adresse.
 * @return string
 */
function dpsg_stamm_mail_link( $email ) {
	$coded = dpsg_stamm_encode_email( $email );
	return '<a href="mailto:' . $coded . '">' . $coded . '</a>';
}

/**
 * Impressum aus den Angaben (Schritt „Kontakt & Impressum“).
 *
 * @return string
 */
function dpsg_stamm_impressum_content() {
	if ( ! dpsg_stamm_step_saved( 'kontakt' ) ) {
		return dpsg_stamm_impressum_placeholder();
	}

	$s       = dpsg_stamm_settings();
	$missing = '<mark>[bitte ergänzen]</mark>';
	$value   = function ( $text ) use ( $missing ) {
		$html = dpsg_stamm_lines_html( $text );
		return '' !== $html ? $html : $missing;
	};
	$address = $value( '' !== $s['anbieter'] ? $s['anbieter'] : get_bloginfo( 'name' ) ) . '<br>' . $value( $s['strasse'] ) . '<br>' . $value( $s['plz_ort'] );

	$contact = array();
	if ( '' !== $s['telefon'] ) {
		$contact[] = 'Telefon: ' . esc_html( $s['telefon'] );
	}
	$contact[] = 'E-Mail: ' . ( is_email( $s['email'] ) ? dpsg_stamm_mail_link( $s['email'] ) : $missing );

	$content = '<!-- wp:paragraph {"style":{"color":{"background":"#fff3cd"}}} -->'
		. '<p class="has-background" style="background-color:#fff3cd"><strong>Bitte prüfen:</strong> Diese Angaben stammen aus dem Einrichtungs-Assistenten des Themes. Prüfe sie, ergänze fehlende Angaben und lösche diesen Hinweis, bevor du die Seite veröffentlichst. Im Zweifel helfen Vorstand oder Diözese.</p>'
		. '<!-- /wp:paragraph -->'
		. dpsg_stamm_heading( 'Angaben gemäß § 5 DDG' )
		. dpsg_stamm_paragraph( $address )
		. dpsg_stamm_paragraph( '<strong>Vertreten durch:</strong><br>' . $value( $s['vertreten'] ) )
		. dpsg_stamm_paragraph( '<strong>Kontakt:</strong><br>' . implode( '<br>', $contact ) );

	if ( '' !== $s['register'] ) {
		$content .= dpsg_stamm_paragraph( '<strong>Registereintrag:</strong><br>' . dpsg_stamm_lines_html( $s['register'] ) );
	}

	$content .= dpsg_stamm_paragraph(
		'<strong>Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV:</strong><br>'
		. $value( $s['verantwortlich'] ) . '<br>' . $value( $s['strasse'] ) . '<br>' . $value( $s['plz_ort'] )
	);

	return $content;
}

/**
 * Kontaktseite aus den Angaben, mit Kontaktformular, wenn Contact Form 7
 * aktiv ist.
 *
 * @param  array $result  Ergebnis des Setups.
 * @return string
 */
function dpsg_stamm_kontakt_content( array &$result ) {
	$form  = dpsg_stamm_contact_form( $result );
	$saved = dpsg_stamm_step_saved( 'kontakt' );
	if ( ! $saved && ! $form ) {
		$legacy = dpsg_stamm_legacy_page_contents();
		return $legacy['kontakt'][0];
	}

	$s       = dpsg_stamm_settings();
	$content = dpsg_stamm_paragraph( 'Du hast Lust, Pfadfinder*in zu werden, oder eine Frage an uns? Melde dich bei uns!' );

	if ( $saved ) {
		$address = array_filter( array( dpsg_stamm_lines_html( $s['anbieter'] ), dpsg_stamm_lines_html( $s['strasse'] ), dpsg_stamm_lines_html( $s['plz_ort'] ) ), 'strlen' );
		$reach   = array();
		if ( is_email( $s['email'] ) ) {
			$reach[] = 'E-Mail: ' . dpsg_stamm_mail_link( $s['email'] );
		}
		if ( '' !== $s['telefon'] ) {
			$reach[] = 'Telefon: ' . esc_html( $s['telefon'] );
		}
		if ( $address || $reach ) {
			$content .= dpsg_stamm_heading( 'So erreichst du uns' );
			if ( $address ) {
				$content .= dpsg_stamm_paragraph( implode( '<br>', $address ) );
			}
			if ( $reach ) {
				$content .= dpsg_stamm_paragraph( implode( '<br>', $reach ) );
			}
		}
	}

	$gruppenstunden = get_page_by_path( 'gruppenstunden', OBJECT, 'page' );
	if ( $gruppenstunden ) {
		$content .= dpsg_stamm_heading( 'Gruppenstunden' )
			. dpsg_stamm_paragraph( 'Wann und wo sich die Stufen treffen, steht unter <a href="' . esc_url( add_query_arg( 'page_id', $gruppenstunden->ID, home_url( '/' ) ) ) . '">Gruppenstunden</a>.' );
	}

	if ( $form ) {
		$attrs    = array(
			'id'    => (int) $form['id'],
			'hash'  => $form['hash'],
			'title' => $form['title'],
		);
		$content .= dpsg_stamm_heading( 'Schreib uns' )
			. '<!-- wp:contact-form-7/contact-form-selector ' . serialize_block_attributes( $attrs ) . ' -->'
			. '<div class="wp-block-contact-form-7-contact-form-selector">[contact-form-7 id="' . esc_attr( $form['hash'] ) . '" title="' . esc_attr( $form['title'] ) . '"]</div>'
			. '<!-- /wp:contact-form-7/contact-form-selector -->';
	}

	return $content;
}

/**
 * Kontaktformular „DPSG Kontaktformular“ für Contact Form 7 anlegen bzw.
 * zurückgeben: Name, E-Mail, Betreff, Nachricht und eine Bestätigung der
 * Datenschutzerklärung. Empfänger ist die E-Mail-Adresse aus dem Assistenten,
 * sonst die Admin-Adresse von WordPress.
 *
 * @param  array $result  Ergebnis des Setups (wird ergänzt).
 * @return array|null     array( id, hash, title ) oder null ohne Contact Form 7.
 */
function dpsg_stamm_contact_form( array &$result ) {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return null;
	}

	$email     = dpsg_stamm_setting( 'email' );
	$recipient = is_email( $email ) ? $email : '[_site_admin_email]';
	$id        = (int) get_option( 'dpsg_stamm_cf7_form_id' );
	$form      = ( $id && 'wpcf7_contact_form' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) ? WPCF7_ContactForm::get_instance( $id ) : null;

	if ( $form ) {
		// Empfänger nur nachziehen, wenn ihn niemand im Formular geändert hat.
		$mail = $form->prop( 'mail' );
		if ( is_array( $mail ) && isset( $mail['recipient'] ) && get_post_meta( $id, '_dpsg_stamm_recipient', true ) === $mail['recipient'] && $recipient !== $mail['recipient'] ) {
			$mail['recipient'] = $recipient;
			$form->set_properties( array( 'mail' => $mail ) );
			$form->save();
			update_post_meta( $id, '_dpsg_stamm_recipient', $recipient );
			$result['updated'][] = 'Kontaktformular: Empfänger ' . ( is_email( $recipient ) ? $recipient : 'Admin-Adresse von WordPress' );
		}
		return array(
			'id'    => $form->id(),
			'hash'  => $form->hash(),
			'title' => $form->title(),
		);
	}

	$privacy = get_page_by_path( 'datenschutz', OBJECT, 'page' );
	$consent = $privacy
		? 'Ich habe die <a href="' . esc_url( add_query_arg( 'page_id', $privacy->ID, home_url( '/' ) ) ) . '">Datenschutzerklärung</a> gelesen und bin einverstanden, dass meine Angaben zur Beantwortung meiner Anfrage verarbeitet werden.'
		: 'Ich bin einverstanden, dass meine Angaben zur Beantwortung meiner Anfrage verarbeitet werden.';

	$form  = WPCF7_ContactForm::get_template( array( 'title' => 'DPSG Kontaktformular' ) );
	$props = $form->get_properties();

	$props['form'] = "<label> Dein Name\n    [text* your-name autocomplete:name] </label>\n\n"
		. "<label> Deine E-Mail-Adresse\n    [email* your-email autocomplete:email] </label>\n\n"
		. "<label> Betreff\n    [text* your-subject] </label>\n\n"
		. "<label> Deine Nachricht\n    [textarea* your-message] </label>\n\n"
		. '[acceptance datenschutz] ' . $consent . " [/acceptance]\n\n"
		. '[submit class:wp-element-button "Nachricht senden"]';

	$mail                       = is_array( $props['mail'] ) ? $props['mail'] : array();
	$mail['recipient']          = $recipient;
	$mail['subject']            = '[_site_title] Kontaktanfrage: [your-subject]';
	$mail['body']               = "Von: [your-name] <[your-email]>\nBetreff: [your-subject]\n\n[your-message]\n\n-- \nGesendet über das Kontaktformular von [_site_title] ([_site_url])";
	$mail['additional_headers'] = 'Reply-To: [your-email]';
	$props['mail']              = $mail;

	$form->set_properties( $props );
	$new_id = $form->save();
	if ( ! $new_id ) {
		$result['errors'][] = 'Kontaktformular „DPSG Kontaktformular“ konnte nicht angelegt werden.';
		return null;
	}

	update_post_meta( $new_id, '_dpsg_stamm_demo', 1 );
	update_post_meta( $new_id, '_dpsg_stamm_recipient', $recipient );
	update_option( 'dpsg_stamm_cf7_form_id', $new_id );
	$result['created'][] = 'Kontaktformular „DPSG Kontaktformular“ (Contact Form 7)';

	// Neu laden: Die Kennung (hash) für den Block entsteht erst beim Speichern.
	$saved_form = WPCF7_ContactForm::get_instance( $new_id );
	if ( $saved_form ) {
		$form = $saved_form;
	}

	return array(
		'id'    => $form->id(),
		'hash'  => $form->hash(),
		'title' => $form->title(),
	);
}

/**
 * Prüfsummen speichern: des gespeicherten Inhalts (unverändert? siehe
 * dpsg_stamm_page_untouched()) und des erzeugten Inhalts (gleiche Angaben?
 * siehe dpsg_stamm_refresh_page()). Beide können abweichen, wenn WordPress
 * den Inhalt beim Speichern filtert, etwa ohne die Berechtigung unfiltered_html.
 *
 * @param int    $post_id  Seiten-ID.
 * @param string $source   Erzeugter Inhalt.
 */
function dpsg_stamm_store_content_hash( $post_id, $source ) {
	update_post_meta( $post_id, '_dpsg_stamm_hash', md5( trim( (string) get_post_field( 'post_content', $post_id, 'raw' ) ) ) );
	update_post_meta( $post_id, '_dpsg_stamm_source', md5( trim( (string) $source ) ) );
}

/**
 * Hat die Seite noch genau den Inhalt, den das Theme angelegt hat?
 *
 * @param  int    $post_id  Seiten-ID.
 * @param  string $slug     Slug der Beispielseite.
 * @return bool
 */
function dpsg_stamm_page_untouched( $post_id, $slug ) {
	$hash   = md5( trim( (string) get_post_field( 'post_content', $post_id, 'raw' ) ) );
	$stored = (string) get_post_meta( $post_id, '_dpsg_stamm_hash', true );
	if ( '' !== $stored && hash_equals( $stored, $hash ) ) {
		return true;
	}
	$legacy = dpsg_stamm_legacy_page_contents();
	foreach ( isset( $legacy[ $slug ] ) ? $legacy[ $slug ] : array() as $old ) {
		if ( md5( trim( $old ) ) === $hash ) {
			return true;
		}
	}
	return false;
}

/**
 * Vorhandene Seite mit neuem Inhalt aus den Angaben versehen, solange sie
 * unverändert ist.
 *
 * @param  int    $post_id  Seiten-ID.
 * @param  string $slug     Slug.
 * @param  array  $result   Ergebnis des Setups (wird ergänzt).
 * @return bool             true, wenn die Seite aktualisiert wurde.
 */
function dpsg_stamm_refresh_page( $post_id, $slug, array &$result ) {
	$title = (string) get_post_field( 'post_title', $post_id, 'raw' );
	if ( ! dpsg_stamm_page_untouched( $post_id, $slug ) ) {
		$has_data = 'gruppenstunden' === $slug ? dpsg_stamm_step_saved( 'stufen' ) : ( dpsg_stamm_step_saved( 'kontakt' ) || ( 'kontakt' === $slug && class_exists( 'WPCF7_ContactForm' ) ) );
		if ( $has_data ) {
			$result['kept_modified'][] = 'Seite „' . $title . '“';
		}
		return false;
	}

	// Eine ältere Gruppenstunden-Seite zeigt erst dann die Tabelle, wenn es
	// echte Zeiten gibt, sonst stünden dort öffentlich Beispielzeiten.
	if ( 'gruppenstunden' === $slug && ! dpsg_stamm_step_saved( 'stufen' ) ) {
		return false;
	}

	$new = dpsg_stamm_page_content( $slug, $result );
	if ( trim( $new ) === trim( (string) get_post_field( 'post_content', $post_id, 'raw' ) )
		|| md5( trim( $new ) ) === get_post_meta( $post_id, '_dpsg_stamm_source', true ) ) {
		return false;
	}

	$updated = wp_update_post(
		array(
			'ID'           => $post_id,
			'post_content' => wp_slash( $new ),
		),
		true
	);
	if ( is_wp_error( $updated ) ) {
		$result['errors'][] = 'Seite „' . $title . '“: ' . $updated->get_error_message();
		return false;
	}

	dpsg_stamm_store_content_hash( $post_id, $new );
	$result['updated'][] = 'Seite „' . $title . '“';
	return true;
}

/**
 * Kontaktformular-Block ausblenden, solange Contact Form 7 nicht aktiv ist.
 * Sonst stünde auf der Kontaktseite der Shortcode als Text, etwa nachdem
 * jemand das Plugin deaktiviert hat.
 *
 * @param  string $content  Ausgabe des Blocks.
 * @return string
 */
function dpsg_stamm_hide_inactive_cf7_block( $content ) {
	return class_exists( 'WPCF7_ContactForm' ) ? $content : '';
}
add_filter( 'render_block_contact-form-7/contact-form-selector', 'dpsg_stamm_hide_inactive_cf7_block' );
